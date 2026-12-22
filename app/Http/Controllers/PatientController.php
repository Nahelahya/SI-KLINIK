<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PatientController extends Controller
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
            ->paginate(10)
            ->withQueryString();

        return view('master.pasien.index', compact('patients', 'search'));
    }

    public function create(): View
    {
        return view('master.pasien.form', ['patient' => new Patient]);
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        Patient::create($request->validated());

        return redirect()->route('master.pasien.index')->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function edit(Patient $patient): View
    {
        return view('master.pasien.form', compact('patient'));
    }

    public function update(StorePatientRequest $request, Patient $patient): RedirectResponse
    {
        $patient->update($request->validated());

        return redirect()->route('master.pasien.index')->with('success', 'Pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        if ($patient->visits()->exists()) {
            return back()->with('error', 'Pasien tidak dapat dihapus karena memiliki riwayat kunjungan.');
        }

        try {
            $patient->delete();
        } catch (QueryException) {
            return back()->with('error', 'Pasien tidak dapat dihapus karena sudah terhubung dengan data lain.');
        }

        return redirect()->route('master.pasien.index')->with('success', 'Pasien berhasil dihapus.');
    }
}
