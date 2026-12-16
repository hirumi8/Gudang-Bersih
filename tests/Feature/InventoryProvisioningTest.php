<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_inventory_is_populated_during_migration(): void
    {
        $this->assertDatabaseCount('alat_kebersihan', 5);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Sapu Ijuk',
        ]);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Vacuum Cleaner',
        ]);
    }
}
