<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * Les middleware globaux appliqués à chaque requête.
     *
     * @var array<int, class-string|string>
     */


protected $routeMiddleware = [
    // middlewares Laravel par défaut
    'auth' => \App\Http\Middleware\Authenticate::class,

    // tes middlewares personnalisés
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'role' => \App\Http\Middleware\CheckRole::class,
];
};
