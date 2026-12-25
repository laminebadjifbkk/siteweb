@extends('layout.admin')

@section('title', 'Aperçu de la campagne - Newsletter')
@section('heading', 'Aperçu de la campagne')
@section('subtitle', 'Vérification du rendu avant préparation de l’envoi.')

@section('content')
    <div class="admin-card">
        <div class="preview-header">
            <div>
                <h3>{{ $campaign->subject }}</h3>

                @if ($campaign->preheader)
                    <p>{{ $campaign->preheader }}</p>
                @endif
            </div>

            <a href="{{ route('admin.newsletter.show', $campaign) }}" class="btn sm">
                Retour à la campagne
            </a>
        </div>

        <div class="preview-frame">
            <iframe
                title="Aperçu de l'e-mail"
                sandbox=""
                referrerpolicy="no-referrer"
                srcdoc="{{ $campaign->html_body }}"
            ></iframe>
        </div>
    </div>

    <style>
        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .preview-header h3 {
            margin: 0 0 8px;
            color: var(--ink);
        }

        .preview-header p {
            margin: 0;
            color: var(--muted);
        }

        .preview-frame {
            width: 100%;
            min-height: 650px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
        }

        .preview-frame iframe {
            display: block;
            width: 100%;
            min-height: 650px;
            border: 0;
            background: #fff;
        }
    </style>
@endsection
