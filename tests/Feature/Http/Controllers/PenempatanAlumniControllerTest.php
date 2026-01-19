<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Alumni;
use App\Models\PenempatanAlumni;
use App\Models\PenempatanAlumnus;
use App\Models\Perusahaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\PenempatanAlumniController
 */
final class PenempatanAlumniControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $penempatanAlumni = PenempatanAlumni::factory()->count(3)->create();

        $response = $this->get(route('penempatan-alumni.index'));

        $response->assertOk();
        $response->assertViewIs('penempatanAlumnus.index');
        $response->assertViewHas('penempatanAlumni', $penempatanAlumni);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('penempatan-alumni.create'));

        $response->assertOk();
        $response->assertViewIs('penempatanAlumnus.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PenempatanAlumniController::class,
            'store',
            \App\Http\Requests\PenempatanAlumniStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $alumni = Alumni::factory()->create();
        $perusahaan = Perusahaan::factory()->create();
        $posisi = fake()->word();
        $tanggal_mulai = Carbon::parse(fake()->date());

        $response = $this->post(route('penempatan-alumni.store'), [
            'alumni_id' => $alumni->id,
            'perusahaan_id' => $perusahaan->id,
            'posisi' => $posisi,
            'tanggal_mulai' => $tanggal_mulai->toDateString(),
        ]);

        $penempatanAlumni = PenempatanAlumnus::query()
            ->where('alumni_id', $alumni->id)
            ->where('perusahaan_id', $perusahaan->id)
            ->where('posisi', $posisi)
            ->where('tanggal_mulai', $tanggal_mulai)
            ->get();
        $this->assertCount(1, $penempatanAlumni);
        $penempatanAlumnus = $penempatanAlumni->first();

        $response->assertRedirect(route('penempatanAlumni.index'));
        $response->assertSessionHas('penempatanAlumnus.id', $penempatanAlumnus->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $penempatanAlumnus = PenempatanAlumni::factory()->create();

        $response = $this->get(route('penempatan-alumni.show', $penempatanAlumnus));

        $response->assertOk();
        $response->assertViewIs('penempatanAlumnus.show');
        $response->assertViewHas('penempatanAlumnus', $penempatanAlumnus);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $penempatanAlumnus = PenempatanAlumni::factory()->create();

        $response = $this->get(route('penempatan-alumni.edit', $penempatanAlumnus));

        $response->assertOk();
        $response->assertViewIs('penempatanAlumnus.edit');
        $response->assertViewHas('penempatanAlumnus', $penempatanAlumnus);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PenempatanAlumniController::class,
            'update',
            \App\Http\Requests\PenempatanAlumniUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $penempatanAlumnus = PenempatanAlumni::factory()->create();
        $alumni = Alumni::factory()->create();
        $perusahaan = Perusahaan::factory()->create();
        $posisi = fake()->word();
        $tanggal_mulai = Carbon::parse(fake()->date());

        $response = $this->put(route('penempatan-alumni.update', $penempatanAlumnus), [
            'alumni_id' => $alumni->id,
            'perusahaan_id' => $perusahaan->id,
            'posisi' => $posisi,
            'tanggal_mulai' => $tanggal_mulai->toDateString(),
        ]);

        $penempatanAlumnus->refresh();

        $response->assertRedirect(route('penempatanAlumni.index'));
        $response->assertSessionHas('penempatanAlumnus.id', $penempatanAlumnus->id);

        $this->assertEquals($alumni->id, $penempatanAlumnus->alumni_id);
        $this->assertEquals($perusahaan->id, $penempatanAlumnus->perusahaan_id);
        $this->assertEquals($posisi, $penempatanAlumnus->posisi);
        $this->assertEquals($tanggal_mulai, $penempatanAlumnus->tanggal_mulai);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $penempatanAlumnus = PenempatanAlumni::factory()->create();
        $penempatanAlumnus = PenempatanAlumnus::factory()->create();

        $response = $this->delete(route('penempatan-alumni.destroy', $penempatanAlumnus));

        $response->assertRedirect(route('penempatanAlumni.index'));

        $this->assertModelMissing($penempatanAlumnus);
    }
}
