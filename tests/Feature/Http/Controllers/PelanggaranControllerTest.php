<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\PelanggaranController
 */
final class PelanggaranControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $pelanggarans = Pelanggaran::factory()->count(3)->create();

        $response = $this->get(route('pelanggarans.index'));

        $response->assertOk();
        $response->assertViewIs('pelanggaran.index');
        $response->assertViewHas('pelanggarans', $pelanggarans);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('pelanggarans.create'));

        $response->assertOk();
        $response->assertViewIs('pelanggaran.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PelanggaranController::class,
            'store',
            \App\Http\Requests\PelanggaranStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $jenis = fake()->word();
        $poin = fake()->numberBetween(-10000, 10000);

        $response = $this->post(route('pelanggarans.store'), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'jenis' => $jenis,
            'poin' => $poin,
        ]);

        $pelanggarans = Pelanggaran::query()
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $tanggal)
            ->where('jenis', $jenis)
            ->where('poin', $poin)
            ->get();
        $this->assertCount(1, $pelanggarans);
        $pelanggaran = $pelanggarans->first();

        $response->assertRedirect(route('pelanggarans.index'));
        $response->assertSessionHas('pelanggaran.id', $pelanggaran->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $pelanggaran = Pelanggaran::factory()->create();

        $response = $this->get(route('pelanggarans.show', $pelanggaran));

        $response->assertOk();
        $response->assertViewIs('pelanggaran.show');
        $response->assertViewHas('pelanggaran', $pelanggaran);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $pelanggaran = Pelanggaran::factory()->create();

        $response = $this->get(route('pelanggarans.edit', $pelanggaran));

        $response->assertOk();
        $response->assertViewIs('pelanggaran.edit');
        $response->assertViewHas('pelanggaran', $pelanggaran);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PelanggaranController::class,
            'update',
            \App\Http\Requests\PelanggaranUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $pelanggaran = Pelanggaran::factory()->create();
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $jenis = fake()->word();
        $poin = fake()->numberBetween(-10000, 10000);

        $response = $this->put(route('pelanggarans.update', $pelanggaran), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'jenis' => $jenis,
            'poin' => $poin,
        ]);

        $pelanggaran->refresh();

        $response->assertRedirect(route('pelanggarans.index'));
        $response->assertSessionHas('pelanggaran.id', $pelanggaran->id);

        $this->assertEquals($siswa->id, $pelanggaran->siswa_id);
        $this->assertEquals($tanggal, $pelanggaran->tanggal);
        $this->assertEquals($jenis, $pelanggaran->jenis);
        $this->assertEquals($poin, $pelanggaran->poin);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $pelanggaran = Pelanggaran::factory()->create();

        $response = $this->delete(route('pelanggarans.destroy', $pelanggaran));

        $response->assertRedirect(route('pelanggarans.index'));

        $this->assertModelMissing($pelanggaran);
    }
}
