@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<h2>Daftar Pelanggan</h2>

<a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">
    + Tambah Pelanggan
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pelanggans as $pelanggan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pelanggan->NamaPelanggan }}</td>
                <td>{{ $pelanggan->Alamat }}</td>
                <td>{{ $pelanggan->NomorTelepon }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    Data pelanggan belum ada
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection