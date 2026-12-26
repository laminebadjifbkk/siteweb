<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;
use App\Services\SiteSettingsService;

class SettingController extends Controller
{
    public function __construct(
    private readonly SiteSettingsService $siteSettings
    ) {
    }
    public function index(): View
    {
        $storedSettings = $this->siteSettings->all('general');

        $defaults = [
            'site_name' => 'Office National de Formation Professionnelle',
            'site_acronym' => 'ONFP',
            'site_motto' => 'Un Peuple – Un But – Une Foi',
            'site_ministry' => 'Ministère de l\'Emploi et de la formation professionnelle et technique',
            'site_description' => '',
            'site_mission' => '',
            'site_objectives' => '',
            'site_attributions' => '',
            'site_intervention_areas' => '',
            'site_logo' => null,
            'site_favicon' => null,
            'site_address' => 'Sipres 1, lot 2 - 2 voies liberté 6, extension VDN',
            'site_postal_code' => '21013 Dakar Ponty',
            'site_city' => 'Dakar',
            'site_region' => 'Dakar',
            'site_phone' => '33 827 92 51',
            'site_phone_secondary' => '77 291 18 38',
            'site_email' => 'onfp@onfp.sn',
            'site_email_secondary' => 'lamine.badji@onfp.sn',
            'site_opening_hours' => '08h-17h',
            'site_facebook' => 'https://www.facebook.com/profile.php?id=61566912421177',
            'site_linkedin' => 'https://www.linkedin.com/company/104719756/admin/dashboard/',
            'site_x' => 'https://x.com/ONFP_Officiel/',
            'site_youtube' => 'https://www.youtube.com/@CelluleCommunicationONFP',
            'site_instagram' => 'https://www.instagram.com/onfp.sn/',
            'site_whatsapp' => 'https://wa.me/221772911838',
            'site_meta_title' => 'ONFP | Office National de Formation Professionnelle',
            'site_meta_description' => 'L’Office National de Formation Professionnelle accompagne le développement des compétences et de la formation professionnelle au Sénégal.',
            'site_canonical_base' => 'https://www.onfp.sn',
            'site_og_image' => null,
            'site_og_title' => '',
            'site_og_description' => '',
            'site_allow_indexing' => '1',
            'site_google_verification' => '',
            'site_bing_verification' => '',
        ];

        return view('admin.settings.index', [
            'settings' => array_merge($defaults, $storedSettings),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:180'],
            'site_acronym' => ['required', 'string', 'max:30'],
            'site_motto' => ['nullable', 'string', 'max:180'],
            'site_ministry' => ['nullable', 'string', 'max:180'],

            'site_description' => ['nullable', 'string', 'max:3000'],
            'site_mission' => ['nullable', 'string', 'max:5000'],
            'site_objectives' => ['nullable', 'string', 'max:5000'],
            'site_attributions' => ['nullable', 'string', 'max:5000'],
            'site_intervention_areas' => ['nullable', 'string', 'max:5000'],

            'site_address' => ['nullable', 'string', 'max:255'],
            'site_postal_code' => ['nullable', 'string', 'max:20'],
            'site_city' => ['nullable', 'string', 'max:100'],
            'site_region' => ['nullable', 'string', 'max:100'],
            'site_phone' => ['nullable', 'string', 'max:30'],
            'site_phone_secondary' => ['nullable', 'string', 'max:30'],
            'site_email' => ['nullable', 'email', 'max:180'],
            'site_email_secondary' => ['nullable', 'email', 'max:180'],
            'site_opening_hours' => ['nullable', 'string', 'max:1000'],
            'site_facebook' => ['nullable', 'url:http,https', 'max:255'],
            'site_linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'site_x' => ['nullable', 'url:http,https', 'max:255'],
            'site_youtube' => ['nullable', 'url:http,https', 'max:255'],
            'site_instagram' => ['nullable', 'url:http,https', 'max:255'],
            'site_whatsapp' => ['nullable', 'url:http,https', 'max:255'],

            'site_meta_title' => ['nullable', 'string', 'max:180'],
            'site_meta_description' => ['nullable', 'string', 'max:320'],
            'site_canonical_base' => ['required', 'url:http,https', 'max:255'],
            'site_og_title' => ['nullable', 'string', 'max:180'],
            'site_og_description' => ['nullable', 'string', 'max:320'],
            'site_allow_indexing' => ['required', 'boolean'],
            'site_google_verification' => ['nullable', 'string', 'max:255'],
            'site_bing_verification' => ['nullable', 'string', 'max:255'],

            'site_og_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'site_logo' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:4096',
            ],

            'site_favicon' => [
                'nullable',
                'file',
                'mimes:png,jpg,jpeg,webp,ico',
                'max:2048',
            ],
        ], [
            'site_name.required' => 'Le nom officiel du site est obligatoire.',
            'site_ministry.required' => 'Le nom du ministère de tutelle est obligatoire.',
            'site_acronym.required' => 'Le sigle est obligatoire.',
            'site_description.max' => 'La description générale ne doit pas dépasser 3 000 caractères.',
            'site_mission.max' => 'La mission ne doit pas dépasser 5 000 caractères.',
            'site_objectives.max' => 'Les objectifs ne doivent pas dépasser 5 000 caractères.',
            'site_attributions.max' => 'Les attributions ne doivent pas dépasser 5 000 caractères.',
            'site_intervention_areas.max' => 'Les domaines d’intervention ne doivent pas dépasser 5 000 caractères.',
            'site_logo.image' => 'Le logo doit être une image valide.',
            'site_logo.mimes' => 'Le logo doit être au format PNG, JPG, JPEG ou WebP.',
            'site_logo.max' => 'Le logo ne doit pas dépasser 4 Mo.',
            'site_favicon.mimes' => 'Le favicon doit être au format PNG, JPG, JPEG, WebP ou ICO.',
            'site_favicon.max' => 'Le favicon ne doit pas dépasser 2 Mo.',
        ]);

