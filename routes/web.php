<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\ArticlePublicController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\Admin\PoleController;
use App\Http\Controllers\Admin\DomaineController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\MessageReplyController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\SettingController;

/* Routes publiques */
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/inscription', 'inscription')->name('inscription');
    Route::get('/a-propos', 'apropos')->name('a-propos');
    Route::get('/poles-regionaux', 'polesregionaux')->name('poles-regionaux');
    Route::get('/missions', 'missions')->name('missions');
    Route::get('/documentation', 'documentation')->name('documentation');
    Route::get('/actualites', 'actualites')->name('actualites');
    Route::get('/operateurs', 'operateurs')->name('operateurs');
    Route::get('/formations', 'formations')->name('formations');
    Route::get('/marches-publics', 'marchespublics')->name('marches-publics');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/certification', 'certification')->name('certification');
    Route::get('/entreprises', 'entreprises')->name('entreprises');
    Route::get('/mentions-legales', 'mentionslegales')->name('mentions-legales');
    Route::get('/plan-du-site', 'plandusite')->name('plan-du-site');
});

Route::post('/contact/message', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('messages.store');

/* Recherche globale */
Route::get('/recherche', [RechercheController::class, 'index'])
    ->name('recherche');

/* Tableau de bord */
Route::middleware(['auth', 'verified', 'can:articles.view'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
});

/* Gestion des articles */
Route::middleware(['auth', 'verified', 'can:articles.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');

        Route::middleware('can:articles.comments.manage')->group(function () {
            Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
            Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
            Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
            Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
            Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
            Route::delete('articles', [ArticleController::class, 'destroyMany'])->name('articles.destroy-many');
        });
    });

    Route::middleware(['auth', 'verified', 'can:poles.manage'])
    ->prefix('admin/poles')
    ->name('admin.poles.')
    ->controller(PoleController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{pole}/edit', 'edit')->name('edit');

        Route::put('/{pole}', 'update')->name('update');

        Route::patch('/{pole}/toggle', 'toggle')->name('toggle');
    });

/* Gestion des rubriques */
Route::middleware(['auth', 'verified', 'can:domaines.manage'])
    ->prefix('admin/domaines')
    ->name('admin.domaines.')
    ->controller(DomaineController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{domaine}/edit', 'edit')->name('edit');

        Route::put('/{domaine}', 'update')->name('update');

        Route::delete('/{domaine}', 'destroy')->name('destroy');
    });

    /* Gestion des mots-clés */
Route::middleware(['auth', 'verified', 'can:tags.manage'])
    ->prefix('admin/tags')
    ->name('admin.tags.')
    ->controller(TagController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{tag}/edit', 'edit')->name('edit');
        Route::put('/{tag}', 'update')->name('update');
        Route::delete('/{tag}', 'destroy')->name('destroy');
    });

