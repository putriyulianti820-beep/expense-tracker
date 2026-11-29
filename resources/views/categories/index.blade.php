@extends('layouts.app')

@section('title', 'Kategori')

@section('header')
    <h1 class="text-3xl sm:text-5xl font-medium tracking-tight">Kategori <span class="text-gray-400">Pemasukan & pengeluaran</span></h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('categories.store') }}" class="card mb-4 flex flex-wrap gap-2">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kategori baru" required maxlength="50"
               aria-label="Nama kategori" class="field flex-1 min-w-48 !rounded-full !px-5">
        <select name="type" required aria-label="Jenis kategori" class="field !w-auto !rounded-full !px-5">
            <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
            <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
        </select>
        <button class="btn btn-primary">Tambah kategori</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        @foreach (['income' => 'Pemasukan', 'expense' => 'Pengeluaran'] as $type => $label)
            <div class="card">
                <div class="flex items-center gap-2 mb-3">
                    <span class="h-2.5 w-2.5 rounded-full {{ $type === 'income' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                    <h2 class="font-medium">{{ $label }}</h2>
                </div>
                @forelse ($categories->where('type', $type) as $c)
                    <div class="flex items-center justify-between py-2.5 border-t border-gray-100 text-sm">
                        <div class="flex items-center gap-3">
                            <span class="h-9 w-9 rounded-full flex items-center justify-center text-sm font-semibold {{ $type === 'income' ? 'bg-brand-soft text-brand-dark' : 'bg-red-50 text-red-500' }}">
                                {{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}
                            </span>
                            <div>
                                <p class="font-medium leading-tight">{{ $c->name }}</p>
                                <p class="text-xs text-gray-400">{{ $c->transactions_count }} transaksi</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada kategori {{ strtolower($label) }}.</p>
                @endforelse
            </div>
        @endforeach
    </div>
@endsection
