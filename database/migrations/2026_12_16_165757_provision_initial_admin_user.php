<?php

use Database\Seeders\AdminUserSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        app(AdminUserSeeder::class)->run();
    }

    /**
     * The administrator account must not be deleted automatically on rollback.
     */
    public function down(): void
    {
        throw new RuntimeException('The admin user provisioning migration cannot be rolled back automatically.');
    }
};
