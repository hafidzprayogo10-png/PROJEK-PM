@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Dashboard Kasir</h2>
            <p class="text-muted">Selamat datang di sistem kasir</p>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <a href="/pelanggan" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Pelanggan</h5>
                        <p class="text-muted">Kelola data pelanggan</p>
                        <span class="btn btn-primary btn-sm">Buka</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/produk" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Produk</h5>
                        <p class="text-muted">Kelola data produk</p>
                        <span class="btn btn-success btn-sm">Buka</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/penjualan/create" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Penjualan</h5>
                        <p class="text-muted">Transaksi penjualan</p>
                        <span class="btn btn-warning btn-sm text-white">Buka</span>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <div class="text-end">
        <form action="/logout" method="post">
            @csrf
            <button class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>

</div>

@endsection