/* Gestion des pages institutionnelles */
Route::middleware(['auth', 'verified', 'can:pages.manage'])
    ->prefix('admin/pages')
    ->name('admin.pages.')
    ->controller(PageController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{page}/edit', 'edit')->name('edit');
        Route::put('/{page}', 'update')->name('update');
        Route::patch('/{page}/toggle', 'toggle')->name('toggle');
        Route::delete('/{page}', 'destroy')->name('destroy');
    });

    /* Gestion de la bibliothèque des médias */
    Route::middleware(['auth', 'verified', 'can:medias.manage'])
        ->prefix('admin/medias')
        ->name('admin.medias.')
        ->controller(MediaController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
        });


        /* Gestion des rôles et permissions */
        Route::middleware(['auth', 'verified', 'can:roles.manage'])
            ->prefix('admin/roles')
            ->name('admin.roles.')
            ->controller(RoleController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{role}/edit', 'edit')->name('edit');
                Route::put('/{role}', 'update')->name('update');
                Route::delete('/{role}', 'destroy')->name('destroy');
            });

            /* Gestion des permissions */
            Route::middleware(['auth', 'verified', 'can:roles.manage'])
                ->prefix('admin/permissions')
                ->name('admin.permissions.')
                ->controller(PermissionController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{permission}/edit', 'edit')->name('edit');
                    Route::put('/{permission}', 'update')->name('update');
                    Route::delete('/{permission}', 'destroy')->name('destroy');
                });


                /* Gestion de l'équipe et des contacts */
            Route::middleware(['auth', 'verified', 'can:contacts.manage'])
                ->prefix('admin/contacts')
                ->name('admin.contacts.')
                ->controller(ContactController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')->name('create');

                    Route::post('/', 'store')->name('store');

                    Route::get('/{contact}/edit', 'edit')->name('edit');

                    Route::put('/{contact}', 'update')->name('update');

                    Route::get('/{contact}', 'show')->name('show');

                    Route::patch('/{contact}/toggle', 'toggle')->name('toggle');

                    Route::delete('/{contact}', 'destroy')->name('destroy');
                });


            Route::get('/actualites/{slug}', [ArticlePublicController::class, 'show'])
            ->name('articles.show');
            Route::post('/actualites/{slug}/commentaires', [ArticlePublicController::class, 'commenter'])
                ->middleware('throttle:5,1')->name('articles.comment');

    Route::middleware(['auth', 'verified', 'can:articles.comments.manage'])
    ->prefix('admin/commentaires')->name('admin.comments.')
    ->controller(CommentController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/{comment}', 'approve')->name('approve');
        Route::delete('/{comment}', 'destroy')->name('destroy');
    });

    /* Gestion des messages reçus */
    Route::middleware(['auth', 'verified', 'can:messages.manage'])
        ->prefix('admin/messages')
        ->name('admin.messages.')
        ->controller(AdminMessageController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{message}', 'show')->name('show');
            Route::patch('/{message}/toggle', 'toggle')->name('toggle');
            Route::delete('/{message}', 'destroy')->name('destroy');
            Route::post('/{message}/replies', [
            MessageReplyController::class,
            'store',
        ])->name('replies.store');

        Route::post('/{message}/replies/{reply}/retry', [
            MessageReplyController::class,
            'retry',
        ])->name('replies.retry');
        });


        /* Newsletter publique */
        Route::prefix('newsletter')->name('newsletter.')->group(function () {
            Route::post('/inscription', [NewsletterController::class, 'subscribe'])
                ->middleware('throttle:5,1')
                ->name('subscribe');

            Route::get('/confirmer/{token}', [NewsletterController::class, 'confirm'])
                ->middleware(['signed', 'throttle:10,1'])
                ->name('confirm');

            Route::post('/confirmer/{token}', [NewsletterController::class, 'confirmStore'])
                ->middleware(['signed', 'throttle:5,1'])
                ->name('confirm.store');

            Route::get('/desinscription/{token}', [NewsletterController::class, 'unsubscribeForm'])
                ->middleware('throttle:10,1')
                ->name('unsubscribe.form');

            Route::post('/desinscription/{token}', [NewsletterController::class, 'unsubscribe'])
                ->middleware('throttle:5,1')
                ->name('unsubscribe');
        });


        /* Gestion de la newsletter */
        Route::middleware(['auth', 'verified', 'can:newsletter.manage'])
            ->prefix('admin/newsletter')
            ->name('admin.newsletter.')
            ->controller(AdminNewsletterController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/abonnes', 'subscribers')->name('subscribers');

                Route::get('/campagnes/create', 'create')->name('create');

                Route::post('/campagnes', 'store')->name('store');

                Route::get('/campagnes/{campaign}/edit', 'edit')->name('edit');

                Route::put('/campagnes/{campaign}', 'update')->name('update');

                Route::get('/campagnes/{campaign}/preview', 'preview')->name('preview');

                Route::post('/campagnes/{campaign}/preparer', 'prepare')->name('prepare');

                Route::post('/campagnes/{campaign}/lancer', 'launch')->name('launch');

                Route::post('/campagnes/{campaign}/relancer', 'retry')->name('retry');

                Route::get('/campagnes/{campaign}', 'show')->name('show');
            });


        /* Paramètres généraux du site */
        Route::middleware(['auth', 'verified', 'can:settings.manage'])
            ->prefix('admin/parametres')
            ->name('admin.settings.')
            ->controller(SettingController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::put('/', 'update')->name('update');
            });

        /* Gestion des utilisateurs */
        Route::middleware(['auth', 'verified', 'can:users.manage'])
            ->prefix('admin/users')
            ->name('admin.users.')
            ->controller(UserController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{user}/edit', 'edit')->name('edit');
                Route::put('/{user}', 'update')->name('update');
                Route::delete('/{user}', 'destroy')->name('destroy');
                Route::post('/{user}/resend-password-link', 'resendPasswordLink')->name('resend-password-link');
            });

        /* Profil */
        Route::middleware('auth')->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

require __DIR__.'/auth.php';
