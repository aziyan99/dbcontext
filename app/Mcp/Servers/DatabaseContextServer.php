<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\DescribeTableTool;
use App\Mcp\Tools\ExecuteSqlTool;
use Laravel\Mcp\Server;

class DatabaseContextServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'DB Context Server';

    /**
     * The MCP server's version.
     */
    protected string $version = '0.0.1';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = <<<'MARKDOWN'
        Provide tools to describe table and execute select query.
    MARKDOWN;

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        DescribeTableTool::class,
        ExecuteSqlTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        //
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        //
    ];
}
