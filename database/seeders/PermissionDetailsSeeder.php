<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionDetail;
use Illuminate\Database\Seeder;
use RuntimeException;

class PermissionDetailsSeeder extends Seeder
{
    public function run(): void
    {
        $details = [
            'articles.comments.manage' => [
                'label' => 'Gérer les commentaires',
                'description' => 'Consulter, modérer, approuver et supprimer les commentaires des articles.',
                'module' => 'Articles',
            ],
            'articles.create' => [
                'label' => 'Créer des articles',
                'description' => 'Créer de nouveaux articles dans le système.',
                'module' => 'Articles',
            ],
            'articles.delete' => [
                'label' => 'Supprimer des articles',
                'description' => 'Supprimer des articles du système.',
                'module' => 'Articles',
            ],
            'articles.publish' => [
                'label' => 'Publier des articles',
                'description' => 'Publier les articles et les rendre accessibles au public.',
                'module' => 'Articles',
            ],
            'articles.submit-review' => [
                'label' => 'Soumettre à validation',
                'description' => 'Soumettre un article pour examen et validation éditoriale.',
                'module' => 'Articles',
            ],
            'articles.update-any' => [
                'label' => 'Modifier tous les articles',
                'description' => 'Modifier les articles indépendamment de leur auteur.',
                'module' => 'Articles',
            ],
            'articles.update-own' => [
                'label' => 'Modifier ses articles',
                'description' => 'Modifier uniquement les articles créés par son propre compte.',
                'module' => 'Articles',
            ],
            'articles.view' => [
                'label' => 'Consulter les articles',
                'description' => 'Accéder aux articles dans l’administration.',
                'module' => 'Articles',
            ],
            'domaines.manage' => [
                'label' => 'Gérer les rubriques',
                'description' => 'Créer, modifier et supprimer les rubriques éditoriales.',
                'module' => 'Rubriques',
            ],
            'medias.manage' => [
                'label' => 'Gérer les médias',
                'description' => 'Gérer les images, documents et fichiers multimédias.',
                'module' => 'Médias',
            ],
            'pages.manage' => [
                'label' => 'Gérer les pages institutionnelles',
                'description' => 'Créer, modifier, publier et supprimer les pages institutionnelles.',
                'module' => 'Pages',
            ],
            'poles.manage' => [
                'label' => 'Gérer les pôles territoriaux',
                'description' => 'Administrer les pôles territoriaux de l’ONFP.',
                'module' => 'Pôles territoriaux',
            ],
            'messages.manage' => [
                'label' => 'Gérer les messages reçus',
                'description' => 'Consulter, marquer comme lus et supprimer les messages envoyés par les visiteurs du site.',
                'module' => 'Messages reçus',
            ],
            'newsletter.manage' => [
                'label' => 'Gérer la newsletter',
                'description' => 'Gérer les abonnés, les campagnes, leur programmation et le suivi des envois.',
                'module' => 'Newsletter',
            ],
            'roles.manage' => [
                'label' => 'Gérer les rôles et permissions',
                'description' => 'Administrer les rôles et les autorisations des comptes.',
                'module' => 'Sécurité',
            ],
            'settings.manage' => [
                'label' => 'Gérer les paramètres',
                'description' => 'Administrer les paramètres généraux du site.',
                'module' => 'Paramètres',
            ],
            'tags.manage' => [
                'label' => 'Gérer les mots-clés',
                'description' => 'Créer, modifier et supprimer les mots-clés éditoriaux.',
                'module' => 'Mots-clés',
            ],
            'users.manage' => [
                'label' => 'Gérer les utilisateurs',
                'description' => 'Créer, modifier, administrer et supprimer les comptes utilisateurs.',
                'module' => 'Utilisateurs',
            ],
        ];

        foreach ($details as $name => $data) {
            $permission = Permission::where('name', $name)
                ->where('guard_name', 'web')
                ->first();

            if (! $permission) {
                throw new RuntimeException(
                    "La permission {$name} est introuvable."
                );
            }

            PermissionDetail::updateOrCreate(
                ['permission_id' => $permission->id],
                $data
            );
        }
    }
}
