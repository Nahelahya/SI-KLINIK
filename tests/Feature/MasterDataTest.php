<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionDetail;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->userWithRole('Admin', 'admin_master'));
    }

    public function test_admin_can_create_update_and_delete_medicine(): void
    {
        $this->post(route('master.obat.store'), [
            'medicine_name' => 'Amoxicillin',
            'unit' => 'Kotak',
            'price' => 25000,
            'stock' => 30,
        ])->assertRedirect(route('master.obat.index'));

        $medicine = Medicine::where('medicine_name', 'Amoxicillin')->firstOrFail();
        $this->assertDatabaseHas('medicines', ['medicine_id' => $medicine->medicine_id, 'stock' => 30]);

        $this->put(route('master.obat.update', $medicine), [
            'medicine_name' => 'Amoxicillin 500mg',
            'unit' => 'Kotak',
            'price' => 27000,
            'stock' => 25,
        ])->assertRedirect(route('master.obat.index'));

        $this->assertDatabaseHas('medicines', ['medicine_name' => 'Amoxicillin 500mg', 'price' => 27000]);

        $this->delete(route('master.obat.destroy', $medicine))
            ->assertRedirect(route('master.obat.index'));

        $this->assertDatabaseMissing('medicines', ['medicine_id' => $medicine->medicine_id]);
    }

    public function test_medicine_validation_rejects_duplicate_name(): void
    {
        Medicine::factory()->create(['medicine_name' => 'Paracetamol']);

        $this->from(route('master.obat.create'))
            ->post(route('master.obat.store'), [
                'medicine_name' => 'Paracetamol',
                'unit' => 'Strip',
                'price' => 10000,
                'stock' => 10,
            ])->assertSessionHasErrors('medicine_name');
    }

    public function test_medicine_used_in_prescription_cannot_be_deleted(): void
    {
        $medicine = Medicine::factory()->create();
        $visit = Visit::factory()->create();
        $prescription = Prescription::create([
            'visit_id' => $visit->visit_id,
            'doctor_id' => $visit->doctor_id,
            'prescription_date' => now()->toDateString(),
        ]);
        PrescriptionDetail::create([
            'prescription_id' => $prescription->prescription_id,
            'medicine_id' => $medicine->medicine_id,
            'quantity' => 2,
            'dosage' => '2x1',
        ]);

        $this->from(route('master.obat.index'))
            ->delete(route('master.obat.destroy', $medicine))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('medicines', ['medicine_id' => $medicine->medicine_id]);
    }

    public function test_admin_can_crud_services_and_patients(): void
    {
        $this->post(route('master.layanan.store'), [
            'service_name' => 'Vaksinasi',
            'description' => 'Layanan vaksin',
            'price' => 120000,
        ])->assertRedirect(route('master.layanan.index'));

        $service = Service::where('service_name', 'Vaksinasi')->firstOrFail();
        $this->get(route('master.layanan.edit', $service))->assertOk();
        $this->delete(route('master.layanan.destroy', $service))->assertRedirect(route('master.layanan.index'));
        $this->assertDatabaseMissing('services', ['service_id' => $service->service_id]);

        $this->post(route('master.pasien.store'), [
            'nik' => '3271023456789012',
            'name' => 'Pasien Uji',
            'gender' => 'L',
            'birth_date' => '1990-05-12',
            'phone' => '0812345678',
        ])->assertRedirect(route('master.pasien.index'));

        $patient = Patient::where('nik', '3271023456789012')->firstOrFail();
        $this->get(route('master.pasien.index'))->assertOk()->assertSee('Pasien Uji');
        $this->put(route('master.pasien.update', $patient), [
            'nik' => '3271023456789012',
            'name' => 'Pasien Uji Update',
            'gender' => 'P',
        ])->assertRedirect(route('master.pasien.index'));

        $this->assertDatabaseHas('patients', ['name' => 'Pasien Uji Update', 'gender' => 'P']);
    }

    public function test_patient_with_visits_cannot_be_deleted(): void
    {
        $visit = Visit::factory()->create();

        $this->from(route('master.pasien.index'))
            ->delete(route('master.pasien.destroy', $visit->patient))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('patients', ['patient_id' => $visit->patient_id]);
    }

    public function test_admin_can_create_doctor_with_linked_login_account(): void
    {
        $this->post(route('master.dokter.store'), [
            'doctor_name' => 'dr. Uji',
            'specialization' => 'Dokter Umum',
            'license_number' => 'STR-999001',
            'username' => 'dokter_uji',
            'password' => 'dokter123',
            'status' => User::STATUS_AKTIF,
        ])->assertRedirect(route('master.dokter.index'));

        $doctor = Doctor::where('license_number', 'STR-999001')->firstOrFail();
        $this->assertNotNull($doctor->user);
        $this->assertTrue($doctor->user->hasRole(Role::DOKTER));

        $this->put(route('master.dokter.update', $doctor), [
            'doctor_name' => 'dr. Uji Spesialis',
            'specialization' => 'Dokter Umum',
            'license_number' => 'STR-999001',
            'username' => 'dokter_uji',
            'status' => User::STATUS_NONAKTIF,
        ])->assertRedirect(route('master.dokter.index'));

        $this->assertDatabaseHas('users', ['user_id' => $doctor->user_id, 'status' => 'nonaktif']);

        $this->delete(route('master.dokter.destroy', $doctor))
            ->assertRedirect(route('master.dokter.index'));

        $this->assertDatabaseMissing('doctors', ['doctor_id' => $doctor->doctor_id]);
        $this->assertDatabaseMissing('users', ['user_id' => $doctor->user_id]);
    }

    public function test_admin_can_crud_non_doctor_accounts_and_doctor_role_is_rejected(): void
    {
        $petugasRoleId = Role::where('role_name', 'Petugas')->value('role_id');
        $dokterRoleId = Role::where('role_name', 'Dokter')->value('role_id');

        $this->post(route('master.akun.store'), [
            'role_id' => $dokterRoleId,
            'name' => 'Dokter Lewat Akun',
            'username' => 'dokter_lewat_akun',
            'password' => 'rahasia123',
            'status' => User::STATUS_AKTIF,
        ])->assertSessionHasErrors('role_id');

        $this->post(route('master.akun.store'), [
            'role_id' => $petugasRoleId,
            'name' => 'Petugas Baru',
            'username' => 'petugas_baru',
            'password' => 'rahasia123',
            'status' => User::STATUS_AKTIF,
        ])->assertRedirect(route('master.akun.index'));

        $account = User::where('username', 'petugas_baru')->firstOrFail();
        $this->post(route('logout'));
        $this->post(route('login'), ['username' => 'petugas_baru', 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($account);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::where('username', 'admin_master')->firstOrFail();

        $this->from(route('master.akun.index'))
            ->delete(route('master.akun.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['user_id' => $admin->user_id]);
    }
}
