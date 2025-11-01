<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;

class CleanDuplicateKecamatanCommand extends Command
{
    protected $signature = 'kecamatan:clean-duplicates {--dry-run : Show what would be deleted without actually deleting}';

    protected $description = 'Clean duplicate kecamatan data that might cause dropdown duplication';

    public function handle()
    {
        $this->info('🧹 Cleaning Duplicate Kecamatan Data...');
        $this->newLine();

        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No data will be deleted');
            $this->newLine();
        }

        // 1. Cari duplikasi berdasarkan kode_kecamatan
        $duplicatesByCode = DB::table('kecamatans')
            ->select('kode_kecamatan', DB::raw('COUNT(*) as count'))
            ->groupBy('kode_kecamatan')
            ->having('count', '>', 1)
            ->get();

        $this->info("Found {$duplicatesByCode->count()} duplicate kode_kecamatan groups");

        foreach ($duplicatesByCode as $duplicate) {
            $this->line("- {$duplicate->kode_kecamatan}: {$duplicate->count} entries");
        }

        // 2. Cari duplikasi berdasarkan nama_kecamatan
        $duplicatesByName = DB::table('kecamatans')
            ->select('nama_kecamatan', DB::raw('COUNT(*) as count'))
            ->groupBy('nama_kecamatan')
            ->having('count', '>', 1)
            ->get();

        $this->info("Found {$duplicatesByName->count()} duplicate nama_kecamatan groups");

        foreach ($duplicatesByName as $duplicate) {
            $this->line("- {$duplicate->nama_kecamatan}: {$duplicate->count} entries");
        }

        $this->newLine();

        // 3. Proses pembersihan duplikasi kode
        $deletedByCode = 0;
        foreach ($duplicatesByCode as $duplicate) {
            $deletedByCode += $this->cleanDuplicatesByCode($duplicate->kode_kecamatan, $dryRun);
        }

        // 4. Proses pembersihan duplikasi nama
        $deletedByName = 0;
        foreach ($duplicatesByName as $duplicate) {
            $deletedByName += $this->cleanDuplicatesByName($duplicate->nama_kecamatan, $dryRun);
        }

        // 5. Summary
        $this->newLine();
        $this->info('📊 Cleanup Summary:');
        $this->table(
            ['Type', 'Found', 'Cleaned'],
            [
                ['Code Duplicates', $duplicatesByCode->count(), $deletedByCode],
                ['Name Duplicates', $duplicatesByName->count(), $deletedByName],
                ['Total', $duplicatesByCode->count() + $duplicatesByName->count(), $deletedByCode + $deletedByName]
            ]
        );

        if ($dryRun) {
            $this->comment('💡 Run without --dry-run to actually clean the data');
        } else {
            $this->info('✅ Database cleanup completed!');
        }

        return Command::SUCCESS;
    }

    private function cleanDuplicatesByCode($kode, $dryRun)
    {
        $duplicates = Kecamatan::where('kode_kecamatan', $kode)
            ->orderBy('id')
            ->get();

        if ($duplicates->count() <= 1) {
            return 0;
        }

        // Simpan yang pertama, hapus yang lain
        $keep = $duplicates->first();
        $toDelete = $duplicates->skip(1);

        $this->warn("🔍 Kode '{$kode}': Keeping ID {$keep->id}, deleting " . $toDelete->count() . " duplicates");

        $deletedCount = 0;
        foreach ($toDelete as $duplicate) {
            $this->line("  - Deleting ID {$duplicate->id}: {$duplicate->nama_kecamatan}");

            if (!$dryRun) {
                // Cek apakah ada relasi yang menggunakan kecamatan ini
                $hasRelations = $this->checkRelations($duplicate);

                if ($hasRelations) {
                    $this->warn("    ⚠️  Skipping - has related data");
                    continue;
                }

                $duplicate->delete();
                $deletedCount++;
            } else {
                $deletedCount++; // Count untuk dry run
            }
        }

        return $deletedCount;
    }

    private function cleanDuplicatesByName($nama, $dryRun)
    {
        $duplicates = Kecamatan::where('nama_kecamatan', $nama)
            ->orderBy('id')
            ->get();

        if ($duplicates->count() <= 1) {
            return 0;
        }

        // Jika ada duplikasi nama dengan kode berbeda, biarkan manual review
        $uniqueCodes = $duplicates->pluck('kode_kecamatan')->unique();

        if ($uniqueCodes->count() > 1) {
            $this->warn("⚠️  Name '{$nama}' has different codes: " . $uniqueCodes->implode(', '));
            $this->comment("   Manual review required - skipping auto-cleanup");
            return 0;
        }

        // Jika kode sama tapi nama duplikat, hapus yang duplikat
        $keep = $duplicates->first();
        $toDelete = $duplicates->skip(1);

        $this->warn("🔍 Name '{$nama}': Keeping ID {$keep->id}, deleting " . $toDelete->count() . " duplicates");

        $deletedCount = 0;
        foreach ($toDelete as $duplicate) {
            $this->line("  - Deleting ID {$duplicate->id}: {$duplicate->kode_kecamatan}");

            if (!$dryRun) {
                $hasRelations = $this->checkRelations($duplicate);

                if ($hasRelations) {
                    $this->warn("    ⚠️  Skipping - has related data");
                    continue;
                }

                $duplicate->delete();
                $deletedCount++;
            } else {
                $deletedCount++;
            }
        }

        return $deletedCount;
    }

    private function checkRelations($kecamatan)
    {
        $hasRelations = false;

        // Cek relasi dengan PJU
        if (DB::table('pjus')->where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->exists()) {
            $hasRelations = true;
        }

        // Cek relasi dengan KWh Meter
        if (DB::table('kwh_meters')->where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->exists()) {
            $hasRelations = true;
        }

        // Cek relasi dengan Boundary (jika ada)
        if (DB::table('kecamatan_boundaries')->where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->exists()) {
            $hasRelations = true;
        }

        return $hasRelations;
    }

    // Method untuk menampilkan semua kecamatan dan relasi mereka
    public function showKecamatanAnalysis()
    {
        $this->info('📊 Kecamatan Analysis:');
        $this->newLine();

        $kecamatans = Kecamatan::withCount(['pjus', 'kwhMeters'])
            ->orderBy('kode_kecamatan')
            ->get();

        $tableData = [];
        foreach ($kecamatans as $kecamatan) {
            $tableData[] = [
                $kecamatan->id,
                $kecamatan->kode_kecamatan,
                $kecamatan->nama_kecamatan,
                $kecamatan->pjus_count,
                $kecamatan->kwh_meters_count,
                $kecamatan->pjus_count + $kecamatan->kwh_meters_count
            ];
        }

        $this->table(
            ['ID', 'Kode', 'Nama', 'PJU', 'KWh', 'Total'],
            $tableData
        );
    }
}

