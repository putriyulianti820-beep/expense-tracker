@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('header')
    <h1 class="text-3xl sm:text-5xl font-medium tracking-tight">Tambah <span class="text-gray-400">Transaksi</span></h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('transactions.store') }}" class="card max-w-xl !p-6">
        @csrf
        @include('transactions._form')
    </form>
@endsection
