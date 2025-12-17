<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add offer_price as decimal after price
        DB::statement("ALTER TABLE products ADD COLUMN offer_price DECIMAL(10,2) DEFAULT 0 AFTER price;");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products DROP COLUMN offer_price;");
    }
};
