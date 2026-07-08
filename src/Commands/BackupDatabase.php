<?php

namespace Sentix\RemoteCommand\Commands;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Spatie\DbDumper\Databases\MySql;

class BackupDatabase
{
    public function execute(array $params = [])
    {
        $db   = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $fileName = 'backup_' . date('Y_m_d_H_i_s') . '.sql';
        $path = public_path("backups/" . $fileName);

        if (!File::exists(public_path('backups'))) {
            File::makeDirectory(public_path('backups'), 0755, true);
        }

        try {

            // ==============================
            // 1. TRY SPATIE DBDUMPER FIRST
            // ==============================
            MySql::create()
                ->setDbName($db)
                ->setUserName($user)
                ->setPassword($pass)
                ->setHost($host)
                ->dumpToFile($path);

            return response()->json([
                'message' => 'Backup created using Spatie DbDumper',
                'file' => $path
            ]);

        } catch (\Exception $e) {

            // ==============================
            // 2. FALLBACK: PURE PHP METHOD
            // ==============================

            try {
                $sql = "";

                $tables = DB::select('SHOW TABLES');

                foreach ($tables as $table) {
                    $table = array_values(get_object_vars($table))[0];

                    // Table structure
                    $create = DB::select("SHOW CREATE TABLE `$table`")[0];
                    $sql .= "\n\n" . $create->{'Create Table'} . ";\n\n";

                    // Table data
                    $rows = DB::table($table)->get();

                    foreach ($rows as $row) {
                        $row = (array) $row;

                        $values = array_map(function ($value) {
                            return is_null($value)
                                ? "NULL"
                                : "'" . addslashes($value) . "'";
                        }, $row);

                        $sql .= "INSERT INTO `$table` VALUES (" . implode(",", $values) . ");\n";
                    }
                }

                File::put($path, $sql);

                return response()->json([
                    'message' => 'Backup created using PHP fallback method',
                    'file' => $path,
                    'spatie_error' => $e->getMessage()
                ]);

            } catch (\Exception $ex) {

                return response()->json([
                    'message' => 'Backup failed completely',
                    'spatie_error' => $e->getMessage(),
                    'php_error' => $ex->getMessage()
                ], 500);
            }
        }
    }
}