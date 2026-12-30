<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8F8F6">
    <title>{{ $course['title'] }} - CourseHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 min-h-screen bg-[#F8F8F6]">
    <div class="grid min-h-[835px] grid-cols-1 md:grid-cols-[232px_minmax(0,1fr)]">
        <aside class="hidden min-h-[835px] flex-col border-r border-[#E8E8E5] bg-white px-6 py-10 md:flex">
            <a class="mb-16 flex items-center gap-2 !text-[#263B8F]" href="{{ route('catalog') }}" aria-label="CourseHub beranda">
                <svg class="h-8 w-8 shrink-0" viewBox="0 0 42 38" fill="none" aria-hidden="true">
                    <path d="M21 2 2 11l19 9 19-9L21 2Z" fill="currentColor"/>
                    <path d="M8 16v9l13 7 13-7v-9l-13 7-13-7Z" fill="currentColor" opacity=".8"/>
                    <path d="M38 13v13" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                </svg>
                <span class="flex flex-col">
                    <strong class="text-[17px] font-bold leading-5">CourseHub</strong>
                    <small class="mt-1 text-[5px] font-semibold tracking-[0.12em] text-slate-400">BELAJAR · BERKEMBANG · BERPRESTASI</small>
                </span>
            </a>

            <nav class="space-y-1" aria-label="Navigasi utama">
                <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Menu</p>
                <a class="flex h-10 items-center gap-3 rounded-md px-2.5 text-[13px] !text-slate-500 transition hover:bg-slate-50" href="{{ route('dashboard') }}">
                    <span class="grid h-6 w-6 place-items-center rounded-md bg-[#F1F1EF] text-[10px] font-bold text-slate-500">D</span>Dashboard
                </a>
                <a class="flex h-10 items-center gap-3 rounded-md bg-[#EEF1FF] px-2.5 text-[13px] font-semibold !text-[#365EF4]" href="{{ route('catalog') }}" aria-current="page">
                    <span class="grid h-6 w-6 place-items-center rounded-md bg-[#DFE6FF] text-[10px] font-bold text-[#365EF4]">K</span>Katalog
                </a>
                @auth
                    <a class="flex h-10 items-center gap-3 rounded-md px-2.5 text-[13px] !text-slate-500 transition hover:bg-slate-50" href="{{ route('courses.index') }}">
                        <span class="grid h-6 w-6 place-items-center rounded-md bg-[#F1F1EF] text-[10px] font-bold text-slate-500">S</span>Kursus Saya
                    </a>
                    <a class="flex h-10 items-center gap-3 rounded-md px-2.5 text-[13px] !text-slate-500 transition hover:bg-slate-50" href="{{ route('orders.index') }}">
                        <span class="grid h-6 w-6 place-items-center rounded-md bg-[#F1F1EF] text-[10px] font-bold text-slate-500">P</span>Pesanan
                    </a>
                    <a class="flex h-10 items-center gap-3 rounded-md px-2.5 text-[13px] !text-slate-500 transition hover:bg-slate-50" href="{{ route('notifications.index') }}">
                        <span class="grid h-6 w-6 place-items-center rounded-md bg-[#F1F1EF] text-[10px] font-bold text-slate-500">N</span>Notifikasi
                    </a>
                    <p class="mb-3 mt-8 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Akun</p>
                    <a class="flex h-10 items-center gap-3 rounded-md px-2.5 text-[13px] !text-slate-500 transition hover:bg-slate-50" href="{{ route('profile') }}">
                        <span class="grid h-6 w-6 place-items-center rounded-md bg-[#F1F1EF] text-[10px] font-bold text-slate-500">P</span>Profil
                    </a>
                @endauth
            </nav>
        </aside>

        <main class="min-w-0 px-6 py-8 sm:px-8 lg:px-10">
            <div class="flex items-center gap-4 border-b border-[#E5E5E2] pb-4">
                <p class="text-[11px] font-bold tracking-[0.12em] text-[#777873]">02 / DETAIL KURSUS</p>
                <span class="h-px flex-1 bg-[#E5E5E2]"></span>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.15fr)] lg:gap-12">
                <section class="min-w-0">
                    <div class="mb-3 flex gap-2">
                        <span class="rounded-md bg-[#F0F0EE] px-4 py-1.5 text-xs font-medium text-slate-700">{{ $course['format'] }}</span>
                        <span class="rounded-md bg-[#F0F0EE] px-4 py-1.5 text-xs font-medium text-slate-700">{{ $course['level'] }}</span>
                    </div>

                    <h1 class="text-[32px] font-bold leading-tight tracking-tight text-[#202020] sm:text-[38px]">{{ $course['title'] }}</h1>
                    <p class="mt-3 flex flex-wrap items-baseline gap-x-1.5">
                        <span class="text-[23px] font-bold leading-8 text-[#222]">Rp {{ number_format($course['price'], 0, ',', '.') }}</span>
                        <span class="text-sm text-[#888]">/ {{ $course['total_meetings'] ?? 0 }} Pertemuan</span>
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2 border-b border-[#E2E2DF] pb-2" role="tablist" aria-label="Informasi kursus">
                        <button class="rounded-md bg-[#E9EDFF] px-4 py-2 !text-xs !font-semibold !text-[#365EF4]" type="button" role="tab" aria-selected="true" data-course-tab="syllabus">
                            Silabus Ringkas
                        </button>
                        <button class="rounded-md bg-[#F0F0EE] px-4 py-2 !text-xs !font-medium !text-slate-500" type="button" role="tab" aria-selected="false" data-course-tab="facilities">
                            Fasilitas
                        </button>
                        <button class="rounded-md bg-[#F0F0EE] px-4 py-2 !text-xs !font-medium !text-slate-500" type="button" role="tab" aria-selected="false" data-course-tab="description">
                            Deskripsi
                        </button>
                    </div>

                    <div class="min-h-48 py-3">
                        <section role="tabpanel" data-course-panel="syllabus">
                            @forelse ($course['syllabus'] as $item)
                                <p class="py-1 text-sm leading-6 text-[#363636]">{{ $item }}</p>
                            @empty
                                <p class="py-2 text-sm text-slate-500">Silabus belum tersedia.</p>
                            @endforelse
                        </section>

                        <section class="hidden" role="tabpanel" data-course-panel="facilities">
                            <p class="mb-2 text-sm text-[#363636]">Fasilitas Termasuk:</p>
                            @forelse ($course['facilities'] as $item)
                                <p class="py-0.5 text-sm leading-6 text-[#363636]">• {{ $item }}</p>
                            @empty
                                <p class="py-2 text-sm text-slate-500">Informasi fasilitas belum tersedia.</p>
                            @endforelse
                        </section>

                        <section class="hidden text-sm leading-6 text-[#363636]" role="tabpanel" data-course-panel="description">
                            {{ $course['description'] }}
                        </section>
                    </div>
                </section>

                <section class="min-w-0">
                    <h2 class="mb-4 text-center text-lg font-bold leading-7 text-[#242424] sm:text-xl">Pilih Jadwal Batch Tersedia (jadwal_kursus)</h2>
                    <div class="space-y-4">
                        @forelse ($course['batches'] as $batch)
                            <article class="{{ $batch['available'] ? 'bg-white' : 'border-t border-[#E5E5E2]' }} p-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <h3 class="rounded-md bg-[#F0F0EE] px-4 py-1.5 text-sm font-bold text-[#292929]">{{ $batch['name'] }}</h3>
                                    <span class="rounded-md px-4 py-1.5 text-xs font-medium {{ $batch['available'] ? 'bg-[#EAF5EF] text-[#3D7E55]' : 'bg-[#F8ECEA] text-[#B5564D]' }}">
                                        {{ $batch['status'] }}
                                    </span>
                                </div>

                                <div class="mt-2 space-y-1 text-sm leading-5">
                                    <p class="text-[#343434]">Tanggal: {{ $batch['date_range'] }}</p>
                                    <p class="text-[#343434]">Hari: {{ $batch['days'] }} | Jam: {{ $batch['hours'] }}</p>
                                    <p class="text-[#888]">Lokasi: {{ $batch['location'] }}</p>
                                </div>

                                <div class="mt-4 grid grid-cols-[minmax(0,1fr)_auto] items-end gap-5">
                                    <div class="min-w-0">
                                        <p class="mb-2 text-sm text-[#343434]">
                                            Kuota: {{ $batch['filled'] }} / {{ $batch['capacity'] }} Terisi
                                            @if ($batch['available'])
                                                (Tersisa {{ $batch['remaining'] }} Kursi)
                                            @else
                                                (Penuh)
                                            @endif
                                        </p>
                                        <div class="h-2.5 overflow-hidden rounded-sm bg-[#E2E2E2]" aria-label="Kuota terisi">
                                            <div class="h-full {{ $batch['available'] ? 'bg-[#365EF4]' : 'bg-[#777]' }}" style="width: {{ min(100, ($batch['filled'] / max(1, $batch['capacity'])) * 100) }}%"></div>
                                        </div>
                                    </div>

                                    @if ($batch['available'])
                                        <a class="inline-flex min-h-12 items-center justify-center rounded-md bg-[#365EF4] px-6 text-sm font-semibold !text-white transition hover:bg-[#2448D8]" href="{{ route('checkout', $batch['id']) }}">
                                            Pesan Batch <span class="ml-2" aria-hidden="true">→</span>
                                        </a>
                                    @else
                                        <button class="inline-flex min-h-12 !cursor-not-allowed items-center justify-center rounded-md bg-[#F0F0EE] px-6 !text-sm !font-medium !text-[#888]" type="button" disabled>
                                            Kuota Penuh
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="bg-white p-5 text-sm text-slate-500">Belum ada jadwal batch yang tersedia.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
