<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Surveillance Newsletter
|--------------------------------------------------------------------------
|
| Identification des destinataires bloqués en cours d'envoi.
| Aucun renvoi automatique n'est effectué.
|
*/

Schedule::command('newsletter:recover-stale --minutes=10')
    ->everyFiveMinutes()
    ->withoutOverlapping();
