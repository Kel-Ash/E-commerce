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
        Schema::table('addresses', function (Blueprint $table) {
            // Make order_id nullable so addresses can belong to users without orders
            $table->foreignId('order_id')->nullable()->change();
            
            // Add user_id to link addresses to users
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            
            // Add fields for default shipping and billing
            $table->boolean('is_default')->default(false)->after('zip_code');
            $table->string('address_type')->default('shipping')->after('is_default'); // shipping or billing
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'is_default', 'address_type']);
        });
    }
};
