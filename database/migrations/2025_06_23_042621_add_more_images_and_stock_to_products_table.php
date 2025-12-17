<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('img2')->nullable()->after('image');
            $table->string('img3')->nullable()->after('img2');
            $table->string('img4')->nullable()->after('img3');
            $table->integer('stock')->default(0)->after('img4');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['img2', 'img3', 'img4', 'stock']);
        });
    }
};
