<?php

namespace Tests\Feature;

use App\Models\AlatKebersihan;
use App\Models\User;
use Database\Seeders\AlatKebersihanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlatKebersihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_inventory_is_available_without_login(): void
    {
        AlatKebersihan::create([
            'nama_alat' => 'Sapu ijuk',
            'gambar' => 'alat-kebersihan/sapu.jpg',
            'jenis' => 'Sapu',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang lantai 1',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sapu ijuk')
            ->assertSee('Gudang lantai 1');
    }

    public function test_sample_inventory_seeder_updates_existing_items_without_duplicates(): void
    {
        AlatKebersihan::query()->delete();

        AlatKebersihan::create([
            'nama_alat' => 'Pel Microfiber',
            'gambar' => 'images/tools/pel.svg',
            'jenis' => 'Alat Pel',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang Lantai 1',
        ]);
        AlatKebersihan::create([
            'nama_alat' => 'Kemoceng Microfiber',
            'gambar' => 'images/tools/kemoceng.svg',
            'jenis' => 'Kemoceng',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang Lantai 2',
        ]);
        AlatKebersihan::create([
            'nama_alat' => 'Ember Serbaguna 10 Liter',
            'gambar' => 'images/tools/ember.svg',
            'jenis' => 'Ember',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang Lantai 1',
        ]);

        $this->seed(AlatKebersihanSeeder::class);
        $this->seed(AlatKebersihanSeeder::class);

        $this->assertDatabaseCount('alat_kebersihan', 5);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Pel',
            'gambar' => 'images/tools/pel.png',
        ]);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Kemoceng',
            'gambar' => 'images/tools/kemoceng.png',
        ]);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Sapu Ijuk',
            'gambar' => 'images/tools/sapu.png',
        ]);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Vacuum Cleaner',
            'gambar' => 'images/tools/vacuum.png',
        ]);
        $this->assertDatabaseHas('alat_kebersihan', [
            'nama_alat' => 'Lap Microfiber',
            'gambar' => 'images/tools/lap.png',
        ]);
        $this->assertDatabaseMissing('alat_kebersihan', ['nama_alat' => 'Pel Microfiber']);
        $this->assertDatabaseMissing('alat_kebersihan', ['nama_alat' => 'Kemoceng Microfiber']);
        $this->assertDatabaseMissing('alat_kebersihan', ['nama_alat' => 'Ember Serbaguna 10 Liter']);
        $this->assertDatabaseMissing('alat_kebersihan', ['nama_alat' => 'Sikat Toilet']);
        $this->assertDatabaseMissing('alat_kebersihan', ['nama_alat' => 'Cairan Pembersih Serbaguna']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sapu Ijuk')
            ->assertSee('/images/tools/sapu.png')
            ->assertSee('Pel')
            ->assertSee('Kemoceng')
            ->assertDontSee('Ember Serbaguna 10 Liter')
            ->assertDontSee('Sikat Toilet')
            ->assertDontSee('Cairan Pembersih Serbaguna')
            ->assertSee('Ivan Hilmi Hersony')
            ->assertSee('251011701273')
            ->assertSee('03SIFE001')
            ->assertDontSee('Dibuat oleh');
    }

    public function test_admin_pages_require_login(): void
    {
        $this->get(route('admin.alat.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_manage_inventory(): void
    {
        Storage::fake('public');
        $user = User::create([
            'username' => 'operator',
            'password' => Hash::make('secret-pass'),
        ]);

        $this->post(route('login.store'), [
            'username' => 'operator',
            'password' => 'secret-pass',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($user);
        $this->post(route('admin.alat.store'), [
            'nama_alat' => 'Sapu ijuk',
            'gambar' => UploadedFile::fake()->image('sapu.jpg'),
            'jenis' => 'Sapu',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang lantai 1',
        ])->assertRedirect(route('admin.alat.index'));

        $alat = AlatKebersihan::query()
            ->where('nama_alat', 'Sapu ijuk')
            ->firstOrFail();
        $gambarLama = $alat->gambar;
        Storage::disk('public')->assertExists($gambarLama);

        $this->put(route('admin.alat.update', $alat), [
            'nama_alat' => 'Sapu ijuk besar',
            'gambar' => UploadedFile::fake()->image('sapu-baru.jpg'),
            'jenis' => 'Sapu',
            'kondisi' => 'Perlu Perbaikan',
            'lokasi_penyimpanan' => 'Gudang lantai 2',
        ])->assertRedirect(route('admin.alat.index'));

        $alat->refresh();
        $this->assertSame('Sapu ijuk besar', $alat->nama_alat);
        $this->assertSame('Perlu Perbaikan', $alat->kondisi);
        Storage::disk('public')->assertMissing($gambarLama);
        Storage::disk('public')->assertExists($alat->gambar);

        $this->delete(route('admin.alat.destroy', $alat))
            ->assertRedirect(route('admin.alat.index'));

        $this->assertDatabaseMissing('alat_kebersihan', ['id_alat' => $alat->id_alat]);
        Storage::disk('public')->assertMissing($alat->gambar);
    }

    public function test_inventory_form_validates_required_fields_and_image(): void
    {
        $user = User::create([
            'username' => 'operator',
            'password' => Hash::make('secret-pass'),
        ]);

        $this->actingAs($user)
            ->from(route('admin.alat.create'))
            ->post(route('admin.alat.store'), [])
            ->assertRedirect(route('admin.alat.create'))
            ->assertSessionHasErrors(['nama_alat', 'gambar', 'jenis', 'kondisi', 'lokasi_penyimpanan']);
    }

    public function test_admin_can_download_inventory_pdf(): void
    {
        $user = User::create([
            'username' => 'operator',
            'password' => Hash::make('secret-pass'),
        ]);

        AlatKebersihan::create([
            'nama_alat' => 'Pel lantai',
            'gambar' => 'alat-kebersihan/pel.jpg',
            'jenis' => 'Pel',
            'kondisi' => 'Baik',
            'lokasi_penyimpanan' => 'Gudang',
        ]);

        $response = $this->actingAs($user)->get(route('admin.alat.pdf'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
