<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('service-desk:about', function () {
    $this->comment('Enterprise Service Desk — Laravel foundation');
})->purpose('Display Service Desk application information');
