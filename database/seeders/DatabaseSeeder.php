<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Examination;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionDetail;
use App\Models\Role;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect([Role::ADMIN, Role::PETUGAS, Role::DOKTER, Role::PIMPINAN])
            ->mapWithKeys(fn (string $name): array => [$name => Role::firstOrCreate(['role_name' => $name])->role_id]);

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            ['role_id' => $roles[Role::ADMIN], 'name' => 'Admin Klinik', 'password' => 'admin123', 'status' => User::STATUS_AKTIF]
        );
        $kasir = User::firstOrCreate(
            ['username' => 'kasir'],
            ['role_id' => $roles[Role::PETUGAS], 'name' => 'Petugas Kasir', 'password' => 'kasir123', 'status' => User::STATUS_AKTIF]
        );
        $dokterUser = User::firstOrCreate(
            ['username' => 'dokter'],
            ['role_id' => $roles[Role::DOKTER], 'name' => 'dr. Andi Pratama', 'password' => 'dokter123', 'status' => User::STATUS_AKTIF]
        );
        $dokter2User = User::firstOrCreate(
            ['username' => 'dokter2'],
            ['role_id' => $roles[Role::DOKTER], 'name' => 'dr. Siti Rahmawati', 'password' => 'dokter123', 'status' => User::STATUS_AKTIF]
        );
        User::firstOrCreate(
            ['username' => 'pimpinan'],
            ['role_id' => $roles[Role::PIMPINAN], 'name' => 'Pimpinan Klinik', 'password' => 'pimpinan123', 'status' => User::STATUS_AKTIF]
        );

        $drAndi = Doctor::firstOrCreate(
            ['user_id' => $dokterUser->user_id],
            ['doctor_name' => 'dr. Andi Pratama', 'specialization' => 'Dokter Umum', 'license_number' => 'STR-11111111', 'phone' => '081234567890']
        );
        $drSiti = Doctor::firstOrCreate(
            ['user_id' => $dokter2User->user_id],
            ['doctor_name' => 'dr. Siti Rahmawati', 'specialization' => 'Dokter Anak', 'license_number' => 'STR-22222222', 'phone' => '081298765432']
        );

        $medicines = [
            'paracetamol' => Medicine::firstOrCreate(['medicine_name' => 'Paracetamol 500mg'], ['unit' => 'Strip', 'price' => 10000, 'stock' => 53]),
            'amoxicillin' => Medicine::firstOrCreate(['medicine_name' => 'Amoxicillin 500mg'], ['unit' => 'Strip', 'price' => 15000, 'stock' => 31]),
            'vitamin_c' => Medicine::firstOrCreate(['medicine_name' => 'Vitamin C 500mg'], ['unit' => 'Botol', 'price' => 25000, 'stock' => 21]),
            'antasida' => Medicine::firstOrCreate(['medicine_name' => 'Antasida Doen'], ['unit' => 'Strip', 'price' => 8000, 'stock' => 46]),
            'cetirizine' => Medicine::firstOrCreate(['medicine_name' => 'Cetirizine 10mg'], ['unit' => 'Strip', 'price' => 12000, 'stock' => 37]),
        ];

        $umum = Service::firstOrCreate(['service_name' => 'Pemeriksaan Umum'], ['description' => 'Konsultasi dan pemeriksaan umum', 'price' => 50000]);
        $spesialis = Service::firstOrCreate(['service_name' => 'Konsultasi Dokter Spesialis'], ['description' => 'Pemeriksaan lanjutan spesialis', 'price' => 100000]);
        $vaksin = Service::firstOrCreate(['service_name' => 'Vaksinasi'], ['description' => 'Layanan vaksinasi klinik', 'price' => 75000]);

        $budi = Patient::firstOrCreate(['nik' => '3171012201880001'], ['name' => 'Budi Santoso', 'birth_date' => '1988-01-22', 'gender' => 'L', 'address' => 'Jl. Merdeka No. 10', 'phone' => '081234567810']);
        $siti = Patient::firstOrCreate(['nik' => '3171014401920002'], ['name' => 'Siti Aminah', 'birth_date' => '1992-02-14', 'gender' => 'P', 'address' => 'Jl. Sudirman No. 21', 'phone' => '081234567811']);
        $ahmad = Patient::firstOrCreate(['nik' => '3171011503850003'], ['name' => 'Ahmad Fauzi', 'birth_date' => '1985-03-15', 'gender' => 'L', 'address' => 'Jl. Diponegoro No. 5', 'phone' => '081234567812']);
        $dewi = Patient::firstOrCreate(['nik' => '3171012807950004'], ['name' => 'Dewi Lestari', 'birth_date' => '1995-07-28', 'gender' => 'P', 'address' => 'Jl. Gatot Subroto No. 8', 'phone' => '081234567813']);
        $rina = Patient::firstOrCreate(['nik' => '3171010304900005'], ['name' => 'Rina Wulandari', 'birth_date' => '1990-04-03', 'gender' => 'P', 'address' => 'Jl. Imam Bonjol No. 33', 'phone' => '081234567814']);

        $demoVisit = function (
            Carbon $date,
            Patient $patient,
            Doctor $doctor,
            Service $service,
            string $status,
            array $prescriptionItems = [],
            ?string $paymentMethod = null,
            ?float $amountPaid = null
        ) use ($admin, $kasir, $medicines): Visit {
            $visit = Visit::create([
                'visit_number' => Visit::generateNumber($date),
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->doctor_id,
                'service_id' => $service->service_id,
                'user_id' => $admin->user_id,
                'visit_date' => $date->toDateString(),
                'visit_status' => $paymentMethod !== null ? Visit::MENUNGGU_PEMBAYARAN : $status,
                'created_at' => $date->copy()->setTime(8, 0),
                'updated_at' => $date->copy()->setTime(8, 0),
            ]);

            if ($prescriptionItems !== []) {
                Examination::create([
                    'visit_id' => $visit->visit_id,
                    'complaint' => 'Keluhan pasien saat pemeriksaan',
                    'diagnosis' => 'Diagnosis umum',
                    'examination_result' => 'Kondisi stabil',
                    'treatment' => 'Istirahat dan minum obat sesuai resep',
                ]);

                $prescription = Prescription::create([
                    'visit_id' => $visit->visit_id,
                    'doctor_id' => $doctor->doctor_id,
                    'prescription_date' => $date->toDateString(),
                ]);

                foreach ($prescriptionItems as $medicineKey => $quantity) {
                    PrescriptionDetail::create([
                        'prescription_id' => $prescription->prescription_id,
                        'medicine_id' => $medicines[$medicineKey]->medicine_id,
                        'quantity' => $quantity,
                        'dosage' => '3x sehari sesudah makan',
                    ]);
                }
            }

            if ($status === Visit::LUNAS && $paymentMethod !== null) {
                $transaction = Transaction::prosesPembayaran(
                    $visit,
                    $kasir,
                    $paymentMethod,
                    $amountPaid ?? $visit->totalBill()
                );
                $transaction->update([
                    'transaction_date' => $date->toDateString(),
                    'created_at' => $date->copy()->setTime(10, 30),
                    'updated_at' => $date->copy()->setTime(10, 30),
                ]);
            }

            return $visit;
        };

        $demoVisit(now(), $budi, $drAndi, $umum, Visit::LUNAS, ['paracetamol' => 2], Transaction::TUNAI, 100000);
        $demoVisit(now(), $siti, $drAndi, $umum, Visit::LUNAS, ['amoxicillin' => 1], Transaction::QRIS);
        $demoVisit(now()->subDay(), $ahmad, $drSiti, $spesialis, Visit::LUNAS, ['cetirizine' => 2], Transaction::TRANSFER);
        $demoVisit(now()->subDay(), $dewi, $drAndi, $umum, Visit::LUNAS, ['antasida' => 1], Transaction::TUNAI);
        $demoVisit(now()->subDays(5), $rina, $drSiti, $vaksin, Visit::LUNAS, ['vitamin_c' => 1], Transaction::TUNAI);
        $demoVisit(now()->subDays(12), $budi, $drAndi, $umum, Visit::LUNAS, [], Transaction::TUNAI);
        $demoVisit(now()->subDays(45), $siti, $drAndi, $umum, Visit::LUNAS, ['paracetamol' => 1], Transaction::QRIS);
        $demoVisit(now()->subMonths(10), $ahmad, $drSiti, $spesialis, Visit::LUNAS, [], Transaction::TRANSFER);

        // Antrean contoh untuk mencoba alur pemeriksaan dan pembayaran.
        $demoVisit(now(), $dewi, $drAndi, $umum, Visit::MENUNGGU_PEMERIKSAAN);
        $demoVisit(now(), $rina, $drSiti, $vaksin, Visit::MENUNGGU_PEMBAYARAN, ['vitamin_c' => 1]);
        $demoVisit(now()->subDay(), $budi, $drAndi, $umum, Visit::DIBATALKAN);
    }
}
