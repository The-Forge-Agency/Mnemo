<?php

use App\Http\Middleware\ResolveProjectFromToken;
use App\Mcp\Servers\MnemoServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/{token}', MnemoServer::class)
    ->middleware([ResolveProjectFromToken::class, 'throttle:120,1'])
    ->name('mcp.endpoint');
