<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

function formatValue($val) {
    if (is_null($val)) return 'null';
    if (is_numeric($val) && !is_string($val)) return $val;
    if (is_bool($val)) return $val ? 'true' : 'false';
    return "'" . addslashes($val) . "'";
}

function exportTable($table, $exclude = ['id', 'created_at', 'updated_at']) {
    $rows = DB::table($table)->get();
    $output = "[\n";
    foreach ($rows as $row) {
        $output .= "    [\n";
        foreach ($row as $key => $value) {
            if (in_array($key, $exclude)) continue;
            
            if ($table === 'locations' && $key === 'location') {
                $wkt = DB::selectOne("SELECT ST_AsText(location) as wkt FROM locations WHERE id = ?", [$row->id])->wkt;
                $output .= "        '$key' => DB::raw(\"ST_GeomFromText('$wkt', 4326)\"),\n";
            } else {
                $output .= "        '$key' => " . formatValue($value) . ",\n";
            }
        }
        $output .= "        'created_at' => now(),\n";
        $output .= "        'updated_at' => now(),\n";
        $output .= "    ],\n";
    }
    $output .= "]";
    return $output;
}

echo "// Environments\n";
$envs = DB::table('environments')->get();
echo "[\n";
foreach ($envs as $env) {
    echo "    [\n";
    foreach ($env as $key => $value) {
        if ($key === 'id' || $key === 'created_at' || $key === 'updated_at') continue;
        echo "        '$key' => " . formatValue($value) . ",\n";
    }
    echo "        'created_at' => now(),\n";
    echo "        'updated_at' => now(),\n";
    echo "    ],\n";
}
echo "]\n\n";

echo "// Locations\n";
echo exportTable('locations');
echo "\n\n";

echo "// Enigmas\n";
echo exportTable('enigmas');
echo "\n\n";

echo "// Trophies\n";
echo exportTable('trophies');
echo "\n";
