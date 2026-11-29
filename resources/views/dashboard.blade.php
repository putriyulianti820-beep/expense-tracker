@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $arrow = 'M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25';
    $topCategories = $expenseByCategory->take(3);
@endphp

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl sm:text-5xl font-medium tracking-tight">
            Ringkasan <span class="text-gray-400">{{ $monthLabel }}</span>
        </h1>
        <div class="flex flex-wrap gap-2">
            <form method="GET" action="{{ route('dashboard') }}">
                <label class="btn btn-light gap-2">
                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                           class="bg-transparent outline-none cursor-pointer" aria-label="Pilih bulan">
                </label>
            </form>
            <a href="{{ route('transactions.create') }}" class="btn btn-light">+ Tambah Transaksi</a>
        </div>
    </div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

    {{-- Kolom kiri: kartu saldo + rata-rata harian --}}
    <div class="lg:col-span-3 flex flex-col gap-4">
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium">Saldo</p>
                    <p class="text-xs text-gray-400">Pemasukan dikurangi pengeluaran</p>
                </div>
                <a href="{{ route('transactions.index', ['month' => $month]) }}" class="icon-btn" aria-label="Lihat transaksi bulan ini">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrow }}"/></svg>
                </a>
            </div>

            <div class="mt-4 rounded-2xl p-5 text-white" style="background: linear-gradient(135deg, #1a9a5d 0%, #0d6b3e 100%)">
                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold italic">Catatan</span>
                    <svg class="h-5 w-5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" d="M8 9a4 4 0 010 6M11 7a7 7 0 010 10M14 5a10 10 0 010 14"/></svg>
                </div>
                <p class="mt-8 text-xs text-white/70">Saldo {{ $monthLabel }}</p>
                <p class="text-3xl font-medium tracking-tight">{{ $rp($balance) }}</p>
                <div class="mt-6 flex justify-between text-[11px] text-white/80">
                    <span>Masuk {{ $rp($income) }}</span>
                    <span>Keluar {{ $rp($expense) }}</span>
                </div>
            </div>
        </div>

        <div class="card flex items-center justify-between gap-3">
            <div>
                <p class="text-xs text-gray-500">Rata-rata pengeluaran harian</p>
                <p class="mt-1 text-2xl font-medium tracking-tight">{{ $rp($avgDaily) }}</p>
            </div>
            @if ($spendRatio !== null)
                <span class="badge shrink-0">{{ $spendRatio }}% dari pemasukan</span>
            @endif
        </div>
    </div>

    {{-- Kolom tengah: grafik batang tahunan --}}
    <div class="lg:col-span-5 card">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="icon-btn">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                </span>
                <div>
                    <p class="font-medium leading-tight">Arus Kas {{ $year }}</p>
                    <p class="text-xs text-gray-400">Total per bulan</p>
                </div>
            </div>
            <div class="bg-gray-100 rounded-full p-1 flex text-sm" role="group" aria-label="Jenis grafik">
                <button type="button" data-mode="expense" class="mode-btn px-4 py-1.5 rounded-full">Pengeluaran</button>
                <button type="button" data-mode="income" class="mode-btn px-4 py-1.5 rounded-full">Pemasukan</button>
            </div>
        </div>
        <div class="relative mt-5 h-64 sm:h-72"><canvas id="barChart"></canvas></div>
    </div>

    {{-- Kolom kanan: tren saldo + total pengeluaran --}}
    <div class="lg:col-span-4 lg:row-span-2 flex flex-col gap-4">
        <div class="card overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium">Tren Saldo</p>
                    <p class="text-xs text-gray-400">Saldo kumulatif per hari</p>
                </div>
                <a href="{{ route('transactions.index', ['month' => $month]) }}" class="icon-btn" aria-label="Lihat transaksi bulan ini">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrow }}"/></svg>
                </a>
            </div>
            <div class="mt-3 text-center">
                <p class="text-xs text-gray-500">Saldo akhir</p>
                <p class="text-3xl sm:text-4xl font-medium tracking-tight">
                    <span class="text-gray-400">Rp</span> {{ number_format($balance, 0, ',', '.') }}
                </p>
            </div>
            <div class="relative -mx-5 mt-2 h-32"><canvas id="trendChart"></canvas></div>
            <div class="mt-3 flex justify-center">
                <div class="bg-gray-100 rounded-full p-1 flex text-sm">
                    <a href="{{ route('transactions.index', ['month' => $month, 'type' => 'income']) }}" class="btn btn-primary !py-2">Pemasukan ↑</a>
                    <a href="{{ route('transactions.index', ['month' => $month, 'type' => 'expense']) }}" class="px-5 py-2 text-gray-600 hover:text-gray-900">Pengeluaran ↓</a>
                </div>
            </div>
        </div>

        <div class="card flex-1">
            <div class="flex items-center gap-3">
                <span class="icon-btn">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                </span>
                <div>
                    <p class="font-medium leading-tight">Total Pengeluaran</p>
                    <p class="text-xs text-gray-400">Seluruh pengeluaran {{ $monthLabel }}</p>
                </div>
            </div>
            <div class="mt-5 flex items-center gap-3">
                <p class="text-3xl sm:text-4xl font-medium tracking-tight"><span class="text-gray-400">Rp</span> {{ number_format($expense, 0, ',', '.') }}</p>
                @if ($spendRatio !== null)
                    <span class="badge">{{ $spendRatio }}%</span>
                @endif
            </div>

            <div class="mt-5 rounded-2xl bg-gray-100 p-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium">Kategori Teratas</p>
                        <p class="text-xs text-gray-400">Pengeluaran terbesar</p>
                    </div>
                    <a href="{{ route('categories.index') }}" class="icon-btn !bg-white !h-9 !w-9" aria-label="Kelola kategori">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrow }}"/></svg>
                    </a>
                </div>
                <div class="mt-3 space-y-3">
                    @forelse ($topCategories as $c)
                        @php $pct = $expense > 0 ? round($c->total / $expense * 100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-sm">
                                <span>{{ $c->name }}</span>
                                <span class="text-gray-500">{{ $rp($c->total) }}</span>
                            </div>
                            <div class="mt-1 h-2 rounded-full bg-white overflow-hidden">
                                <div class="h-full rounded-full bg-brand" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada pengeluaran bulan ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat transaksi --}}
    <div class="lg:col-span-8 card">
        <div class="flex items-start justify-between">
            <div>
                <p class="font-medium">Riwayat Transaksi</p>
                <p class="text-xs text-gray-400">Transaksi terbaru bulan ini</p>
            </div>
            <a href="{{ route('transactions.index', ['month' => $month]) }}" class="icon-btn" aria-label="Lihat semua transaksi">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $arrow }}"/></svg>
            </a>
        </div>

        <div class="mt-3 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="th">Nama</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Waktu</th>
                        <th class="th">Jenis</th>
                        <th class="th text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $t)
                        @php $isIncome = $t->category->type === 'income'; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="h-9 w-9 shrink-0 rounded-full flex items-center justify-center text-sm font-semibold {{ $isIncome ? 'bg-brand-soft text-brand-dark' : 'bg-red-50 text-red-500' }}">
                                        {{ mb_strtoupper(mb_substr($t->category->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <p class="font-medium leading-tight">{{ $t->title }}</p>
                                        <p class="text-xs {{ $isIncome ? 'text-brand' : 'text-red-500' }}">{{ $t->category->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $t->transaction_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $t->created_at->format('H:i') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full {{ $isIncome ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                    {{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium whitespace-nowrap">
                                {{ $isIncome ? '+' : '-' }}{{ $rp($t->amount) }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada transaksi bulan ini. Tambahkan transaksi pertamamu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const series = { expense: @json($yearExpense), income: @json($yearIncome) };
    const activeIdx = @json($activeMonthIndex);
    const trendLabels = @json($trendLabels);
    const trendData = @json($trend);

    const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');
    const short = v => v >= 1e6 ? (v / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt'
                     : v >= 1e3 ? (v / 1e3).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb' : v;

    // Pola garis diagonal seperti pada desain referensi
    function hatch(bg, line) {
        const c = document.createElement('canvas');
        c.width = c.height = 10;
        const x = c.getContext('2d');
        x.fillStyle = bg;
        x.fillRect(0, 0, 10, 10);
        x.strokeStyle = line;
        x.lineWidth = 1.6;
        x.beginPath();
        x.moveTo(-1, 11); x.lineTo(11, -1);
        x.moveTo(-6, 6);  x.lineTo(6, -6);
        x.moveTo(4, 16);  x.lineTo(16, 4);
        x.stroke();
        return x.createPattern(c, 'repeat');
    }
    const lightBar = hatch('#93c3a8', '#a9d0bb');
    const darkBar  = hatch('#0f7a46', '#1f9460');

    let mode = 'expense';
    const barChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                data: series[mode],
                backgroundColor: months.map((_, i) => i === activeIdx ? darkBar : lightBar),
                borderRadius: 999,
                borderSkipped: false,
                maxBarThickness: 34,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0d6b3e',
                    padding: 10,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: { label: ctx => rupiah(ctx.parsed.y) },
                },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#6b7280' } },
                y: {
                    beginAtZero: true,
                    border: { display: false, dash: [4, 4] },
                    grid: { color: '#e5e7eb', borderDash: [4, 4] },
                    ticks: { color: '#6b7280', callback: short, maxTicksLimit: 6 },
                },
            },
        },
    });

    // Tombol Pengeluaran / Pemasukan
    const modeBtns = document.querySelectorAll('.mode-btn');
    function setMode(m) {
        mode = m;
        barChart.data.datasets[0].data = series[m];
        barChart.update();
        modeBtns.forEach(b => {
            const on = b.dataset.mode === m;
            b.classList.toggle('bg-brand', on);
            b.classList.toggle('text-white', on);
            b.classList.toggle('text-gray-600', !on);
        });
    }
    modeBtns.forEach(b => b.addEventListener('click', () => setMode(b.dataset.mode)));
    setMode('expense');

    // Grafik area tren saldo
    const trendCanvas = document.getElementById('trendChart');
    const grad = trendCanvas.getContext('2d').createLinearGradient(0, 0, 0, 130);
    grad.addColorStop(0, 'rgba(20,134,79,.35)');
    grad.addColorStop(1, 'rgba(20,134,79,0)');

    new Chart(trendCanvas, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                data: trendData,
                borderColor: '#14864f',
                borderWidth: 2,
                backgroundColor: grad,
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#14864f',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            layout: { padding: { top: 6 } },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0d6b3e',
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        title: items => 'Tanggal ' + items[0].label,
                        label: ctx => rupiah(ctx.parsed.y),
                    },
                },
            },
            scales: { x: { display: false }, y: { display: false } },
        },
    });
</script>
@endpush
