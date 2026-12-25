<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\PermissionDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    /**
     * Liste des permissions.
     */
    public function index(Request $request): View
    {
        $this->authorizeSuperAdmin();

        $permissions = Permission::where('guard_name', 'web')
            ->with(['detail', 'roles'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->q);

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhereHas('detail', function ($detailQuery) use ($search) {
                            $detailQuery->where('label', 'like', "%{$search}%")
                                ->orWhere('module', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('module'), function ($query) use ($request) {
                $query->whereHas('detail', function ($detailQuery) use ($request) {
                    $detailQuery->where('module', $request->module);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $modules = PermissionDetail::query()
            ->whereHas('permission', function ($query) {
                $query->where('guard_name', 'web');
            })
            ->select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        return view('admin.permissions.index', compact(
            'permissions',
            'modules'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $this->authorizeSuperAdmin();

        $permission = new Permission();

        return view('admin.permissions.form', compact('permission'));
    }

    /**
     * Enregistrer une permission.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();

        $validated = $this->validatePermission($request);

        DB::transaction(function () use ($validated) {
            $permission = Permission::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);

            $permission->detail()->create([
                'label' => $validated['label'],
                'description' => $validated['description'] ?? null,
                'module' => $validated['module'],
            ]);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'La permission a été créée avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Permission $permission): View
    {
        $this->authorizeSuperAdmin();

        abort_if(
            $permission->guard_name !== 'web',
            404
        );

        $permission->load('detail');

        return view('admin.permissions.form', compact('permission'));
    }

    /**
     * Modifier les informations descriptives.
     * Le nom technique reste volontairement immuable.
     */
    public function update(
        Request $request,
        Permission $permission
    ): RedirectResponse {
        $this->authorizeSuperAdmin();

        abort_if(
            $permission->guard_name !== 'web',
            404
        );

        if ($permission->name === 'roles.manage') {
            return back()->with(
                'error',
                'La permission de gestion des rôles est protégée.'
            );
        }

        $validated = $this->validatePermission($request, $permission);

        DB::transaction(function () use ($validated, $permission) {
            $permission->detail()->updateOrCreate(
                ['permission_id' => $permission->id],
                [
                    'label' => $validated['label'],
                    'description' => $validated['description'] ?? null,
                    'module' => $validated['module'],
                ]
            );
        });

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'La permission a été modifiée avec succès.');
    }

    /**
     * Suppression sécurisée.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        $this->authorizeSuperAdmin();

        abort_if(
            $permission->guard_name !== 'web',
            404
        );

        if ($permission->name === 'roles.manage') {
            return back()->with(
                'error',
                'La permission de gestion des rôles ne peut pas être supprimée.'
            );
        }

        if ($permission->roles()->exists()) {
            return back()->with(
                'error',
                'Cette permission est attribuée à un ou plusieurs rôles. Retirez-la de ces rôles avant de la supprimer.'
            );
        }

        $table = config('permission.table_names.model_has_permissions');
        $permissionKey = config('permission.column_names.permission_pivot_key') ?: 'permission_id';

        $directAssignments = DB::table($table)
            ->where($permissionKey, $permission->id)
            ->exists();

        if ($directAssignments) {
            return back()->with(
                'error',
                'Cette permission est attribuée directement à un ou plusieurs utilisateurs. Retirez ces attributions avant de la supprimer.'
            );
        }

        DB::transaction(function () use ($permission) {
            $permission->delete();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'La permission a été supprimée.');
    }

    /**
     * Validation des données.
     */
    private function validatePermission(
        Request $request,
        ?Permission $permission = null
    ): array {
        $rules = [
            'label' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'module' => [
                'required',
                'string',
                'max:100',
            ],
        ];

        if (! $permission) {
            $rules['name'] = [
                'required',
                'string',
                'max:125',
                'regex:/^[a-z][a-z0-9_-]*(\.[a-z][a-z0-9_-]*)+$/',
                Rule::unique('permissions', 'name')
                    ->where('guard_name', 'web'),
            ];
        }

        return $request->validate($rules, [
            'name.required' => 'Le nom technique est obligatoire.',
            'name.regex' => 'Utilisez le format module.action, en minuscules.',
            'name.unique' => 'Cette permission existe déjà.',
            'label.required' => 'Le libellé est obligatoire.',
            'module.required' => 'Le module est obligatoire.',
        ]);
    }

    /**
     * Accès réservé au super-administrateur.
     */
    private function authorizeSuperAdmin(): void
    {
        abort_unless(
            auth()->user()?->hasRole('super-admin'),
            403,
            'Accès réservé au super-administrateur.'
        );
    }
}
