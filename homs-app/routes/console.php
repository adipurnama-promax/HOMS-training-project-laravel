<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('homs:about', function () {
    $this->info('HOMS Laravel 12 starter — cek README.md untuk instalasi dan batas fitur.');
})->purpose('Show HOMS project information');
