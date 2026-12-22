<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_all_modules(): void
    {
        $this->actingAs($this->userWithRole('Admin', 'admin_role'));

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('master.obat.index'))->assertOk();
        $this->get(route('master.layanan.index'))->assertOk();
        $this->get(route('master.pasien.index'))->assertOk();
        $this->get(route('master.dokter.index'))->assertOk();
        $this->get(route('master.akun.index'))->assertOk();
        $this->get(route('pendaftaran.index'))->assertOk();
        $this->get(route('kunjungan.index'))->assertOk();
        $this->get(route('pemeriksaan.index'))->assertOk();
        $this->get(route('transaksi.index'))->assertOk();
        $this->get(route('laporan.index'))->assertOk();
    }

    public function test_petugas_can_only_access_pendaftaran_kunjungan_transaksi(): void
    {
        $this->actingAs($this->userWithRole('Petugas', 'petugas_role'));

        $this->get(route('pendaftaran.index'))->assertOk();
        $this->get(route('kunjungan.index'))->assertOk();
        $this->get(route('transaksi.index'))->assertOk();

        $this->get(route('master.obat.index'))->assertForbidden();
        $this->get(route('pemeriksaan.index'))->assertForbidden();
        $this->get(route('laporan.index'))->assertForbidden();
    }

    public function test_dokter_can_only_access_pemeriksaan(): void
    {
        $dokterUser = $this->userWithRole('Dokter', 'dokter_role');
        $doctor = Doctor::factory()->create(['user_id' => $dokterUser->user_id]);
        $visit = Visit::factory()->create([
            'doctor_id' => $doctor->doctor_id,
            'visit_status' => Visit::MENUNGGU_PEMERIKSAAN,
        ]);
        $this->actingAs($dokterUser);

        $this->get(route('pemeriksaan.index'))->assertOk()->assertSee($visit->visit_number);

        $this->get(route('master.obat.index'))->assertForbidden();
        $this->get(route('pendaftaran.index'))->assertForbidden();
        $this->get(route('transaksi.index'))->assertForbidden();
        $this->get(route('laporan.index'))->assertForbidden();
    }

    public function test_pimpinan_can_only_access_laporan(): void
    {
        $this->actingAs($this->userWithRole('Pimpinan', 'pimpinan_role'));

        $this->get(route('laporan.index'))->assertOk();

        $this->get(route('master.obat.index'))->assertForbidden();
        $this->get(route('pendaftaran.index'))->assertForbidden();
        $this->get(route('pemeriksaan.index'))->assertForbidden();
        $this->get(route('transaksi.index'))->assertForbidden();
    }

    public function test_non_admin_cannot_mutate_master_data(): void
    {
        $this->actingAs($this->userWithRole('Petugas', 'petugas_role'));

        $this->post(route('master.obat.store'), [
            'medicine_name' => 'Obat Baru',
            'unit' => 'Strip',
            'price' => 10000,
            'stock' => 20,
        ])->assertForbidden();

        $this->assertDatabaseMissing('medicines', ['medicine_name' => 'Obat Baru']);
    }

    public function test_non_petugas_cannot_create_visit(): void
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $service = Service::factory()->create();
        $this->actingAs($this->userWithRole('Pimpinan', 'pimpinan_role'));

        $this->post(route('pendaftaran.kunjungan.store', $patient), [
            'doctor_id' => $doctor->doctor_id,
            'service_id' => $service->service_id,
            'visit_date' => now()->toDateString(),
        ])->assertForbidden();

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_dashboard_shows_role_specific_shortcuts(): void
    {
        $this->actingAs($this->userWithRole('Pimpinan', 'pimpinan_role'));
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('laporan.index'))
            ->assertDontSee(route('master.obat.index'));
    }

    public function test_visit_detail_is_viewable_by_petugas(): void
    {
        $visit = Visit::factory()->create();
        $this->actingAs($this->userWithRole('Petugas', 'petugas_role'));

        $this->get(route('kunjungan.show', $visit))
            ->assertOk()
            ->assertSee($visit->visit_number);
    }
}
