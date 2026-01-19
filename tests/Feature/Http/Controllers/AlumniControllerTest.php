<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Alumni;
use App\Models\Alumnus;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\AlumniController
 */
final class AlumniControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $alumni = Alumni::factory()->count(3)->create();

        $response = $this->get(route('alumni.index'));

        $response->assertOk();
        $response->assertViewIs('alumnus.index');
        $response->assertViewHas('alumni', $alumni);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('alumni.create'));

        $response->assertOk();
        $response->assertViewIs('alumnus.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AlumniController::class,
            'store',
            \App\Http\Requests\AlumniStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $tahun_lulus = fake()->year();
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->post(route('alumni.store'), [
            'siswa_id' => $siswa->id,
            'tahun_lulus' => $tahun_lulus,
            'status' => $status,
        ]);

        $alumni = Alumnus::query()
            ->where('siswa_id', $siswa->id)
            ->where('tahun_lulus', $tahun_lulus)
            ->where('status', $status)
            ->get();
        $this->assertCount(1, $alumni);
        $alumnus = $alumni->first();

        $response->assertRedirect(route('alumni.index'));
        $response->assertSessionHas('alumnus.id', $alumnus->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $alumnus = Alumni::factory()->create();

        $response = $this->get(route('alumni.show', $alumnus));

        $response->assertOk();
        $response->assertViewIs('alumnus.show');
        $response->assertViewHas('alumnus', $alumnus);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $alumnus = Alumni::factory()->create();

        $response = $this->get(route('alumni.edit', $alumnus));

        $response->assertOk();
        $response->assertViewIs('alumnus.edit');
        $response->assertViewHas('alumnus', $alumnus);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AlumniController::class,
            'update',
            \App\Http\Requests\AlumniUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $alumnus = Alumni::factory()->create();
        $siswa = Siswa::factory()->create();
        $tahun_lulus = fake()->year();
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->put(route('alumni.update', $alumnus), [
            'siswa_id' => $siswa->id,
            'tahun_lulus' => $tahun_lulus,
            'status' => $status,
        ]);

        $alumnus->refresh();

        $response->assertRedirect(route('alumni.index'));
        $response->assertSessionHas('alumnus.id', $alumnus->id);

        $this->assertEquals($siswa->id, $alumnus->siswa_id);
        $this->assertEquals($tahun_lulus, $alumnus->tahun_lulus);
        $this->assertEquals($status, $alumnus->status);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $alumnus = Alumni::factory()->create();
        $alumnus = Alumnus::factory()->create();

        $response = $this->delete(route('alumni.destroy', $alumnus));

        $response->assertRedirect(route('alumni.index'));

        $this->assertModelMissing($alumnus);
    }
}
