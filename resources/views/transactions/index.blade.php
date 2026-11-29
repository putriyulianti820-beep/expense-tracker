@extends('layouts.app')

@section('title', 'Transaksi')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl sm:text-5xl font-medium tracking-tight">Transaksi <span class="text-gray-400">Semua catatan</span></h1>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Tambah Transaksi</a>
    </div>
@endsection

@section('content')
    <form method="GET" class="flex flex-wrap gap-2 mb-4">
        <input type="month" name="month" value="{{ $month }}" aria-label="Bulan"
               class="rounded-full bg-white px-5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand/30">
        <select name="type" aria-label="Jenis"
                class="rounded-full bg-white px-5 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            <option value="">Semua jenis</option>
            <option value="income" @selected($type === 'income')>Pemasukan</option>
            <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
        </select>
        <button class="btn btn-primary">Terapkan</button>
        @if ($month || $type)
            <a href="{{ route('transactions.index') }}" class="btn btn-light">Reset</a>
        @endif
    </form>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="th">Nama</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Jenis</th>
                        <th class="th text-right">Nominal</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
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
                                        @if ($t->note)<p class="text-xs text-gray-400">{{ $t->note }}</p>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $t->transaction_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full {{ $isIncome ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                    {{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium whitespace-nowrap">
                                {{ $isIncome ? '+' : '-' }}Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('transactions.edit', $t) }}" class="text-brand hover:underline">Edit</a>
                                <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="inline"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:underline ml-3">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">Belum ada transaksi. Klik "Tambah Transaksi" untuk mulai mencatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
