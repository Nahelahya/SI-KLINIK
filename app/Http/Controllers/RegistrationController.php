<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\StoreVisitRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $patients = Patient::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('nik', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%'));
            })
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('pendaftaran.index', compact('patients', 'search'));
    }

    public function storePatient(StorePatientRequest $request): RedirectResponse
    {
        $patient = Patient::create($request->validated());

        return redirect()->route('pendaftaran.kunjungan', $patient)
            ->with('success', 'Pasien baru berhasil disimpan. Silakan pilih dokter dan layanan.');
    }

    public function createVisit(Patient $patient): View
    {
        $doctors = Doctor::orderBy('doctor_name')->get();
        $services = Service::orderBy('service_name')->get();

        return view('pendaftaran.kunjungan', compact('patient', 'doctors', 'services'));
    }

    public function storeVisit(StoreVisitRequest $request, Patient $patient): RedirectResponse
    {
        $data = $request->validated();
        $visitDate = Carbon::parse($data['visit_date']);

        $visit = DB::transaction(fn (): Visit => Visit::create([
            'visit_number' => Visit::generateNumber($visitDate),
            'patient_id' => $patient->patient_id,
            'doctor_id' => $data['doctor_id'],
            'service_id' => $data['service_id'],
            'user_id' => auth()->id(),
            'visit_date' => $visitDate->toDateString(),
            'visit_status' => Visit::MENUNGGU_PEMERIKSAAN,
        ]));

        return redirect()->route('kunjungan.show', $visit)
            ->with('success', 'Kunjungan '.$visit->visit_number.' berhasil dibuat.');
    }
}
