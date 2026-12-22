<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExaminationRequest;
use App\Models\Examination;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionDetail;
use App\Models\Role;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExaminationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', Visit::MENUNGGU_PEMERIKSAAN);
        $date = (string) $request->query('tanggal', '');

        $doctorId = auth()->user()->hasRole(Role::DOKTER) ? auth()->user()->doctor?->doctor_id : null;

        $visits = Visit::with(['patient', 'doctor', 'service', 'examination', 'prescription', 'transaction'])
            ->when($doctorId !== null, fn ($query) => $query->where('doctor_id', $doctorId))
            ->when($status !== '', fn ($query) => $query->where('visit_status', $status))
            ->when($date !== '', fn ($query) => $query->whereDate('visit_date', $date))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('visit_number', 'like', '%'.$search.'%')
                    ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', '%'.$search.'%')));
            })
            ->orderBy('visit_date')
            ->orderBy('visit_id')
            ->paginate(10)
            ->withQueryString();

        return view('pemeriksaan.index', compact('visits', 'search', 'status', 'date'));
    }

    public function edit(Visit $visit): View|RedirectResponse
    {
        if (! $visit->isEditable()) {
            return redirect()->route('pemeriksaan.index')->with('error', 'Pemeriksaan untuk kunjungan ini sudah terkunci.');
        }

        $visit->load(['patient', 'doctor', 'service', 'examination', 'prescription.details.medicine']);
        $medicines = Medicine::orderBy('medicine_name')->get();

        return view('pemeriksaan.form', compact('visit', 'medicines'));
    }

    public function update(StoreExaminationRequest $request, Visit $visit): RedirectResponse
    {
        if (! $visit->isEditable()) {
            return back()->with('error', 'Pemeriksaan untuk kunjungan ini sudah terkunci.');
        }

        $data = $request->validated();
        $doctor = auth()->user()->hasRole(Role::DOKTER) ? auth()->user()->doctor : $visit->doctor;

        abort_if($doctor === null, 403, 'Akun dokter belum terhubung dengan data dokter.');

        DB::transaction(function () use ($data, $visit, $doctor): void {
            Examination::updateOrCreate(
                ['visit_id' => $visit->visit_id],
                [
                    'complaint' => $data['complaint'],
                    'diagnosis' => $data['diagnosis'],
                    'examination_result' => $data['examination_result'] ?? null,
                    'treatment' => $data['treatment'] ?? null,
                ]
            );

            $items = $data['items'] ?? [];
            if ($items === []) {
                if ($visit->prescription !== null) {
                    $visit->prescription->details()->delete();
                    $visit->prescription->delete();
                }
            } else {
                $prescription = Prescription::updateOrCreate(
                    ['visit_id' => $visit->visit_id],
                    [
                        'doctor_id' => $doctor->doctor_id,
                        'prescription_date' => now()->toDateString(),
                    ]
                );

                PrescriptionDetail::where('prescription_id', $prescription->prescription_id)->delete();
                foreach ($items as $item) {
                    PrescriptionDetail::create([
                        'prescription_id' => $prescription->prescription_id,
                        'medicine_id' => $item['medicine_id'],
                        'quantity' => $item['quantity'],
                        'dosage' => $item['dosage'],
                    ]);
                }
            }

            $visit->update(['visit_status' => Visit::MENUNGGU_PEMBAYARAN]);
        });

        return redirect()->route('pemeriksaan.index')
            ->with('success', 'Hasil pemeriksaan dan resep berhasil disimpan. Kunjungan menunggu pembayaran.');
    }
}
