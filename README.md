# DB Context Server (MCP)

A Laravel-based Model Context Protocol (MCP) server that exposes database inspection and querying capabilities.

## Features

The server registers two key tools via `laravel/mcp`:

1. **`describe-table`**
   - **Purpose**: Retrieve structural information about a table.
   - **Outputs**: Table columns, types, foreign keys, and indexes.
   - **Parameters**: `db`, `username`, `password`, `table`.

2. **`execute-sql`**
   - **Purpose**: Run SQL `SELECT` queries.
   - **Safety**: Automatically rejects mutative queries (`INSERT`, `UPDATE`, `DELETE`, `DROP`, `TRUNCATE`) to ensure read-only safety.
   - **Parameters**: `db`, `username`, `password`, `query`.

## Usage via Artisan CLI

You can manage, start, and debug the MCP server directly using Laravel's Artisan CLI:

### 1. Start the MCP Server
To start the `database-context` server on standard I/O (stdin/stdout):
```bash
php artisan mcp:start database-context
```

### Antigravity IDE
```
{
    "mcpServers": {
        "dbcontext": {
            "command": "php",
            "args": [
                "/<path>/DBContext/artisan",
                "mcp:start",
                "database-context"
            ]
        }
    }
}
```

### 2. Run the MCP Inspector
To interactively debug, test, and run the registered tools using the Laravel MCP Inspector interface:
```bash
php artisan mcp:inspector
```

## Configuration & Setup

### Dynamic Database Connections
Rather than using a single static connection from your `.env`, this server utilizes a dynamic connection trait (`dynamic_mcp`). The tools dynamically configure and purge database connections using the credentials provided by the MCP client request (`db`, `username`, `password`).

### Installation
To set up the application environment:
```bash
composer install
cp .env.example .env
php artisan key:generate
```
or run the setup script:
```bash
composer run-script setup
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
