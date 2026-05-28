<?php

namespace App\Mcp;

use Illuminate\Support\Facades\Config;
use Laravel\Mcp\Request;

trait DbConnection {
    public $connection = 'dynamic_mcp';
    protected function setDb(Request $request): void
    {
        Config::set('database.connections.dynamic_mcp', [
            'driver'   => 'mysql',
            'host'     => '127.0.0.1',
            'database' => $request->get('db'),
            'username' => $request->get('username'),
            'password' => $request->get('password'),
            'charset'  => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'   => '',
        ]);
    }
}
