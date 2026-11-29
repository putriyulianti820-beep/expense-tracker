@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('header')
    <h1 class="text-3xl sm:text-5xl font-medium tracking-tight">Edit <span class="text-gray-400">Transaksi</span></h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="card max-w-xl !p-6">
        @csrf
        @method('PUT')
        @include('transactions._form')
    </form>
@endsection
