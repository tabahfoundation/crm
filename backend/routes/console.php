<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('app:ping', function () { $this->info('pong'); });
Schedule::command('campaigns:dispatch-scheduled')->everyMinute();
Schedule::command('whatsapp:dispatch-scheduled')->everyMinute();
