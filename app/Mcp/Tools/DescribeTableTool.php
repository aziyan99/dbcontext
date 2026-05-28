<?php

namespace App\Mcp\Tools;

use App\Mcp\DbConnection;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Throwable;

class DescribeTableTool extends Tool
{
    use DbConnection;

    protected string $name = 'describe-table';

    protected string $description = <<<'MARKDOWN'
        Describe table structure
    MARKDOWN;


    public function handle(Request $request): Response
    {
        $this->setDb($request);

        try {
            DB::purge($this->connection);

            $table = $request->get('table');
            if (!Schema::connection($this->connection)->hasTable($table)) {
                return Response::text("Table '$table' does not exist.");
            }

            $schemaInfo = [
                'table' => $table,
                'columns' => Schema::connection($this->connection)->getColumns($table),
                'foreign_keys' => Schema::connection($this->connection)->getForeignKeys($table),
                'indexes' => Schema::connection($this->connection)->getIndexes($table),
            ];

            return Response::text(json_encode($schemaInfo, JSON_PRETTY_PRINT));
        } catch (Throwable $e) {
            return Response::text("Connection failed: " . $e->getMessage());
        } finally {
            DB::disconnect($this->connection);
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'db' => $schema->string()
                ->description('Database name')
                ->required(),
            'username' => $schema->string()
                ->description('Database username')
                ->required(),
            'password' => $schema->string()
                ->description('Database password')
                ->required(),
            'table' => $schema->string()
                ->description('Table name')
                ->required(),
        ];
    }
}
