<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * FORM TAMBAH PENGGUNA
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * SIMPAN PENGGUNA BARU
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

            'role' => [
                'required',
                Rule::in(['karyawan', 'kasir', 'manajer']),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dibuat.');
    }

    /**
     * MENAMPILKAN SEMUA PENGGUNA
     */
    public function index(Request $request): View
    {
        $pengguna = User::query()
            ->with('roles')
            ->when($request->filled('q'), function ($query) use ($request) {
                $cari = $request->q;

                $query->where(function ($sub) use ($cari) {
                    $sub->where('name', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('auth.index', compact('pengguna'));
    }

    /**
     * FORM EDIT PENGGUNA
     */
    public function edit(User $user): View
    {
        return view('auth.edit', compact('user'));
    }

    /**
     * UPDATE DATA PENGGUNA
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->hasRole('admin')) {
            return back()->with('error', 'Akun admin tidak dapat diubah melalui menu ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['karyawan', 'kasir', 'manajer']),
            ],

            'password' => [
                'nullable',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->is_active = $request->boolean('is_active');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Mengganti role pengguna
        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * HAPUS PENGGUNA
     */
    public function destroy(User $user): RedirectResponse
    {
        // Tidak boleh menghapus akun sendiri
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        // Akun admin dilindungi
        if ($user->hasRole('admin')) {
            return back()->with('error', 'Akun admin tidak dapat dihapus.');
        }

        try {
            $user->delete();
        } catch (QueryException $exception) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena masih terhubung dengan data produksi atau transaksi. Silakan nonaktifkan akun tersebut.'
            );
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
