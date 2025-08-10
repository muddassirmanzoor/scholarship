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
        // For SQLite, we need to recreate the table to change enum values
        if (DB::getDriverName() === 'sqlite') {
            // Create temporary table with new enum values
            Schema::create('users_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->enum('role', ['admin', 'student', 'reviewer'])->default('student');
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });

            // Copy data from old table to new table
            DB::statement('INSERT INTO users_temp SELECT * FROM users');
            
            // Drop old table and rename new table
            Schema::dropIfExists('users');
            Schema::rename('users_temp', 'users');
        } else {
            // For other databases, we can alter the enum directly
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'student', 'reviewer') DEFAULT 'student'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // Recreate table with old enum values
            Schema::create('users_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->enum('role', ['admin', 'student'])->default('student');
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });

            // Copy data back (excluding reviewer users)
            DB::statement('INSERT INTO users_temp SELECT * FROM users WHERE role != "reviewer"');
            
            // Drop new table and rename old table
            Schema::dropIfExists('users');
            Schema::rename('users_temp', 'users');
        } else {
            // For other databases, revert the enum
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'student') DEFAULT 'student'");
        }
    }
};
