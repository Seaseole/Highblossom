<?php

use App\Providers\AiServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\AuthServiceProvider;
use App\Providers\EventServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\PasswordRulesServiceProvider;
use App\Providers\QueueMonitoringServiceProvider;
use App\Providers\SeoServiceProvider;
use App\Providers\ViewServiceProvider;
use Laravel\Passkeys\PasskeysServiceProvider;

return [
    FortifyServiceProvider::class,
    PasswordRulesServiceProvider::class,
    AuthServiceProvider::class,
    SeoServiceProvider::class,
    EventServiceProvider::class,
    PasskeysServiceProvider::class,
    AppServiceProvider::class,
    QueueMonitoringServiceProvider::class,
    ViewServiceProvider::class,
    AiServiceProvider::class,
];
