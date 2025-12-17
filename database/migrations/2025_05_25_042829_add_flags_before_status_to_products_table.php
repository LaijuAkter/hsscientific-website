<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE products ADD COLUMN feature TINYINT(1) DEFAULT 0 AFTER price;");
        DB::statement("ALTER TABLE products ADD COLUMN best_seller TINYINT(1) DEFAULT 0 AFTER feature;");
        DB::statement("ALTER TABLE products ADD COLUMN trending TINYINT(1) DEFAULT 0 AFTER best_seller;");
        DB::statement("ALTER TABLE products MODIFY COLUMN status VARCHAR(50) AFTER trending;");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products DROP COLUMN feature;");
        DB::statement("ALTER TABLE products DROP COLUMN best_seller;");
        DB::statement("ALTER TABLE products DROP COLUMN trending;");
    }
};
