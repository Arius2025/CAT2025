<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'sscasn_formasi_code')) {
                $table->string('sscasn_formasi_code', 80)->nullable();
            }
            if (!Schema::hasColumn('users', 'sscasn_formasi_snapshot')) {
                $table->json('sscasn_formasi_snapshot')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'sscasn_formasi_snapshot')) {
                $table->dropColumn('sscasn_formasi_snapshot');
            }
            if (Schema::hasColumn('users', 'sscasn_formasi_code')) {
                $table->dropColumn('sscasn_formasi_code');
            }
        });
    }
};
