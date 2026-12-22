<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicineRequest;
use App\Models\Medicine;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $medicines = Medicine::query()
            ->when($search !== '', fn ($query) => $query->where('medicine_name', 'like', '%'.$search.'%'))
            ->orderBy('medicine_name')
            ->paginate(10)
            ->withQueryString();

        return view('master.obat.index', compact('medicines', 'search'));
    }

    public function create(): View
    {
        return view('master.obat.form', ['medicine' => new Medicine]);
    }

    public function store(StoreMedicineRequest $request): RedirectResponse
    {
        Medicine::create($request->validated());

        return redirect()->route('master.obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine): View
    {
        return view('master.obat.form', compact('medicine'));
    }

    public function update(StoreMedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $medicine->update($request->validated());

        return redirect()->route('master.obat.index')->with('success', 'Obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $usedInPrescription = $medicine->prescriptionDetails()->exists();
        $usedInTransaction = DB::table('transaction_details')
            ->where('item_type', 'medicine')
            ->where('item_id', $medicine->medicine_id)
            ->exists();

        if ($usedInPrescription || $usedInTransaction) {
            return back()->with('error', 'Obat tidak dapat dihapus karena sudah digunakan dalam resep atau transaksi.');
        }

        try {
            $medicine->delete();
        } catch (QueryException) {
            return back()->with('error', 'Obat tidak dapat dihapus karena sudah digunakan.');
        }

        return redirect()->route('master.obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}
