@extends('layout.admin')

@section('title', 'Paramètres du site')
@section('heading', 'Paramètres du site')

@section('content')
    <style>
        .settings-wrap {
            max-width: 1100px;
            margin: 0 auto;
        }

        .settings-intro {
            margin-bottom: 24px;
            color: #64748b;
            line-height: 1.6;
        }

        .settings-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 26px;
            margin-bottom: 22px;
        }

        .settings-card h2 {
            margin: 0 0 6px;
            font-size: 19px;
            color: #172033;
        }

        .settings-card>p {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .settings-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .settings-section-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            border-radius: 9px;
            background: #fff3e5;
            color: #d97400;
            font-weight: 800;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .settings-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .settings-field.full {
            grid-column: 1 / -1;
        }

        .settings-field label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .settings-field input,
        .settings-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 13px;
            border: 1px solid #d8dee8;
            border-radius: 8px;
            background: #fff;
            color: #172033;
            font: inherit;
        }

        .settings-field input:focus,
        .settings-field textarea:focus {
            outline: none;
            border-color: #F28500;
            box-shadow: 0 0 0 3px rgba(242, 133, 0, .12);
        }

        .settings-field textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.65;
        }

        .settings-field textarea.list-input {
            min-height: 155px;
        }

        .settings-help {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .settings-preview {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 125px;
            padding: 15px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
        }

        .settings-preview img {
            max-width: 100%;
            max-height: 100px;
            object-fit: contain;
        }

        .settings-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .settings-submit {
            border: 0;
            border-radius: 8px;
            padding: 13px 24px;
            background: #F28500;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease;
        }

        .settings-submit:hover {
            background: #d97400;
        }

        .settings-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .settings-alert.success {
            background: #ecfdf5;
            color: #166534;
        }

        .settings-alert.error,
        .settings-errors {
            background: #fef2f2;
            color: #991b1b;
        }

        .settings-errors {
            margin-bottom: 18px;
            padding: 14px 18px;
            border-radius: 8px;
        }

        .settings-errors ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        @media (max-width: 700px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .settings-field.full {
                grid-column: auto;
            }

            .settings-card {
                padding: 18px;
            }

            .settings-actions {
                justify-content: stretch;
            }

            .settings-submit {
                width: 100%;
            }
        }
    </style>

    <div class="settings-wrap">
        <p class="settings-intro">
            Gérez les informations institutionnelles et les éléments
            d'identification utilisés par le site web de l'ONFP.
        </p>

        @if (session('success'))
            <div class="settings-alert success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="settings-alert error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="settings-errors" role="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- IDENTITÉ INSTITUTIONNELLE --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">1</span>
                    <h2>Identité institutionnelle</h2>
                </div>

                <p>
                    Informations officielles permettant d'identifier
                    l'établissement.
                </p>

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label for="site_ministry">Ministère de tutelle</label>
                        <input type="text" id="site_ministry" name="site_ministry"
                            value="{{ old('site_ministry', $settings['site_ministry']) }}" maxlength="180" required>
                    </div>

                    <div class="settings-field full">
                        <label for="site_name">Nom officiel de l'institution</label>
                        <input type="text" id="site_name" name="site_name"
                            value="{{ old('site_name', $settings['site_name']) }}" maxlength="180" required>
                    </div>

                    <div class="settings-field">
                        <label for="site_acronym">Sigle</label>
                        <input type="text" id="site_acronym" name="site_acronym"
                            value="{{ old('site_acronym', $settings['site_acronym']) }}" maxlength="30" required>
                    </div>

                    <div class="settings-field">
                        <label for="site_motto">Devise institutionnelle</label>
                        <input type="text" id="site_motto" name="site_motto"
                            value="{{ old('site_motto', $settings['site_motto']) }}" maxlength="180">
                    </div>
                </div>
            </section>

            {{-- PRÉSENTATION GÉNÉRALE --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">2</span>
                    <h2>Présentation générale</h2>
                </div>

                <p>
                    Présentation synthétique de l'ONFP destinée à faire connaître
                    l'institution aux visiteurs du site.
                </p>

                <div class="settings-field">
                    <label for="site_description">Description institutionnelle</label>
                    <textarea id="site_description" name="site_description" maxlength="3000"
                        placeholder="Présentez l'institution, son rôle et son positionnement...">{{ old('site_description', $settings['site_description']) }}</textarea>

                    <span class="settings-help">
                        Maximum 3 000 caractères. Privilégiez un texte clair,
                        officiel et accessible au grand public.
                    </span>
                </div>
            </section>

            {{-- MISSION --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">3</span>
                    <h2>Mission institutionnelle</h2>
                </div>

                <p>
                    Décrivez la mission principale confiée à l'ONFP.
                </p>

                <div class="settings-field">
                    <label for="site_mission">Mission principale</label>
                    <textarea id="site_mission" name="site_mission" maxlength="5000"
                        placeholder="Saisissez ici la formulation officielle de la mission de l'ONFP...">{{ old('site_mission', $settings['site_mission']) }}</textarea>

                    <span class="settings-help">
                        Utilisez de préférence la formulation institutionnelle
                        validée par la Direction générale.
                    </span>
                </div>
            </section>

            {{-- OBJECTIFS --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">4</span>
                    <h2>Objectifs institutionnels</h2>
                </div>

                <p>
                    Présentez les principaux objectifs poursuivis par l'institution.
                </p>

                <div class="settings-field">
                    <label for="site_objectives">Liste des objectifs</label>
                    <textarea class="list-input" id="site_objectives" name="site_objectives" maxlength="5000"
                        placeholder="Premier objectif&#10;Deuxième objectif&#10;Troisième objectif">{{ old('site_objectives', $settings['site_objectives']) }}</textarea>

                    <span class="settings-help">
                        Conseil : saisissez un objectif par ligne. Évitez les
                        numérotations manuelles ; elles pourront être générées
                        lors de l'affichage public.
                    </span>
                </div>
            </section>

            {{-- ATTRIBUTIONS --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">5</span>
                    <h2>Attributions</h2>
                </div>

                <p>
                    Renseignez les principales attributions et responsabilités
                    institutionnelles de l'ONFP.
                </p>

                <div class="settings-field">
                    <label for="site_attributions">Liste des attributions</label>
                    <textarea class="list-input" id="site_attributions" name="site_attributions" maxlength="5000"
                        placeholder="Première attribution&#10;Deuxième attribution&#10;Troisième attribution">{{ old('site_attributions', $settings['site_attributions']) }}</textarea>

                    <span class="settings-help">
                        Une attribution par ligne. Renseignez uniquement les
                        attributions confirmées par les documents officiels.
                    </span>
                </div>
            </section>

            {{-- DOMAINES D'INTERVENTION --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">6</span>
                    <h2>Domaines d'intervention</h2>
                </div>

                <p>
                    Présentez les domaines dans lesquels l'ONFP intervient.
                </p>

                <div class="settings-field">
                    <label for="site_intervention_areas">Liste des domaines</label>
                    <textarea class="list-input" id="site_intervention_areas" name="site_intervention_areas"
                        maxlength="5000"
                        placeholder="Premier domaine&#10;Deuxième domaine&#10;Troisième domaine">{{ old('site_intervention_areas', $settings['site_intervention_areas']) }}</textarea>

                    <span class="settings-help">
                        Un domaine par ligne. Cette organisation facilitera
                        leur présentation sous forme de liste ou de blocs
                        sur le site public.
                    </span>
                </div>
            </section>

            {{-- COORDONNÉES ET CONTACTS --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">7</span>
                    <h2>Coordonnées et contacts</h2>
                </div>

                <p>
                    Informations officielles permettant au public, aux partenaires
                    et aux bénéficiaires de contacter et de localiser l'ONFP.
                </p>

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label for="site_address">Adresse du siège</label>
                        <input type="text" id="site_address" name="site_address"
                            value="{{ old('site_address', $settings['site_address']) }}" maxlength="255"
                            placeholder="Adresse officielle du siège de l'ONFP">
                    </div>

                    <div class="settings-field">
                        <label for="site_postal_code">Code postal</label>
                        <input type="text" id="site_postal_code" name="site_postal_code"
                            value="{{ old('site_postal_code', $settings['site_postal_code']) }}" maxlength="20">
                    </div>

                    <div class="settings-field">
                        <label for="site_city">Ville</label>
                        <input type="text" id="site_city" name="site_city"
                            value="{{ old('site_city', $settings['site_city']) }}" maxlength="100" placeholder="Dakar">
                    </div>

                    <div class="settings-field full">
                        <label for="site_region">Région</label>
                        <input type="text" id="site_region" name="site_region"
                            value="{{ old('site_region', $settings['site_region']) }}" maxlength="100"
                            placeholder="Région de Dakar">
                    </div>

                    <div class="settings-field">
                        <label for="site_phone">Téléphone principal</label>
                        <input type="tel" id="site_phone" name="site_phone"
                            value="{{ old('site_phone', $settings['site_phone']) }}" maxlength="30"
                            placeholder="+221 XX XXX XX XX">
                    </div>

                    <div class="settings-field">
                        <label for="site_phone_secondary">Téléphone secondaire</label>
                        <input type="tel" id="site_phone_secondary" name="site_phone_secondary"
                            value="{{ old('site_phone_secondary', $settings['site_phone_secondary']) }}" maxlength="30"
                            placeholder="+221 XX XXX XX XX">
                    </div>

                    <div class="settings-field">
                        <label for="site_email">Adresse e-mail officielle</label>
                        <input type="email" id="site_email" name="site_email"
                            value="{{ old('site_email', $settings['site_email']) }}" maxlength="180"
                            placeholder="contact@onfp.sn">
                    </div>

                    <div class="settings-field">
                        <label for="site_email_secondary">Adresse e-mail secondaire</label>
                        <input type="email" id="site_email_secondary" name="site_email_secondary"
                            value="{{ old('site_email_secondary', $settings['site_email_secondary']) }}" maxlength="180"
                            placeholder="Adresse e-mail secondaire">
                    </div>

                    <div class="settings-field full">
                        <label for="site_opening_hours">Horaires d'ouverture</label>
                        <textarea id="site_opening_hours" name="site_opening_hours" maxlength="1000"
                            placeholder="Exemple :&#10;Lundi au vendredi : 8h00 - 17h00">{{ old('site_opening_hours', $settings['site_opening_hours']) }}</textarea>

                        <span class="settings-help">
                            Indiquez les horaires officiels d'accueil du public.
                        </span>
                    </div>

                </div>
            </section>


            {{-- RÉSEAUX SOCIAUX --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">8</span>
                    <h2>Réseaux sociaux</h2>
                </div>

                <p>
                    Gérez les liens vers les comptes officiels de l'ONFP.
                    Les réseaux non renseignés ne seront pas affichés sur le site public.
                </p>

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label for="site_facebook">Facebook</label>
                        <input type="url" id="site_facebook" name="site_facebook"
                            value="{{ old('site_facebook', $settings['site_facebook']) }}" maxlength="255"
                            placeholder="https://www.facebook.com/...">
                    </div>

                    <div class="settings-field full">
                        <label for="site_linkedin">LinkedIn</label>
                        <input type="url" id="site_linkedin" name="site_linkedin"
                            value="{{ old('site_linkedin', $settings['site_linkedin']) }}" maxlength="255"
                            placeholder="https://www.linkedin.com/company/...">
                    </div>

                    <div class="settings-field full">
                        <label for="site_x">X (anciennement Twitter)</label>
                        <input type="url" id="site_x" name="site_x" value="{{ old('site_x', $settings['site_x']) }}"
                            maxlength="255" placeholder="https://x.com/...">
                    </div>

                    <div class="settings-field full">
                        <label for="site_youtube">YouTube</label>
                        <input type="url" id="site_youtube" name="site_youtube"
                            value="{{ old('site_youtube', $settings['site_youtube']) }}" maxlength="255"
                            placeholder="https://www.youtube.com/@...">
                    </div>

                    <div class="settings-field full">
                        <label for="site_instagram">Instagram</label>
                        <input type="url" id="site_instagram" name="site_instagram"
                            value="{{ old('site_instagram', $settings['site_instagram']) }}" maxlength="255"
                            placeholder="https://www.instagram.com/...">
                    </div>

                    <div class="settings-field full">
                        <label for="site_whatsapp">WhatsApp</label>
                        <input type="url" id="site_whatsapp" name="site_whatsapp"
                            value="{{ old('site_whatsapp', $settings['site_whatsapp']) }}" maxlength="255"
                            placeholder="https://wa.me/221...">

                        <span class="settings-help">
                            Utilisez un lien WhatsApp au format https://wa.me/221XXXXXXXXX,
                            avec l'indicatif du pays et sans espaces.
                        </span>
                    </div>

                </div>
            </section>

            {{-- LOGO --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">9</span>
                    <h2>Logo institutionnel</h2>
                </div>

                <p>
                    Logo utilisé pour identifier l'ONFP sur le site.
                    Le fichier original sera conservé sans recadrage automatique.
                </p>

                <div class="settings-grid">
                    <div class="settings-field">
                        <label for="site_logo">Nouveau logo</label>
                        <input type="file" id="site_logo" name="site_logo" accept=".png,.jpg,.jpeg,.webp">
                        <span class="settings-help">
                            PNG, JPG, JPEG ou WebP. Taille maximale : 4 Mo.
                        </span>
                    </div>

                    <div class="settings-field">
                        <label>Logo actuellement enregistré</label>
                        <div class="settings-preview">
                            @if ($settings['site_logo'])
                                <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo actuel de l'ONFP">
                            @else
                                <span class="settings-help">
                                    Aucun logo enregistré.
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- FAVICON --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">10</span>
                    <h2>Favicon</h2>
                </div>

                <p>
                    Petite icône affichée dans l'onglet du navigateur.
                </p>

                <div class="settings-grid">
                    <div class="settings-field">
                        <label for="site_favicon">Nouveau favicon</label>
                        <input type="file" id="site_favicon" name="site_favicon" accept=".png,.jpg,.jpeg,.webp,.ico">
                        <span class="settings-help">
                            PNG, JPG, JPEG, WebP ou ICO. Taille maximale : 2 Mo.
                        </span>
                    </div>

                    <div class="settings-field">
                        <label>Favicon actuellement enregistré</label>
                        <div class="settings-preview">
                            @if ($settings['site_favicon'])
                                <img src="{{ asset('storage/' . $settings['site_favicon']) }}" alt="Favicon actuel">
                            @else
                                <span class="settings-help">
                                    Aucun favicon enregistré.
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- SEO --}}
            <section class="settings-card">
                <div class="settings-section-heading">
                    <span class="settings-section-number">11</span>
                    <h2>Référencement SEO</h2>
                </div>

                <p>
                    Configurez les informations utilisées par les moteurs de recherche
                    et les plateformes de partage pour présenter le site institutionnel.
                </p>

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label for="site_meta_title">Titre SEO par défaut</label>
                        <input type="text" id="site_meta_title" name="site_meta_title"
                            value="{{ old('site_meta_title', $settings['site_meta_title']) }}" maxlength="180"
                            placeholder="ONFP | Office National de Formation Professionnelle">
                        <span class="settings-help">
                            Titre général utilisé lorsque la page ne possède pas son propre titre SEO.
                        </span>
                    </div>

                    <div class="settings-field full">
                        <label for="site_meta_description">Description SEO par défaut</label>
                        <textarea id="site_meta_description" name="site_meta_description" rows="3" maxlength="320"
                            placeholder="Présentez brièvement l'institution et ses missions.">{{ old('site_meta_description', $settings['site_meta_description']) }}</textarea>
                        <span class="settings-help">
                            Description générale utilisée en l'absence d'une description propre à la page.
                        </span>
                    </div>

                    <div class="settings-field full">
                        <label for="site_canonical_base">URL canonique de référence</label>
                        <input type="url" id="site_canonical_base" name="site_canonical_base"
                            value="{{ old('site_canonical_base', $settings['site_canonical_base']) }}" maxlength="255"
                            required placeholder="https://www.onfp.sn">
                        <span class="settings-help">
                            Adresse officielle du site. Ne pas ajouter de chemin de page ni de barre oblique finale.
                            Cette adresse reste indépendante de l'environnement local.
                        </span>
                    </div>

                    <div class="settings-field full">
                        <label for="site_og_title">Titre de partage par défaut</label>
                        <input type="text" id="site_og_title" name="site_og_title"
                            value="{{ old('site_og_title', $settings['site_og_title']) }}" maxlength="180"
                            placeholder="ONFP - Formation professionnelle au Sénégal">
                    </div>

                    <div class="settings-field full">
                        <label for="site_og_description">Description de partage par défaut</label>
                        <textarea id="site_og_description" name="site_og_description" rows="3" maxlength="320"
                            placeholder="Texte affiché lors du partage des pages.">{{ old('site_og_description', $settings['site_og_description']) }}</textarea>
                    </div>

                    <div class="settings-field">
                        <label for="site_og_image">Image de partage (Open Graph)</label>
                        <input type="file" id="site_og_image" name="site_og_image" accept=".jpg,.jpeg,.png,.webp">
                        <span class="settings-help">
                            JPG, JPEG, PNG ou WebP. Taille maximale : 4 Mo.
                            Format conseillé : 1200 × 630 pixels.
                        </span>
                    </div>

                    <div class="settings-field">
                        <label>Image de partage actuellement enregistrée</label>
                        <div class="settings-preview">
                            @if (!empty($settings['site_og_image']))
                                <img src="{{ asset('storage/' . $settings['site_og_image']) }}" alt="Image Open Graph actuelle">
                            @else
                                <span class="settings-help">
                                    Aucune image de partage enregistrée.
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="settings-field full">
                        <label>Autoriser l'indexation du site</label>

                        <label style="display:flex;align-items:center;gap:10px;font-weight:400;">
                            <input type="hidden" name="site_allow_indexing" value="0">
                            <input type="checkbox" name="site_allow_indexing" id="site_allow_indexing" value="1"
                                style="width:auto;" @checked((bool) old('site_allow_indexing', $settings['site_allow_indexing']))>
                            Autoriser les moteurs de recherche à indexer les pages publiques.
                        </label>

                        <span class="settings-help">
                            Désactiver cette option empêchera l'indexation des pages publiques
                            par les directives SEO. Les espaces administratifs resteront protégés
                            par leurs mécanismes d'authentification.
                        </span>
                    </div>

                    <div class="settings-field">
                        <label for="site_google_verification">Vérification Google</label>
                        <input type="text" id="site_google_verification" name="site_google_verification"
                            value="{{ old('site_google_verification', $settings['site_google_verification']) }}"
                            maxlength="255" placeholder="Code de vérification Google">
                    </div>

                    <div class="settings-field">
                        <label for="site_bing_verification">Vérification Bing</label>
                        <input type="text" id="site_bing_verification" name="site_bing_verification"
                            value="{{ old('site_bing_verification', $settings['site_bing_verification']) }}" maxlength="255"
                            placeholder="Code de vérification Bing">
                    </div>

                </div>
            </section>

            <div class="settings-actions">
                <button type="submit" class="settings-submit">
                    Enregistrer les paramètres
                </button>
            </div>
        </form>
    </div>
@endsection
