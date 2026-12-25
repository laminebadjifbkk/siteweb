<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
/* use Spatie\Permission\Models\Permission; */
use App\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    /**
     * Liste des rôles.
     */
    public function index(Request $request): View
    {
        $this->authorizeSuperAdmin();
        $roles = Role::where('guard_name', 'web')
            ->withCount('users')
            ->with('permissions')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . trim($request->q) . '%');
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $this->authorizeSuperAdmin();
        $role = new Role();

        $permissions = $this->permissionsByModule();

        return view('admin.roles.form', compact('role', 'permissions'));
    }

    /**
     * Enregistrement d'un rôle.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $validated = $this->validateRole($request);

        $this->protectSensitivePermissions($validated['permissions'] ?? []);

        DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($validated['permissions'] ?? []);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Le rôle a été créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Role $role): View
    {
        $this->authorizeSuperAdmin();
        abort_if(
            $role->guard_name !== 'web' || $role->name === 'super-admin',
            403
        );

        $permissions = $this->permissionsByModule();

        $selectedPermissions = $role->permissions
            ->pluck('name')
            ->all();

        return view(
            'admin.roles.form',
            compact('role', 'permissions', 'selectedPermissions')
        );
    }

    /**
     * Mise à jour d'un rôle.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        abort_if(
            $role->guard_name !== 'web' || $role->name === 'super-admin',
            403
        );

        $validated = $this->validateRole($request, $role);

        $this->protectSensitivePermissions($validated['permissions'] ?? []);

        DB::transaction(function () use ($validated, $role) {
            $role->update([
                'name' => $validated['name'],
            ]);

            $role->syncPermissions($validated['permissions'] ?? []);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Le rôle a été modifié avec succès.');
    }

    /**
     * Suppression sécurisée d'un rôle.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        if ($role->guard_name !== 'web') {
            abort(404);
        }

        if ($role->name === 'super-admin') {
            return back()->with(
                'error',
                'Le rôle Super Administrateur ne peut pas être supprimé.'
            );
        }

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'Ce rôle est attribué à des utilisateurs. Réaffectez-les avant de le supprimer.'
            );
        }

        if ($role->hasPermissionTo('roles.manage')) {
            $otherManagers = Role::where('guard_name', 'web')
                ->where('id', '!=', $role->id)
                ->whereHas('permissions', function ($query) {
                    $query->where('name', 'roles.manage');
                })
                ->exists();

            if (! $otherManagers) {
                return back()->with(
                    'error',
                    'Impossible de supprimer le dernier rôle disposant de la gestion des rôles.'
                );
            }
        }

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Le rôle a été supprimé.');
    }

    /**
     * Réserver la gestion des rôles au super-administrateur.
     */
    private function authorizeSuperAdmin(): void
    {
        abort_unless(
            auth()->user()?->hasRole('super-admin'),
            403,
            'Accès réservé au super-administrateur.'
        );
    }

    /**
     * Validation commune.
     */
    private function validateRole(
        Request $request,
        ?Role $role = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9][a-z0-9_-]*$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role?->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                'distinct',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ], [
            'name.required' => 'Le nom du rôle est obligatoire.',
            'name.regex' => 'Utilisez uniquement des lettres minuscules, chiffres, tirets et underscores.',
            'name.unique' => 'Ce nom de rôle existe déjà.',
            'permissions.*.exists' => 'Une permission sélectionnée est invalide.',
        ]);
    }

    /**
     * Empêcher la délégation de roles.manage.
     */
    private function protectSensitivePermissions(array $permissions): void
    {
        if (in_array('roles.manage', $permissions, true)) {
            throw ValidationException::withMessages([
                'permissions' => 'La permission de gestion des rôles est réservée au super-administrateur.',
            ]);
        }
    }

    /**
     * Regroupement des permissions par module.
     */
    /* private function permissionsByModule(): array
    {
        $labels = [
            'articles' => 'Gestion des articles',
            'users' => 'Gestion des utilisateurs',
            'roles' => 'Gestion des rôles',
            'settings' => 'Paramètres',
            'domaines' => 'Rubriques',
            'tags' => 'Mots-clés',
            'medias' => 'Médias et documents',
            'pages' => 'Pages institutionnelles',
            'poles' => 'Pôles territoriaux',
        ];

        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $grouped = [];

        foreach ($permissions as $permission) {
            $module = explode('.', $permission->name)[0];

            $grouped[$labels[$module] ?? ucfirst($module)][] = $permission;
        }

        return $grouped;
    } */

        /**
     * Regroupement des permissions par module.
     */
    private function permissionsByModule(): array
    {
        return Permission::where('guard_name', 'web')
            ->with('detail')
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                return $permission->detail?->module
                    ?? ucfirst(explode('.', $permission->name)[0]);
            })
            ->sortKeys()
            ->all();
    }

}
