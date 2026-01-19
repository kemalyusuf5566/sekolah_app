<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\SiswaController
 */
final class SiswaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $siswas = Siswa::factory()->count(3)->create();

        $response = $this->get(route('siswas.index'));

        $response->assertOk();
        $response->assertViewIs('siswa.index');
        $response->assertViewHas('siswas', $siswas);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('siswas.create'));

        $response->assertOk();
        $response->assertViewIs('siswa.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\SiswaController::class,
            'store',
            \App\Http\Requests\SiswaStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $nis = fake()->word();
        $nama = fake()->word();
        $jk = fake()->randomElement(/** enum_attributes **/);
        $kelas = Kelas::factory()->create();
        $alamat = fake()->text();
        $no_hp = fake()->word();

        $response = $this->post(route('siswas.store'), [
            'nis' => $nis,
            'nama' => $nama,
            'jk' => $jk,
            'kelas_id' => $kelas->id,
            'alamat' => $alamat,
            'no_hp' => $no_hp,
        ]);

        $siswas = Siswa::query()
            ->where('nis', $nis)
            ->where('nama', $nama)
            ->where('jk', $jk)
            ->where('kelas_id', $kelas->id)
            ->where('alamat', $alamat)
            ->where('no_hp', $no_hp)
            ->get();
        $this->assertCount(1, $siswas);
        $siswa = $siswas->first();

        $response->assertRedirect(route('siswas.index'));
        $response->assertSessionHas('siswa.id', $siswa->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $siswa = Siswa::factory()->create();

        $response = $this->get(route('siswas.show', $siswa));

        $response->assertOk();
        $response->assertViewIs('siswa.show');
        $response->assertViewHas('siswa', $siswa);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $siswa = Siswa::factory()->create();

        $response = $this->get(route('siswas.edit', $siswa));

        $response->assertOk();
        $response->assertViewIs('siswa.edit');
        $response->assertViewHas('siswa', $siswa);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\SiswaController::class,
            'update',
            \App\Http\Requests\SiswaUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $nis = fake()->word();
        $nama = fake()->word();
        $jk = fake()->randomElement(/** enum_attributes **/);
        $kelas = Kelas::factory()->create();
        $alamat = fake()->text();
        $no_hp = fake()->word();

        $response = $this->put(route('siswas.update', $siswa), [
            'nis' => $nis,
            'nama' => $nama,
            'jk' => $jk,
            'kelas_id' => $kelas->id,
            'alamat' => $alamat,
            'no_hp' => $no_hp,
        ]);

        $siswa->refresh();

        $response->assertRedirect(route('siswas.index'));
        $response->assertSessionHas('siswa.id', $siswa->id);

        $this->assertEquals($nis, $siswa->nis);
        $this->assertEquals($nama, $siswa->nama);
        $this->assertEquals($jk, $siswa->jk);
        $this->assertEquals($kelas->id, $siswa->kelas_id);
        $this->assertEquals($alamat, $siswa->alamat);
        $this->assertEquals($no_hp, $siswa->no_hp);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();

        $response = $this->delete(route('siswas.destroy', $siswa));

        $response->assertRedirect(route('siswas.index'));

        $this->assertModelMissing($siswa);
    }
}
