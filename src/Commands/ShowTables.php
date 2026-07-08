<?php
namespace Sentix\RemoteCommand\Commands;

use Illuminate\Support\Facades\DB;

class ShowTables 
{
    public function execute(array $params = [])
    {
        $tables = DB::select('SHOW TABLES');

        return response()->json([
            'tables' => $tables
        ]);
    }
}