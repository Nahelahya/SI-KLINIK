<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = (int) $request->query('role_id', 0);

        $users = User::with('role')
            ->whereHas('role', fn ($query) => $query->where('role_name', '!=', Role::DOKTER))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('username', 'like', '%'.$search.'%'));
            })
            ->when($roleFilter > 0, fn ($query) => $query->where('role_id', $roleFilter))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::where('role_name', '!=', Role::DOKTER)->orderBy('role_name')->get();

        return view('master.akun.index', compact('users', 'roles', 'search', 'roleFilter'));
    }

    public function create(): View
    {
        $roles = Role::where('role_name', '!=', Role::DOKTER)->orderBy('role_name')->get();

        return view('master.akun.form', ['user' => new User, 'roles' => $roles]);
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('master.akun.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        abort_if($user->hasRole(Role::DOKTER), 404);

        $roles = Role::where('role_name', '!=', Role::DOKTER)->orderBy('role_name')->get();

        return view('master.akun.form', compact('user', 'roles'));
    }

    public function update(StoreAccountRequest $request, User $user): RedirectResponse
    {
        abort_if($user->hasRole(Role::DOKTER), 404);

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('master.akun.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->user_id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->hasRole(Role::DOKTER)) {
            return back()->with('error', 'Akun dokter dikelola melalui menu Data Dokter.');
        }

        if ($user->visits()->exists() || $user->transactions()->exists()) {
            return back()->with('error', 'Akun tidak dapat dihapus karena memiliki riwayat kunjungan/transaksi. Nonaktifkan akunnya sebagai ganti.');
        }

        try {
            $user->delete();
        } catch (QueryException) {
            return back()->with('error', 'Akun tidak dapat dihapus karena sudah terhubung dengan data lain.');
        }

        return redirect()->route('master.akun.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
