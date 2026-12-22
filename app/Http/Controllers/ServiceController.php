<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $services = Service::query()
            ->when($search !== '', fn ($query) => $query->where('service_name', 'like', '%'.$search.'%'))
            ->orderBy('service_name')
            ->paginate(10)
            ->withQueryString();

        return view('master.layanan.index', compact('services', 'search'));
    }

    public function create(): View
    {
        return view('master.layanan.form', ['service' => new Service]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        Service::create($request->validated());

        return redirect()->route('master.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('master.layanan.form', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->validated());

        return redirect()->route('master.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $usedInVisit = $service->visits()->exists();
        $usedInTransaction = DB::table('transaction_details')
            ->where('item_type', 'service')
            ->where('item_id', $service->service_id)
            ->exists();

        if ($usedInVisit || $usedInTransaction) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan dalam kunjungan atau transaksi.');
        }

        try {
            $service->delete();
        } catch (QueryException) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan.');
        }

        return redirect()->route('master.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
