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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->date('date_of_birth')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('date_of_birth');
            $table->string('address')->nullable()->after('bio');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('zip_code')->nullable()->after('state');
            $table->string('country')->default('Ghana')->after('zip_code');
            
            // Social Media Links
            $table->json('social_links')->nullable()->after('profile_picture');
            
            // Preferences
            $table->json('notification_preferences')->nullable()->after('social_links');
            $table->string('theme')->default('light')->after('notification_preferences');
            $table->string('language')->default('en')->after('theme');
            
            // Two-Factor Authentication
            $table->boolean('two_factor_enabled')->default(false)->after('language');
            $table->text('two_factor_secret')->nullable()->after('two_factor_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'date_of_birth', 'bio', 'address', 'city', 'state', 'zip_code', 'country',
                'social_links', 'notification_preferences', 'theme', 'language',
                'two_factor_enabled', 'two_factor_secret'
            ]);
        });
    }
};
