<?php

namespace App\Mcp\Tools;

use App\Mcp\DbConnection;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;
use Throwable;

class ExecuteSqlTool extends Tool
{
    use DbConnection;

    protected string $name = 'execute-sql';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Run SQL SELECT query
    MARKDOWN;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $this->setDb($request);

        try {
            DB::purge($this->connection);
            $sql = $request->get('query');

            $forbidden = ['drop', 'truncate', 'delete', 'update', 'insert'];
            foreach ($forbidden as $word) {
                if (stripos($sql, $word) !== false) {
                    return Response::text("Error: Only SELECT queries are permitted for safety.");
                }
            }

            $results = DB::connection($this->connection)->select($sql);

            if (empty($results)) {
                return Response::text("Query executed successfully, but returned no results.");
            }

            return Response::text(json_encode($results, JSON_PRETTY_PRINT));
        } catch (Throwable $e) {
            return Response::text("Connection failed: " . $e->getMessage());
        } finally {
            DB::disconnect($this->connection);
        }
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\Contracts\JsonSchema\JsonSchema>
     */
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
            'query' => $schema->string()
                ->description('The full SQL SELECT query to execute.')
                ->required(),
        ];
    }
}
