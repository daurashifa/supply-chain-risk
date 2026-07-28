<?php

namespace App\Imports;

use App\Models\Port;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PortsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Port([
            'world_port_index' => $row['world_port_index_number'] ?? null,
            'region_name' => $row['region_name'] ?? null,
            'main_port_name' => $row['main_port_name'] ?? null,
            'alternate_port_name' => $row['alternate_port_name'] ?? null,
            'unlocode' => $row['unlocode'] ?? null,
            'country' => $row['country_code'] ?? null,
            'latitude' => $row['latitude'] ?? null,
            'longitude' => $row['longitude'] ?? null,
        ]);
    }
}