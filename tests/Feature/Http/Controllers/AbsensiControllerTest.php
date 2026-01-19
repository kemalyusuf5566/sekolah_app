<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\AbsensiController
 */
final class AbsensiControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $absensis = Absensi::factory()->count(3)->create();

        $response = $this->get(route('absensis.index'));

        $response->assertOk();
        $response->assertViewIs('absensi.index');
        $response->assertViewHas('absensis', $absensis);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('absensis.create'));

        $response->assertOk();
        $response->assertViewIs('absensi.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AbsensiController::class,
            'store',
            \App\Http\Requests\AbsensiStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->post(route('absensis.store'), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'status' => $status,
        ]);

        $absensis = Absensi::query()
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $tanggal)
            ->where('status', $status)
            ->get();
        $this->assertCount(1, $absensis);
        $absensi = $absensis->first();

        $response->assertRedirect(route('absensis.index'));
        $response->assertSessionHas('absensi.id', $absensi->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $absensi = Absensi::factory()->create();

        $response = $this->get(route('absensis.show', $absensi));

        $response->assertOk();
        $response->assertViewIs('absensi.show');
        $response->assertViewHas('absensi', $absensi);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $absensi = Absensi::factory()->create();

        $response = $this->get(route('absensis.edit', $absensi));

        $response->assertOk();
        $response->assertViewIs('absensi.edit');
        $response->assertViewHas('absensi', $absensi);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AbsensiController::class,
            'update',
            \App\Http\Requests\AbsensiUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $absensi = Absensi::factory()->create();
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->put(route('absensis.update', $absensi), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'status' => $status,
        ]);

        $absensi->refresh();

        $response->assertRedirect(route('absensis.index'));
        $response->assertSessionHas('absensi.id', $absensi->id);

        $this->assertEquals($siswa->id, $absensi->siswa_id);
        $this->assertEquals($tanggal, $absensi->tanggal);
        $this->assertEquals($status, $absensi->status);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $absensi = Absensi::factory()->create();

        $response = $this->delete(route('absensis.destroy', $absensi));

        $response->assertRedirect(route('absensis.index'));

        $this->assertModelMissing($absensi);
    }
}
