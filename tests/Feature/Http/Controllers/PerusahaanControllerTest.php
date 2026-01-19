<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\PerusahaanController
 */
final class PerusahaanControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $perusahaans = Perusahaan::factory()->count(3)->create();

        $response = $this->get(route('perusahaans.index'));

        $response->assertOk();
        $response->assertViewIs('perusahaan.index');
        $response->assertViewHas('perusahaans', $perusahaans);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('perusahaans.create'));

        $response->assertOk();
        $response->assertViewIs('perusahaan.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PerusahaanController::class,
            'store',
            \App\Http\Requests\PerusahaanStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $nama = fake()->word();
        $alamat = fake()->text();
        $kontak = fake()->word();
        $bidang = fake()->word();

        $response = $this->post(route('perusahaans.store'), [
            'nama' => $nama,
            'alamat' => $alamat,
            'kontak' => $kontak,
            'bidang' => $bidang,
        ]);

        $perusahaans = Perusahaan::query()
            ->where('nama', $nama)
            ->where('alamat', $alamat)
            ->where('kontak', $kontak)
            ->where('bidang', $bidang)
            ->get();
        $this->assertCount(1, $perusahaans);
        $perusahaan = $perusahaans->first();

        $response->assertRedirect(route('perusahaans.index'));
        $response->assertSessionHas('perusahaan.id', $perusahaan->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $perusahaan = Perusahaan::factory()->create();

        $response = $this->get(route('perusahaans.show', $perusahaan));

        $response->assertOk();
        $response->assertViewIs('perusahaan.show');
        $response->assertViewHas('perusahaan', $perusahaan);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $perusahaan = Perusahaan::factory()->create();

        $response = $this->get(route('perusahaans.edit', $perusahaan));

        $response->assertOk();
        $response->assertViewIs('perusahaan.edit');
        $response->assertViewHas('perusahaan', $perusahaan);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PerusahaanController::class,
            'update',
            \App\Http\Requests\PerusahaanUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $nama = fake()->word();
        $alamat = fake()->text();
        $kontak = fake()->word();
        $bidang = fake()->word();

        $response = $this->put(route('perusahaans.update', $perusahaan), [
            'nama' => $nama,
            'alamat' => $alamat,
            'kontak' => $kontak,
            'bidang' => $bidang,
        ]);

        $perusahaan->refresh();

        $response->assertRedirect(route('perusahaans.index'));
        $response->assertSessionHas('perusahaan.id', $perusahaan->id);

        $this->assertEquals($nama, $perusahaan->nama);
        $this->assertEquals($alamat, $perusahaan->alamat);
        $this->assertEquals($kontak, $perusahaan->kontak);
        $this->assertEquals($bidang, $perusahaan->bidang);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $perusahaan = Perusahaan::factory()->create();

        $response = $this->delete(route('perusahaans.destroy', $perusahaan));

        $response->assertRedirect(route('perusahaans.index'));

        $this->assertModelMissing($perusahaan);
    }
}
