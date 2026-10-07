<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * Les proxies de confiance
     */
    protected $proxies = '*';

    /**
     * Les headers utilisés
     */
    protected $headers = \Illuminate\Http\Request::HEADER_X_FORWARDED_ALL;

}
