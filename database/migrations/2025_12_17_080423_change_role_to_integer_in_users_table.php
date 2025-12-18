<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update existing data to numeric roles
        DB::table('users')->where('role', 'admin')->update(['role' => '1']);
        DB::table('users')->where('role', 'manager')->update(['role' => '2']);
        DB::table('users')->where('role', 'team_member')->update(['role' => '3']);
        DB::table('users')->where('role', 'hr')->update(['role' => '3']); // HR becomes team_member
        
        // Change column type to integer
        Schema::table('users', function (Blueprint $table) {
            $table->integer('role')->default(3)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Change back to enum
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'team_member', 'hr'])->default('team_member')->change();
        });
        
        // Convert back to string roles
        DB::table('users')->where('role', 1)->update(['role' => 'admin']);
        DB::table('users')->where('role', 2)->update(['role' => 'manager']);
        DB::table('users')->where('role', 3)->update(['role' => 'team_member']);
    }
};
