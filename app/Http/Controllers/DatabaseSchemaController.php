<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSchemaController extends Controller
{
    public function index()
    {
        abort_unless(
            Str::ascii(auth()->user()->rol->nombre_rol ?? '') === 'Administrador',
            403
        );

        $columns = DB::select(<<<'SQL'
            SELECT
                c.table_name,
                c.column_name,
                c.data_type,
                c.udt_name,
                c.character_maximum_length,
                c.numeric_precision,
                c.numeric_scale,
                c.is_nullable,
                c.column_default,
                c.ordinal_position
            FROM information_schema.columns c
            JOIN information_schema.tables t
              ON t.table_schema = c.table_schema
             AND t.table_name = c.table_name
            WHERE c.table_schema = 'public'
              AND t.table_type = 'BASE TABLE'
            ORDER BY c.table_name, c.ordinal_position
        SQL);

        $primaryKeys = collect(DB::select(<<<'SQL'
            SELECT
                tc.table_name,
                kcu.column_name
            FROM information_schema.table_constraints tc
            JOIN information_schema.key_column_usage kcu
              ON tc.constraint_name = kcu.constraint_name
             AND tc.table_schema = kcu.table_schema
            WHERE tc.table_schema = 'public'
              AND tc.constraint_type = 'PRIMARY KEY'
        SQL))->mapWithKeys(fn ($row) => [$row->table_name.'.'.$row->column_name => true]);

        $foreignKeys = collect(DB::select(<<<'SQL'
            SELECT
                tc.table_name,
                kcu.column_name,
                ccu.table_name AS referenced_table,
                ccu.column_name AS referenced_column
            FROM information_schema.table_constraints tc
            JOIN information_schema.key_column_usage kcu
              ON tc.constraint_name = kcu.constraint_name
             AND tc.table_schema = kcu.table_schema
            JOIN information_schema.constraint_column_usage ccu
              ON ccu.constraint_name = tc.constraint_name
             AND ccu.table_schema = tc.table_schema
            WHERE tc.table_schema = 'public'
              AND tc.constraint_type = 'FOREIGN KEY'
        SQL))->mapWithKeys(fn ($row) => [
            $row->table_name.'.'.$row->column_name => [
                'table' => $row->referenced_table,
                'column' => $row->referenced_column,
            ],
        ]);

        $tables = collect($columns)
            ->groupBy('table_name')
            ->map(function ($tableColumns, $tableName) use ($primaryKeys, $foreignKeys) {
                return [
                    'name' => $tableName,
                    'columns' => $tableColumns->map(function ($column) use ($tableName, $primaryKeys, $foreignKeys) {
                        $key = $tableName.'.'.$column->column_name;

                        return [
                            'name' => $column->column_name,
                            'type' => $this->formatType($column),
                            'nullable' => $column->is_nullable === 'YES',
                            'primary' => $primaryKeys->has($key),
                            'foreign' => $foreignKeys->get($key),
                        ];
                    })->values(),
                ];
            })
            ->values();

        return view('database.schema', [
            'tables' => $tables,
            'databaseName' => DB::connection()->getDatabaseName(),
            'relationCount' => $foreignKeys->count(),
        ]);
    }

    private function formatType(object $column): string
    {
        if ($column->data_type === 'character varying') {
            return 'varchar'.($column->character_maximum_length ? '('.$column->character_maximum_length.')' : '');
        }

        if ($column->data_type === 'numeric') {
            return 'numeric('.$column->numeric_precision.','.$column->numeric_scale.')';
        }

        return match ($column->data_type) {
            'bigint' => 'bigint',
            'integer' => 'integer',
            'boolean' => 'boolean',
            'date' => 'date',
            'time without time zone' => 'time',
            'timestamp without time zone' => 'timestamp',
            default => $column->udt_name ?: $column->data_type,
        };
    }
}
