<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month');
        $type = $request->query('type');

        $transactions = Transaction::with('category')
            ->when($month && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month), fn ($q) => $q->forMonth($month))
            ->when(in_array($type, ['income', 'expense'], true), fn ($q) => $q->ofType($type))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions', 'month', 'type'));
    }

    public function create()
    {
        return view('transactions.create', [
            'categories' => Category::orderBy('name')->get()->groupBy('type'),
        ]);
    }

    public function store(Request $request)
    {
        Transaction::create($this->validated($request));

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::orderBy('name')->get()->groupBy('type'),
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->update($this->validated($request));

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required' => 'Judul transaksi wajib diisi.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.integer' => 'Nominal harus berupa angka bulat.',
            'amount.min' => 'Nominal minimal 1.',
            'transaction_date.required' => 'Tanggal wajib diisi.',
        ]);
    }
}
