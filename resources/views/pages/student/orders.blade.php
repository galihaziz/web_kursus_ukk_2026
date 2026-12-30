@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
    <x-page-heading eyebrow="Akun / transaksi" title="Pesanan" description="Pantau status pembayaran dan riwayat pendaftaran kursus." />
    <div class="panel table-panel">
        <div class="panel-heading table-heading"><div><h2>Riwayat pesanan</h2><p class="muted-copy">Daftar transaksi akun kamu.</p></div><button class="button button-quiet" type="button">Semua status <span>⌄</span></button></div>
        <div class="table-scroll">
            <table class="data-table">
                <thead><tr><th>Pesanan</th><th>Kursus</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order['code'] }}</strong></td>
                            <td>{{ $order['course'] }}</td>
                            <td>{{ $order['date'] }}</td>
                            <td><strong>Rp {{ number_format($order['amount'], 0, ',', '.') }}</strong></td>
                            <td><span class="status-pill {{ $order['status'] === 'Lunas' ? 'status-success' : 'status-warning' }}">{{ $order['status'] }}</span></td>
                            <td><a class="table-link" href="{{ route('catalog') }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-[#7D8494]">Belum ada pesanan untuk akun ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="table-footnote">Menampilkan {{ count($orders) }} pesanan</p>
    </div>
@endsection
