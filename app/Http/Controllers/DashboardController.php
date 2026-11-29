<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month');
        if (! is_string($month) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }

        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth();

        // Ringkasan bulan terpilih
        $income = Transaction::forMonth($month)->ofType('income')->sum('amount');
        $expense = Transaction::forMonth($month)->ofType('expense')->sum('amount');

        // Pengeluaran per kategori (untuk daftar "Kategori Teratas")
        $expenseByCategory = Transaction::forMonth($month)
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->where('categories.type', 'expense')
            ->selectRaw('categories.name as name, SUM(transactions.amount) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $recent = Transaction::with('category')
            ->forMonth($month)
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        // Tren saldo kumulatif per hari dalam bulan terpilih
        $isCurrentMonth = $start->format('Y-m') === now()->format('Y-m');
        $lastDay = $isCurrentMonth ? now()->day : $start->daysInMonth;

        $net = array_fill(1, $start->daysInMonth, 0);
        $monthTx = Transaction::with('category:id,type')
            ->forMonth($month)
            ->get(['id', 'category_id', 'amount', 'transaction_date']);

        foreach ($monthTx as $t) {
            $net[$t->transaction_date->day] += $t->category->type === 'income' ? $t->amount : -$t->amount;
        }

        $trendLabels = [];
        $trend = [];
        $running = 0;
        for ($d = 1; $d <= $lastDay; $d++) {
            $running += $net[$d];
            $trendLabels[] = $d;
            $trend[] = $running;
        }

        // Pemasukan & pengeluaran per bulan dalam setahun (untuk grafik batang)
        $yearStart = $start->copy()->startOfYear();
        $yearExpense = array_fill(0, 12, 0);
        $yearIncome = array_fill(0, 12, 0);

        $yearTx = Transaction::with('category:id,type')
            ->whereBetween('transaction_date', [$yearStart, $yearStart->copy()->endOfYear()])
            ->get(['id', 'category_id', 'amount', 'transaction_date']);

        foreach ($yearTx as $t) {
            $i = $t->transaction_date->month - 1;
            if ($t->category->type === 'income') {
                $yearIncome[$i] += $t->amount;
            } else {
                $yearExpense[$i] += $t->amount;
            }
        }

        return view('dashboard', [
            'month' => $month,
            'monthLabel' => $start->translatedFormat('F Y'),
            'year' => $start->year,
            'activeMonthIndex' => $start->month - 1,
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
            'spendRatio' => $income > 0 ? (int) round($expense / $income * 100) : null,
            'avgDaily' => (int) round($expense / max(1, $lastDay)),
            'expenseByCategory' => $expenseByCategory,
            'recent' => $recent,
            'trendLabels' => $trendLabels,
            'trend' => $trend,
            'yearExpense' => $yearExpense,
            'yearIncome' => $yearIncome,
        ]);
    }
}
