@extends('layouts.admin')

@section('title', 'Kelola ' . $masterType . ' Kursus')

@section('content')
    @php
        $oldRecordId = old('_master_id');
        $isEditing = $editingRecord !== null || ($oldRecordId !== null && $oldRecordId !== '');
        $activeRecordId = $editingRecord?->id ?? ($oldRecordId ?: null);
        $formAction = $isEditing && $activeRecordId
            ? route($updateRoute, $activeRecordId)
            : route($storeRoute);
        $formName = old('nama', $editingRecord?->nama ?? '');
        $formStatus = old('status', $editingRecord?->status ?? 'aktif');
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Kelola {{ $masterType }} Kursus</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Kelola pilihan {{ strtolower($masterType) }} yang tersedia pada form kursus.</p>
        </div>
        <a href="{{ route($indexRoute) }}" class="inline-flex h-10 items-center justify-center rounded-md bg-[#365EF4] px-5 text-[13px] font-semibold !text-white shadow-sm transition hover:bg-[#2448D8]">
            + Tambah {{ $masterType }}
        </a>
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-lg border border-[#C6EBD5] bg-[#EDF9F2] px-4 py-3 text-[13px] font-medium text-[#1D7A46]" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-[#F5C6C6] bg-[#FEF2F2] px-4 py-3 text-[13px] text-[#B44141]" role="alert">
            <ul class="m-0 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-7 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_310px]">
        <section class="min-w-0">
            <form method="GET" action="{{ route($indexRoute) }}" class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Daftar {{ $masterType }}</h2>
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari {{ strtolower($masterType) }}..."
                    class="h-9 w-[210px] rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none focus:border-[#9BAEFF]"
                >
            </form>

            <div class="mt-4 overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-[#EFEFF1] text-[10px] font-semibold uppercase tracking-[0.06em] text-[#7D8494]">
                            <th class="px-5 py-3">{{ $masterType }}</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF2]">
                        @forelse ($masterRecords as $record)
                            <tr class="transition hover:bg-[#FAFBFE]">
                                <td class="px-5 py-4 text-[13px] font-bold text-[#1D2232]">{{ $record->nama }}</td>
                                <td class="px-4 py-4">
                                    @if ($record->status === 'aktif')
                                        <span class="inline-flex rounded-md bg-[#E7F6EC] px-2.5 py-1 text-[11px] font-semibold text-[#1D7A46]">Aktif</span>
                                    @else
                                        <span class="inline-flex rounded-md bg-[#FDECEC] px-2.5 py-1 text-[11px] font-semibold text-[#B44141]">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3 text-[12px] font-semibold">
                                        <a href="{{ route($indexRoute, ['q' => $search !== '' ? $search : null, 'edit' => $record->id]) }}" class="!text-[#365EF4] hover:underline">Edit</a>
                                        <form method="POST" action="{{ route($destroyRoute, $record) }}" class="inline" onsubmit="return confirm('Hapus {{ $masterType }} {{ addslashes($record->nama) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="border-0 bg-transparent p-0 text-[12px] font-semibold text-[#B44141] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-12 text-center text-[13px] text-[#7D8494]">Belum ada data {{ strtolower($masterType) }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="border-t border-[#ECEEF2] px-5 py-3">{{ $masterRecords->links() }}</div>
            </div>
        </section>

        <aside class="rounded-lg border border-[#E8EAF0] bg-white p-6 xl:sticky xl:top-[90px]">
            <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">{{ $isEditing ? 'Edit' : 'Tambah' }} {{ $masterType }}</h2>
            <form method="POST" action="{{ $formAction }}" class="mt-5 space-y-4">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                    <input type="hidden" name="_master_id" value="{{ $activeRecordId }}">
                @endif

                <label class="block">
                    <span class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Nama {{ $masterType }}</span>
                    <input type="text" name="nama" value="{{ $formName }}" required class="h-10 w-full rounded-md border border-[#E1E4EB] px-3 text-[12px] outline-none focus:border-[#9BAEFF]">
                </label>

                <label class="block">
                    <span class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Status</span>
                    <select name="status" required class="h-10 w-full rounded-md border border-[#E1E4EB] px-3 text-[12px] outline-none focus:border-[#9BAEFF]">
                        <option value="aktif" {{ $formStatus === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $formStatus === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="h-10 flex-1 rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white">{{ $isEditing ? 'Simpan Perubahan' : 'Tambah Data' }}</button>
                    @if ($isEditing)
                        <a href="{{ route($indexRoute) }}" class="inline-flex h-10 items-center rounded-md border border-[#E1E4EB] px-4 text-[12px] font-semibold !text-[#4B5563]">Batal</a>
                    @endif
                </div>
            </form>
        </aside>
    </div>
@endsection
