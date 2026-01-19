<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Kela;
use App\Models\Kelas;
use App\Models\Walikelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\KelasController
 */
final class KelasControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $kelas = Kelas::factory()->count(3)->create();

        $response = $this->get(route('kelas.index'));

        $response->assertOk();
        $response->assertViewIs('kela.index');
        $response->assertViewHas('kelas', $kelas);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('kelas.create'));

        $response->assertOk();
        $response->assertViewIs('kela.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\KelasController::class,
            'store',
            \App\Http\Requests\KelasStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $nama = fake()->word();
        $jurusan = fake()->word();
        $tingkat = fake()->word();
        $walikelas = Walikelas::factory()->create();

        $response = $this->post(route('kelas.store'), [
            'nama' => $nama,
            'jurusan' => $jurusan,
            'tingkat' => $tingkat,
            'walikelas_id' => $walikelas->id,
        ]);

        $kelas = Kela::query()
            ->where('nama', $nama)
            ->where('jurusan', $jurusan)
            ->where('tingkat', $tingkat)
            ->where('walikelas_id', $walikelas->id)
            ->get();
        $this->assertCount(1, $kelas);
        $kela = $kelas->first();

        $response->assertRedirect(route('kelas.index'));
        $response->assertSessionHas('kela.id', $kela->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $kela = Kelas::factory()->create();

        $response = $this->get(route('kelas.show', $kela));

        $response->assertOk();
        $response->assertViewIs('kela.show');
        $response->assertViewHas('kela', $kela);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $kela = Kelas::factory()->create();

        $response = $this->get(route('kelas.edit', $kela));

        $response->assertOk();
        $response->assertViewIs('kela.edit');
        $response->assertViewHas('kela', $kela);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\KelasController::class,
            'update',
            \App\Http\Requests\KelasUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $kela = Kelas::factory()->create();
        $nama = fake()->word();
        $jurusan = fake()->word();
        $tingkat = fake()->word();
        $walikelas = Walikelas::factory()->create();

        $response = $this->put(route('kelas.update', $kela), [
            'nama' => $nama,
            'jurusan' => $jurusan,
            'tingkat' => $tingkat,
            'walikelas_id' => $walikelas->id,
        ]);

        $kela->refresh();

        $response->assertRedirect(route('kelas.index'));
        $response->assertSessionHas('kela.id', $kela->id);

        $this->assertEquals($nama, $kela->nama);
        $this->assertEquals($jurusan, $kela->jurusan);
        $this->assertEquals($tingkat, $kela->tingkat);
        $this->assertEquals($walikelas->id, $kela->walikelas_id);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $kela = Kelas::factory()->create();
        $kela = Kela::factory()->create();

        $response = $this->delete(route('kelas.destroy', $kela));

        $response->assertRedirect(route('kelas.index'));

        $this->assertModelMissing($kela);
    }
}
