<?php

namespace Database\Seeders;

use App\Models\Soal;
use Illuminate\Database\Seeder;

class NormalizeLongHashSoalSeeder extends Seeder
{
    public function run(): void
    {
        $rows = Soal::query()
            ->whereNotNull('hash_soal')
            ->whereRaw('CHAR_LENGTH(hash_soal) > 40')
            ->get(['id', 'hash_soal']);

        $updated = 0;
        foreach ($rows as $row) {
            $short = sha1(trim((string) $row->hash_soal));
            // Guard against unique constraint collision
            $collision = Soal::query()->where('hash_soal', $short)->where('id', '!=', $row->id)->exists();
            if ($collision) {
                $short = sha1(trim((string) $row->hash_soal) . '|' . $row->id);
            }
            $row->update(['hash_soal' => $short]);
            $updated++;
        }

        if ($this->command) {
            $this->command->info("NormalizeLongHashSoalSeeder selesai: {$updated} hash_soal > 40 karakter berhasil dinormalisasi ke SHA-1 (40 char).");
        }
    }
}
