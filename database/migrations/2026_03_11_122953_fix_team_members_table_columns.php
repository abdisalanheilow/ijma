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
        Schema::table('team_members', function (Blueprint $table) {
            if (Schema::hasColumn('team_members', 'role')) {
                $table->renameColumn('role', 'role_ar');
            }
            if (Schema::hasColumn('team_members', 'photo')) {
                $table->renameColumn('photo', 'image');
            }
            if (Schema::hasColumn('team_members', 'order')) {
                $table->renameColumn('order', 'order_column');
            }
        });

        Schema::table('team_members', function (Blueprint $table) {
            if (!Schema::hasColumn('team_members', 'name_en')) {
                $table->string('name_en')->nullable();
            }
            if (!Schema::hasColumn('team_members', 'role_en')) {
                $table->string('role_en')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->renameColumn('order_column', 'order');
            $table->renameColumn('image', 'photo');
            $table->dropColumn(['role_en', 'name_en']);
            $table->renameColumn('role_ar', 'role');
            $table->renameColumn('name_ar', 'name');
        });
    }
};