        $oldFiles = [];
        $newFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$oldFiles,
                &$newFiles
            ) {
                $textSettings = [
                    'site_name',
                    'site_acronym',
                    'site_motto',
                    'site_ministry',
                    'site_description',
                    'site_mission',
                    'site_objectives',
                    'site_attributions',
                    'site_intervention_areas',
                    'site_address',
                    'site_postal_code',
                    'site_city',
                    'site_region',
                    'site_phone',
                    'site_phone_secondary',
                    'site_email',
                    'site_email_secondary',
                    'site_opening_hours',
                    'site_facebook',
                    'site_linkedin',
                    'site_x',
                    'site_youtube',
                    'site_instagram',
                    'site_whatsapp',
                    'site_meta_title',
                    'site_meta_description',
                    'site_canonical_base',
                    'site_og_title',
                    'site_og_description',
                    'site_allow_indexing',
                    'site_google_verification',
                    'site_bing_verification',
                ];

                foreach ($textSettings as $key) {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        [
                            'group' => 'general',
                            'value' => $validated[$key] ?? '',
                            'type' => 'text',
                        ]
                    );
                }

                foreach ([
                    'site_logo' => 'settings/logo',
                    'site_favicon' => 'settings/favicon',
                    'site_og_image' => 'settings/seo',
                ] as $field => $directory) {
                    if (! $request->hasFile($field)) {
                        continue;
                    }

                    $existing = Setting::where('key', $field)->first();

                    if ($existing?->value) {
                        $oldFiles[] = $existing->value;
                    }

                    $path = $request->file($field)->storePublicly(
                        $directory,
                        'public'
                    );

                    if (! $path) {
                        throw new \RuntimeException(
                            "Impossible d'enregistrer le fichier {$field}."
                        );
                    }

                    $newFiles[] = $path;

                    Setting::updateOrCreate(
                        ['key' => $field],
                        [
                            'group' => 'general',
                            'value' => $path,
                            'type' => 'image',
                        ]
                    );
                }
            });
        } catch (Throwable $exception) {
            foreach ($newFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l’enregistrement des paramètres.');
        }

        // Actualiser les paramètres mis en cache après l'enregistrement.
        $this->siteSettings->clearCache('general');

        foreach (array_unique($oldFiles) as $path) {
            if (! in_array($path, $newFiles, true)) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Les paramètres institutionnels ont été enregistrés.');
    }
}
