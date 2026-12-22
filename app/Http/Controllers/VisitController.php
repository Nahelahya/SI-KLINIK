<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $date = (string) $request->query('tanggal', '');

        $visits = Visit::with(['patient', 'doctor', 'service', 'transaction'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('visit_number', 'like', '%'.$search.'%')
                    ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', '%'.$search.'%')
                        ->orWhere('nik', 'like', '%'.$search.'%')));
            })
            ->when($status !== '', fn ($query) => $query->where('visit_status', $status))
            ->when($date !== '', fn ($query) => $query->whereDate('visit_date', $date))
            ->orderByDesc('visit_date')
            ->orderByDesc('visit_id')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('visits', 'search', 'status', 'date'));
    }

    public function show(Visit $visit): View
    {
        $visit->load([
            'patient',
            'doctor.user',
            'service',
            'registrar',
            'examination',
            'prescription.details.medicine',
            'transaction.details',
            'transaction.cashier',
        ]);

        return view('kunjungan.show', compact('visit'));
    }

    public function edit(Visit $visit): View|RedirectResponse
    {
        if (! $visit->isEditable()) {
            return redirect()->route('kunjungan.show', $visit)->with('error', 'Kunjungan ini sudah tidak dapat diubah.');
        }

        $visit->load(['patient', 'doctor', 'service']);
        $doctors = Doctor::orderBy('doctor_name')->get();
        $services = Service::orderBy('service_name')->get();

        return view('kunjungan.edit', compact('visit', 'doctors', 'services'));
    }

    public function update(StoreVisitRequest $request, Visit $visit): RedirectResponse
    {
        if (! $visit->isEditable()) {
            return back()->with('error', 'Kunjungan ini sudah tidak dapat diubah.');
        }

        $visit->update($request->validated());

        return redirect()->route('kunjungan.show', $visit)->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function cancel(Visit $visit): RedirectResponse
    {
        if (! $visit->isEditable()) {
            return back()->with('error', 'Kunjungan ini tidak dapat dibatalkan.');
        }

        $visit->update(['visit_status' => Visit::DIBATALKAN]);

        return redirect()->route('kunjungan.show', $visit)->with('success', 'Kunjungan berhasil dibatalkan.');
    }
}
