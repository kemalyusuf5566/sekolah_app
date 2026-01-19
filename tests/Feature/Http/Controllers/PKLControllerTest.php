<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\PKL;
use App\Models\Pembimbing;
use App\Models\Perusahaan;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\PKLController
 */
final class PKLControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $pKLs = PKL::factory()->count(3)->create();

        $response = $this->get(route('p-k-ls.index'));

        $response->assertOk();
        $response->assertViewIs('pKL.index');
        $response->assertViewHas('pKLS');
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('p-k-ls.create'));

        $response->assertOk();
        $response->assertViewIs('pKL.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PKLController::class,
            'store',
            \App\Http\Requests\PKLStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $perusahaan = Perusahaan::factory()->create();
        $tgl_mulai = Carbon::parse(fake()->date());
        $tgl_selesai = Carbon::parse(fake()->date());
        $pembimbing = Pembimbing::factory()->create();

        $response = $this->post(route('p-k-ls.store'), [
            'siswa_id' => $siswa->id,
            'perusahaan_id' => $perusahaan->id,
            'tgl_mulai' => $tgl_mulai->toDateString(),
            'tgl_selesai' => $tgl_selesai->toDateString(),
            'pembimbing_id' => $pembimbing->id,
        ]);

        $pKLs = PKL::query()
            ->where('siswa_id', $siswa->id)
            ->where('perusahaan_id', $perusahaan->id)
            ->where('tgl_mulai', $tgl_mulai)
            ->where('tgl_selesai', $tgl_selesai)
            ->where('pembimbing_id', $pembimbing->id)
            ->get();
        $this->assertCount(1, $pKLs);
        $pKL = $pKLs->first();

        $response->assertRedirect(route('pKLS.index'));
        $response->assertSessionHas('pKL.id', $pKL->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $pKL = PKL::factory()->create();

        $response = $this->get(route('p-k-ls.show', $pKL));

        $response->assertOk();
        $response->assertViewIs('pKL.show');
        $response->assertViewHas('pKL', $pKL);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $pKL = PKL::factory()->create();

        $response = $this->get(route('p-k-ls.edit', $pKL));

        $response->assertOk();
        $response->assertViewIs('pKL.edit');
        $response->assertViewHas('pKL', $pKL);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PKLController::class,
            'update',
            \App\Http\Requests\PKLUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $pKL = PKL::factory()->create();
        $siswa = Siswa::factory()->create();
        $perusahaan = Perusahaan::factory()->create();
        $tgl_mulai = Carbon::parse(fake()->date());
        $tgl_selesai = Carbon::parse(fake()->date());
        $pembimbing = Pembimbing::factory()->create();

        $response = $this->put(route('p-k-ls.update', $pKL), [
            'siswa_id' => $siswa->id,
            'perusahaan_id' => $perusahaan->id,
            'tgl_mulai' => $tgl_mulai->toDateString(),
            'tgl_selesai' => $tgl_selesai->toDateString(),
            'pembimbing_id' => $pembimbing->id,
        ]);

        $pKL->refresh();

        $response->assertRedirect(route('pKLS.index'));
        $response->assertSessionHas('pKL.id', $pKL->id);

        $this->assertEquals($siswa->id, $pKL->siswa_id);
        $this->assertEquals($perusahaan->id, $pKL->perusahaan_id);
        $this->assertEquals($tgl_mulai, $pKL->tgl_mulai);
        $this->assertEquals($tgl_selesai, $pKL->tgl_selesai);
        $this->assertEquals($pembimbing->id, $pKL->pembimbing_id);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $pKL = PKL::factory()->create();

        $response = $this->delete(route('p-k-ls.destroy', $pKL));

        $response->assertRedirect(route('pKLS.index'));

        $this->assertModelMissing($pKL);
    }
}
