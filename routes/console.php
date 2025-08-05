<?php

use App\Console\Commands\MakeInterface;
use App\Console\Commands\MakeService;
use App\Console\Commands\ProcessQueueCommand;
use App\Console\Commands\PurgeDeletedUsers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

//# registering make service class command
Artisan::command('make:service {name}', function ($name) {
    $this->call(MakeService::class, ['name' => $name]);
});

//~ registering make interface class command
Artisan::command('make:interface {name}', function ($name) {
    $this->call(MakeInterface::class, ['name' => $name]);
});

Schedule::command(ProcessQueueCommand::class)->everyTenSeconds();
Schedule::command(PurgeDeletedUsers::class)->dailyAt('02:00');
