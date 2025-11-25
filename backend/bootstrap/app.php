<?php


use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\CheckMaintenance;

use App\Http\Middleware\TrackVisitors;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->group('api', [
            CheckMaintenance::class,   // ->  all /api/* requests go through the maintenance check from now on
        ]);

        //<- endpoint for Visitor tracker ici





        $middleware->alias([
            'MaintenanceMode' => CheckMaintenance::class,
            'AdminOnly.php' => AdminOnly::class, //to be configured
            'TrackVisitors' => TrackVisitors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();