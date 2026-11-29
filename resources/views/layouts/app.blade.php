<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Catatan Keuangan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: { DEFAULT: '#14864f', dark: '#0d6b3e', soft: '#e4f2ea', mid: '#8fc0a4' } },
                    fontFamily: { sans: ['Outfit', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        :root { --brand: #14864f; --brand-dark: #0d6b3e; }
        .card { background: #fff; border-radius: 1.75rem; padding: 1.25rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: 9999px;
               padding: .6rem 1.25rem; font-size: .875rem; font-weight: 500; transition: background .15s; cursor: pointer; }
        .btn-primary { background: var(--brand); color: #fff; }
        .btn-primary:hover { background: var(--brand-dark); }
        .btn-light { background: #fff; color: #1f2937; }
        .btn-light:hover { background: #f3f4f6; }
        .icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 2.75rem; height: 2.75rem;
                    border-radius: 9999px; background: #f3f4f6; color: #374151; transition: background .15s; }
        .icon-btn:hover { background: #e5e7eb; }
        .field { width: 100%; border-radius: 1rem; border: 1px solid #e5e7eb; background: #fff; padding: .7rem 1rem;
                 font-size: .875rem; outline: none; }
        .field:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(20, 134, 79, .15); }
        .badge { display: inline-flex; align-items: center; border-radius: 9999px; background: #12b76a; color: #fff;
                 font-size: .75rem; font-weight: 500; padding: .2rem .65rem; }
        .th { padding: .75rem 1rem; font-weight: 400; color: #6b7280; font-size: .8rem; text-align: left; }
        a:focus-visible, button:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
    </style>
</head>
<body class="bg-[#dcdce1] text-gray-900 font-sans antialiased">
@php
    $icons = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'transactions' => 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5',
        'categories' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        'plus' => 'M12 4.5v15m7.5-7.5h-15',
    ];
    $nav = [
        ['dashboard', 'Dashboard', 'dashboard', 'dashboard'],
        ['transactions.index', 'Transaksi', 'transactions.*', 'transactions'],
        ['categories.index', 'Kategori', 'categories.*', 'categories'],
    ];
@endphp

<div class="max-w-[1440px] mx-auto p-3 sm:p-6">
    <div class="bg-[#efefef] rounded-[2rem] p-3 sm:p-5">

        {{-- Header pill --}}
        <header class="bg-white rounded-full px-4 sm:px-5 py-3 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 shrink-0">
                <span class="h-10 w-10 rounded-full bg-brand text-white flex items-center justify-center font-bold">C</span>
                <span class="hidden sm:block text-xl font-semibold text-brand-dark">Catatan Keuangan</span>
            </a>

            <nav class="bg-gray-100 rounded-full p-1.5 flex gap-1 text-sm overflow-x-auto">
                @foreach ($nav as [$route, $label, $pattern])
                    <a href="{{ route($route) }}"
                       class="px-4 py-2 rounded-full whitespace-nowrap {{ request()->routeIs($pattern) ? 'bg-white shadow-sm font-medium' : 'text-gray-500 hover:text-gray-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('transactions.create') }}" class="icon-btn shrink-0" title="Tambah transaksi" aria-label="Tambah transaksi">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['plus'] }}"/></svg>
            </a>
        </header>

        <div class="mt-6 flex gap-5">
            {{-- Sidebar ikon --}}
            <aside class="hidden lg:flex flex-col gap-3 shrink-0">
                <div class="bg-white rounded-full p-2 flex flex-col gap-2">
                    @foreach ($nav as [$route, $label, $pattern, $icon])
                        <a href="{{ route($route) }}" title="{{ $label }}" aria-label="{{ $label }}"
                           class="h-11 w-11 rounded-full flex items-center justify-center transition {{ request()->routeIs($pattern) ? 'bg-brand text-white' : 'text-gray-500 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$icon] }}"/></svg>
                        </a>
                    @endforeach
                </div>
                <div class="bg-white rounded-full p-2">
                    <a href="{{ route('transactions.create') }}" title="Tambah transaksi" aria-label="Tambah transaksi"
                       class="h-11 w-11 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['plus'] }}"/></svg>
                    </a>
                </div>
            </aside>

            <main class="flex-1 min-w-0">
                <div class="mb-5">@yield('header')</div>

                @if (session('success'))
                    <div class="mb-4 rounded-2xl bg-brand-soft text-brand-dark px-5 py-3 text-sm">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-2xl bg-red-50 text-red-700 px-5 py-3 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
