<?php

use App\Mcp\Servers\DatabaseContextServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('database-context', DatabaseContextServer::class);
