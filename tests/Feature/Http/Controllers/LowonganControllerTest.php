<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\LowonganController
 */
final class LowonganControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $lowongans = Lowongan::factory()->count(3)->create();

        $response = $this->get(route('lowongans.index'));

        $response->assertOk();
        $response->assertViewIs('lowongan.index');
        $response->assertViewHas('lowongans', $lowongans);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('lowongans.create'));

        $response->assertOk();
        $response->assertViewIs('lowongan.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\LowonganController::class,
            'store',
            \App\Http\Requests\LowonganStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $perusahaan = Perusahaan::factory()->create();
        $posisi = fake()->word();
        $deskripsi = fake()->text();
        $kuota = fake()->numberBetween(-10000, 10000);
        $tgl_tutup = Carbon::parse(fake()->date());

        $response = $this->post(route('lowongans.store'), [
            'perusahaan_id' => $perusahaan->id,
            'posisi' => $posisi,
            'deskripsi' => $deskripsi,
            'kuota' => $kuota,
            'tgl_tutup' => $tgl_tutup->toDateString(),
        ]);

        $lowongans = Lowongan::query()
            ->where('perusahaan_id', $perusahaan->id)
            ->where('posisi', $posisi)
            ->where('deskripsi', $deskripsi)
            ->where('kuota', $kuota)
            ->where('tgl_tutup', $tgl_tutup)
            ->get();
        $this->assertCount(1, $lowongans);
        $lowongan = $lowongans->first();

        $response->assertRedirect(route('lowongans.index'));
        $response->assertSessionHas('lowongan.id', $lowongan->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $lowongan = Lowongan::factory()->create();

        $response = $this->get(route('lowongans.show', $lowongan));

        $response->assertOk();
        $response->assertViewIs('lowongan.show');
        $response->assertViewHas('lowongan', $lowongan);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $lowongan = Lowongan::factory()->create();

        $response = $this->get(route('lowongans.edit', $lowongan));

        $response->assertOk();
        $response->assertViewIs('lowongan.edit');
        $response->assertViewHas('lowongan', $lowongan);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\LowonganController::class,
            'update',
            \App\Http\Requests\LowonganUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $lowongan = Lowongan::factory()->create();
        $perusahaan = Perusahaan::factory()->create();
        $posisi = fake()->word();
        $deskripsi = fake()->text();
        $kuota = fake()->numberBetween(-10000, 10000);
        $tgl_tutup = Carbon::parse(fake()->date());

        $response = $this->put(route('lowongans.update', $lowongan), [
            'perusahaan_id' => $perusahaan->id,
            'posisi' => $posisi,
            'deskripsi' => $deskripsi,
            'kuota' => $kuota,
            'tgl_tutup' => $tgl_tutup->toDateString(),
        ]);

        $lowongan->refresh();

        $response->assertRedirect(route('lowongans.index'));
        $response->assertSessionHas('lowongan.id', $lowongan->id);

        $this->assertEquals($perusahaan->id, $lowongan->perusahaan_id);
        $this->assertEquals($posisi, $lowongan->posisi);
        $this->assertEquals($deskripsi, $lowongan->deskripsi);
        $this->assertEquals($kuota, $lowongan->kuota);
        $this->assertEquals($tgl_tutup, $lowongan->tgl_tutup);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $lowongan = Lowongan::factory()->create();

        $response = $this->delete(route('lowongans.destroy', $lowongan));

        $response->assertRedirect(route('lowongans.index'));

        $this->assertModelMissing($lowongan);
    }
}
