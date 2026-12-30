<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    // Tampilkan daftar pengguna
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = strtolower(trim((string) $request->query('role', 'semua')));

        $query = User::query()->latest('id');
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('gmail', 'like', "%{$search}%");
            });
        }

        if (\in_array($roleFilter, User::ROLES, true)) {
            $query->where('role', $roleFilter);
        }

        $editId = $request->query('edit');
        $editingUser = is_numeric($editId) ? User::find((int) $editId) : null;

        return view('pages.admin.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
            'search' => $search,
            'roleFilter' => $roleFilter,
            'roles' => User::ROLES,
            'editingUser' => $editingUser,
            'totalUsers' => User::count(),
        ]);
    }

    // Simpan pengguna baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);
        $user = User::create($validated);

        Log::record($request->user()?->id, "Menambah pengguna: {$user->username}");

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    // Perbarui data pengguna
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        if ($request->user()?->is($user) && $validated['role'] !== $user->role) {
            return back()
                ->withErrors(['role' => 'Role akun yang sedang digunakan tidak dapat diubah.'])
                ->withInput();
        }

        if ($this->isLastAdministrator($user) && ! \in_array($validated['role'], ['admin', 'owner'], true)) {
            return back()
                ->withErrors(['role' => 'Setidaknya satu akun admin atau owner harus tetap aktif.'])
                ->withInput();
        }

        if (($validated['password'] ?? '') === '') {
            unset($validated['password']);
        }

        $user->update($validated);
        Log::record($request->user()?->id, "Memperbarui pengguna: {$user->username}");

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Hapus data pengguna
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->is($user)) {
            return back()->withErrors(['user' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        if ($this->isLastAdministrator($user)) {
            return back()->withErrors(['user' => 'Akun admin atau owner terakhir tidak dapat dihapus.']);
        }

        $hasRelatedData = Product::withTrashed()->where('id_user', $user->getKey())->exists()
            || $user->instruktur()->exists()
            || DB::table('transaksi')->where('id_user', $user->getKey())->exists();

        if ($hasRelatedData) {
            return back()->withErrors(['user' => 'Pengguna memiliki kursus, profil instruktur, atau riwayat transaksi dan tidak dapat dihapus.']);
        }

        $username = $user->username;
        $user->delete();
        Log::record($request->user()?->id, "Menghapus pengguna: {$username}");

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    // Validasi data pengguna
    private function validateUser(Request $request, ?User $user = null): array
    {
        $usernameRule = Rule::unique('users', 'username');
        $gmailRule = Rule::unique('users', 'gmail');

        if ($user !== null) {
            $usernameRule->ignore($user->getKey());
            $gmailRule->ignore($user->getKey());
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', $usernameRule],
            'gmail' => ['required', 'email', 'max:255', $gmailRule],
            'no_wa' => ['required', 'string', 'max:25'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => [$user === null ? 'required' : 'nullable', 'string', 'min:6'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'gmail.required' => 'Email wajib diisi.',
            'gmail.email' => 'Format email tidak valid.',
            'gmail.unique' => 'Email sudah terdaftar.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);
    }

    // Periksa admin terakhir
    private function isLastAdministrator(User $user): bool
    {
        return \in_array($user->role, ['admin', 'owner'], true)
            && User::whereIn('role', ['admin', 'owner'])->count() <= 1;
    }
}
