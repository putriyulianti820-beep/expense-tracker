@php
    $groupLabels = ['income' => 'Pemasukan', 'expense' => 'Pengeluaran'];
    $t = $transaction ?? null;
@endphp

<div class="space-y-5">
    <div>
        <label for="category_id" class="block text-sm font-medium mb-1.5">Kategori</label>
        <select id="category_id" name="category_id" required class="field">
            <option value="">Pilih kategori</option>
            @foreach ($groupLabels as $type => $label)
                @if (isset($categories[$type]))
                    <optgroup label="{{ $label }}">
                        @foreach ($categories[$type] as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $t?->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </optgroup>
                @endif
            @endforeach
        </select>
    </div>

    <div>
        <label for="title" class="block text-sm font-medium mb-1.5">Judul</label>
        <input id="title" type="text" name="title" value="{{ old('title', $t?->title) }}" required maxlength="100"
               class="field" placeholder="Contoh: Makan siang">
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="amount" class="block text-sm font-medium mb-1.5">Nominal (Rp)</label>
            <input id="amount" type="number" name="amount" value="{{ old('amount', $t?->amount) }}" required min="1"
                   class="field" placeholder="25000">
        </div>
        <div>
            <label for="transaction_date" class="block text-sm font-medium mb-1.5">Tanggal</label>
            <input id="transaction_date" type="date" name="transaction_date"
                   value="{{ old('transaction_date', $t?->transaction_date?->toDateString() ?? now()->toDateString()) }}" required
                   class="field">
        </div>
    </div>

    <div>
        <label for="note" class="block text-sm font-medium mb-1.5">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
        <input id="note" type="text" name="note" value="{{ old('note', $t?->note) }}" maxlength="255" class="field">
    </div>

    <div class="flex gap-2 pt-1">
        <button type="submit" class="btn btn-primary">Simpan transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-light !bg-gray-100 hover:!bg-gray-200">Batal</a>
    </div>
</div>
