<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Models\Doctor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $doctors = Doctor::with('user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('doctor_name', 'like', '%'.$search.'%')
                    ->orWhere('specialization', 'like', '%'.$search.'%')
                    ->orWhere('license_number', 'like', '%'.$search.'%'));
            })
            ->orderBy('doctor_name')
            ->paginate(10)
            ->withQueryString();

        return view('master.dokter.index', compact('doctors', 'search'));
    }

    public function create(): View
    {
        return view('master.dokter.form', ['doctor' => new Doctor, 'user' => new User]);
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'role_id' => Role::where('role_name', Role::DOKTER)->value('role_id'),
                'name' => $data['doctor_name'],
                'username' => $data['username'],
                'password' => $data['password'],
                'status' => $data['status'],
            ]);

            Doctor::create([
                'user_id' => $user->user_id,
                'doctor_name' => $data['doctor_name'],
                'specialization' => $data['specialization'],
                'license_number' => $data['license_number'],
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('master.dokter.index')->with('success', 'Dokter dan akun login berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('master.dokter.form', [
            'doctor' => $doctor,
            'user' => $doctor->user,
        ]);
    }

    public function update(StoreDoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $doctor): void {
            $doctor->update(Arr::only($data, ['doctor_name', 'specialization', 'license_number', 'phone']));

            $userData = [
                'name' => $data['doctor_name'],
                'status' => $data['status'],
            ];
            if (isset($data['username'])) {
                $userData['username'] = $data['username'];
            }
            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $doctor->user->update($userData);
        });

        return redirect()->route('master.dokter.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        if ($doctor->visits()->exists() || $doctor->prescriptions()->exists()) {
            return back()->with('error', 'Dokter tidak dapat dihapus karena memiliki riwayat kunjungan atau resep. Nonaktifkan akunnya sebagai ganti.');
        }

        try {
            DB::transaction(function () use ($doctor): void {
                $user = $doctor->user;
                $doctor->delete();
                $user?->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Dokter tidak dapat dihapus karena sudah terhubung dengan data lain.');
        }

        return redirect()->route('master.dokter.index')->with('success', 'Dokter berhasil dihapus.');
    }
}
