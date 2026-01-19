<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Bk;
use App\Models\Siswa;
use App\Models\SuratBK;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\SuratBKController
 */
final class SuratBKControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $suratBKs = SuratBK::factory()->count(3)->create();

        $response = $this->get(route('surat-b-ks.index'));

        $response->assertOk();
        $response->assertViewIs('suratBK.index');
        $response->assertViewHas('suratBKs', $suratBKs);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('surat-b-ks.create'));

        $response->assertOk();
        $response->assertViewIs('suratBK.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\SuratBKController::class,
            'store',
            \App\Http\Requests\SuratBKStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $perihal = fake()->word();
        $isi = fake()->text();
        $bk = Bk::factory()->create();

        $response = $this->post(route('surat-b-ks.store'), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'perihal' => $perihal,
            'isi' => $isi,
            'bk_id' => $bk->id,
        ]);

        $suratBKs = SuratBK::query()
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $tanggal)
            ->where('perihal', $perihal)
            ->where('isi', $isi)
            ->where('bk_id', $bk->id)
            ->get();
        $this->assertCount(1, $suratBKs);
        $suratBK = $suratBKs->first();

        $response->assertRedirect(route('suratBKs.index'));
        $response->assertSessionHas('suratBK.id', $suratBK->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $suratBK = SuratBK::factory()->create();

        $response = $this->get(route('surat-b-ks.show', $suratBK));

        $response->assertOk();
        $response->assertViewIs('suratBK.show');
        $response->assertViewHas('suratBK', $suratBK);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $suratBK = SuratBK::factory()->create();

        $response = $this->get(route('surat-b-ks.edit', $suratBK));

        $response->assertOk();
        $response->assertViewIs('suratBK.edit');
        $response->assertViewHas('suratBK', $suratBK);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\SuratBKController::class,
            'update',
            \App\Http\Requests\SuratBKUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $suratBK = SuratBK::factory()->create();
        $siswa = Siswa::factory()->create();
        $tanggal = Carbon::parse(fake()->date());
        $perihal = fake()->word();
        $isi = fake()->text();
        $bk = Bk::factory()->create();

        $response = $this->put(route('surat-b-ks.update', $suratBK), [
            'siswa_id' => $siswa->id,
            'tanggal' => $tanggal->toDateString(),
            'perihal' => $perihal,
            'isi' => $isi,
            'bk_id' => $bk->id,
        ]);

        $suratBK->refresh();

        $response->assertRedirect(route('suratBKs.index'));
        $response->assertSessionHas('suratBK.id', $suratBK->id);

        $this->assertEquals($siswa->id, $suratBK->siswa_id);
        $this->assertEquals($tanggal, $suratBK->tanggal);
        $this->assertEquals($perihal, $suratBK->perihal);
        $this->assertEquals($isi, $suratBK->isi);
        $this->assertEquals($bk->id, $suratBK->bk_id);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $suratBK = SuratBK::factory()->create();

        $response = $this->delete(route('surat-b-ks.destroy', $suratBK));

        $response->assertRedirect(route('suratBKs.index'));

        $this->assertModelMissing($suratBK);
    }
}
