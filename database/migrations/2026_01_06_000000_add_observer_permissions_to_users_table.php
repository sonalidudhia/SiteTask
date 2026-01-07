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
            $table->boolean('observer_can_view_projects')->default(true)->after('role');
            $table->boolean('observer_can_edit_tasks')->default(false)->after('observer_can_view_projects');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('observer_can_view_projects');
            $table->dropColumn('observer_can_edit_tasks');
        });
    }
};
