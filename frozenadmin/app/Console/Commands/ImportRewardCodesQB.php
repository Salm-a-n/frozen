<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Carbon\Carbon;
class ImportRewardCodesQB extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'reward:import {file}';
    //  protected $signature = 'import:secret-codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import reward codes efficiently using Query Builder (optimized for large files)';



    /**
     * Execute the console command.
     */
    public function handle()
    {
         $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        $this->info("Reading file...");

        $handle = fopen($filePath, "r");
        if (!$handle) {
            $this->error("Unable to open file.");
            return 1;
        }

        $batchSize = 5000; 
        $batch = [];
        $totalInserted = 0;

        DB::disableQueryLog(); // 🚀 Prevent memory leaks

        while (($line = fgets($handle)) !== false) {
            $code = trim($line);
            if ($code === '') continue;

            $batch[] = [
                'code' => $code,
                'is_claimed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert every 5000 codes
            if (count($batch) >= $batchSize) {
                DB::table('reward_codes')->insert($batch);
                $totalInserted += count($batch);
                $batch = [];
                $this->info("Inserted {$totalInserted} codes...");
            }
        }

        // Insert any remaining codes
        if (!empty($batch)) {
            DB::table('reward_codes')->insert($batch);
            $totalInserted += count($batch);
        }

        fclose($handle);

        $this->info("✅ Successfully imported {$totalInserted} reward codes.");
        return 0;
    }
    }

