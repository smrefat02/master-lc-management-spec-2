<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to modify column for MySQL/MariaDB
        // For SQLite, this might fail or be ignored, but the overflow error strongly suggests MySQL/MariaDB
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE b2b_lcs MODIFY COLUMN b2b_percent DECIMAL(10, 2)");
        } else {
            // Fallback for SQLite (requires recreating table usually, but we skip complex logic here)
            // If it's SQLite, decimal limits are usually not enforced so strict, meaning the error implies MySQL.
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE b2b_lcs MODIFY COLUMN b2b_percent DECIMAL(5, 2)");
        }
    }
};
