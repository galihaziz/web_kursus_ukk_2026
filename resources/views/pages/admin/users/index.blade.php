@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    @php
        $isEditing = $editingUser !== null;
        $formAction = $isEditing
            ? route('admin.users.update', $editingUser)
            : route('admin.users.store');
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Pengguna</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Kelola akun, informasi kontak, dan role pengguna CourseHub.</p>
        </div>
        @if ($isEditing)
            <a href="{{ route('admin.users.index') }}" class="inline-flex h-10 items-center justify-center rounded-md border border-[#E1E4EB] bg-white px-4 text-[12px] font-semibold !text-[#343A49]">Batal Edit</a>
        @endif
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-lg border border-[#C6EBD5] bg-[#EDF9F2] px-4 py-3 text-[13px] font-medium text-[#1D7A46]" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-[#F5C6C6] bg-[#FEF2F2] px-4 py-3 text-[13px] text-[#B44141]" role="alert">
            <p class="m-0 font-semibold">Periksa kembali data pengguna:</p>
            <ul class="mt-1.5 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-3" aria-label="Ringkasan pengguna">
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Pengguna</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalUsers }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Semua akun terdaftar</p>
        </div>
    </section>

    <div class="mt-7 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="min-w-0" aria-label="Daftar pengguna">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Daftar Akun</h2>
                <div class="flex flex-wrap items-center gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama, username, email..."
                        aria-label="Cari pengguna"
                        class="h-9 w-[220px] rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                    <select
                        name="role"
                        aria-label="Filter role pengguna"
                        class="h-9 rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] font-medium text-[#343A49]"
                    >
                        <option value="semua" {{ $roleFilter === 'semua' ? 'selected' : '' }}>Semua role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ $roleFilter === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex h-9 items-center justify-center rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white">Cari</button>
                </div>
            </form>

            <div class="mt-4 overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-[#EFEFF1] text-[10px] font-semibold uppercase tracking-[0.06em] text-[#7D8494]">
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Kontak</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECEEF2]">
                            @forelse ($users as $user)
                                <tr class="transition hover:bg-[#FAFBFE]">
                                    <td class="px-4 py-4">
                                        <p class="m-0 text-[13px] font-bold text-[#1D2232]">{{ $user->nama }}</p>
                                        <p class="mt-0.5 text-[11px] text-[#8B91A0]">{{ '@'.$user->username }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-[12px] text-[#626A7A]">
                                        <p class="m-0">{{ $user->gmail }}</p>
                                        <p class="mt-0.5">{{ $user->no_wa }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center rounded-md bg-[#F1F2F4] px-2.5 py-1 text-[11px] font-semibold uppercase text-[#4B5563]">{{ $user->role }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.users.index', array_filter(['edit' => $user->id, 'q' => $search, 'role' => $roleFilter !== 'semua' ? $roleFilter : null])) }}" class="text-[12px] font-semibold !text-[#365EF4]">Edit</a>
                                            @if (auth()->id() !== $user->id)
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->username }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[12px] font-semibold text-[#B44141]">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-12 text-center text-[13px] text-[#7D8494]">Belum ada pengguna yang cocok dengan pencarian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-[#ECEEF2] px-4 py-3">
                    {{ $users->links() }}
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-[#E8EAF0] bg-white p-5" aria-label="{{ $isEditing ? 'Edit pengguna' : 'Tambah pengguna' }}">
            <h2 class="m-0 text-[18px] font-bold text-[#1D2232]">{{ $isEditing ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>
            <p class="mt-1 text-[12px] text-[#7D8494]">{{ $isEditing ? 'Kosongkan kata sandi jika tidak ingin menggantinya.' : 'Buat akun pengguna baru.' }}</p>

            <form method="POST" action="{{ $formAction }}" class="mt-5 space-y-3">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Nama lengkap
                    <input name="nama" value="{{ old('nama', $editingUser?->nama) }}" required maxlength="255" class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] px-3 font-normal text-[#1D2232]">
                </label>
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Username
                    <input name="username" value="{{ old('username', $editingUser?->username) }}" required maxlength="50" class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] px-3 font-normal text-[#1D2232]">
                </label>
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Email
                    <input type="email" name="gmail" value="{{ old('gmail', $editingUser?->gmail) }}" required maxlength="255" class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] px-3 font-normal text-[#1D2232]">
                </label>
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Nomor WhatsApp
                    <input name="no_wa" value="{{ old('no_wa', $editingUser?->no_wa) }}" required maxlength="25" class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] px-3 font-normal text-[#1D2232]">
                </label>
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Role
                    <select name="role" required class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 font-normal text-[#1D2232]">
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ old('role', $editingUser?->role ?? 'user') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-[12px] font-semibold text-[#4B5563]">
                    Kata sandi {{ $isEditing ? '(opsional)' : '' }}
                    <input type="password" name="password" {{ $isEditing ? '' : 'required' }} minlength="6" autocomplete="new-password" class="mt-1 h-10 w-full rounded-md border border-[#E1E4EB] px-3 font-normal text-[#1D2232]">
                </label>
                <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white transition hover:bg-[#2448D8]">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
                </button>
            </form>
        </section>
    </div>
@endsection
