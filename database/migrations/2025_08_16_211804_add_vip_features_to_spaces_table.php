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
        Schema::table('spaces', function (Blueprint $table) {
            $table->boolean('is_vip')->default(false)->after('available');
            $table->decimal('vip_price', 8, 2)->nullable()->after('price');
            $table->json('vip_services')->nullable()->after('vip_price');
            $table->text('vip_description')->nullable()->after('vip_services');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spaces', function (Blueprint $table) {
            $table->dropColumn(['is_vip', 'vip_price', 'vip_services', 'vip_description']);
        });
    }
};
