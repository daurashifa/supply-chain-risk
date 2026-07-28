<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PortsImport;

class ImportPorts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ports:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import World Port Index CSV';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Excel::import(new PortsImport, storage_path('app/world_port_index.csv'));

        $this->info('✅ Data pelabuhan berhasil diimport!');
    }
}