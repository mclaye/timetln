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
        // Ajouter phone à la table users
        if (!Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->nullable()->after('email');
            });
        }

        // Ajouter client_phone à la table reservations
        if (!Schema::hasColumn('reservations', 'client_phone')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->string('client_phone')->nullable()->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }

        if (Schema::hasColumn('reservations', 'client_phone')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->dropColumn('client_phone');
            });
        }
    }
};
