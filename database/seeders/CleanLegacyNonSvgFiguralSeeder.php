<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\FiguralController;
use Illuminate\Database\Seeder;

class CleanLegacyNonSvgFiguralSeeder extends Seeder
{
    public function run(): void
    {
        $deleted = FiguralController::deleteLegacyNonSvgFiguralQuestions();

        if ($this->command) {
            $this->command->info("CleanLegacyNonSvgFiguralSeeder selesai: {$deleted} soal figural lama tanpa gambar SVG berhasil dihapus.");
        }
    }
}
