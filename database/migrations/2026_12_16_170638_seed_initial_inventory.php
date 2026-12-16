<?php

use App\Models\AlatKebersihan;
use Database\Seeders\AlatKebersihanSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (AlatKebersihan::query()->exists()) {
            return;
        }

        app(AlatKebersihanSeeder::class)->run();
    }

    /**
     * Inventory records must not be deleted automatically on rollback.
     */
    public function down(): void
    {
        throw new RuntimeException('The initial inventory migration cannot be rolled back automatically.');
    }
};
