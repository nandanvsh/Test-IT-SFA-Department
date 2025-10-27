@extends('layouts.app')
@section('content')

<h2>Daftar TTH</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="mb-3">
    <a href="{{ route('tths.create') }}" class="btn btn-primary">➕ Tambah TTH Baru</a>
</div>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode TTH</th>
            <th>Nama Customer</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tths as $tth)
        <tr>
            <td>{{ $tth->TTHNo }}</td>
            <td>{{ $tth->customer->Name ?? '-' }}</td>
            <td>{{ $tth->DocDate }}</td>
            <td>
                <!-- Detail button -->
                {{-- <form action="{{ route('tth-details.update', ['tth_detail' => $d->ID]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    ...
                </form> --}}

                <a href="{{ route('tths.show', $tth->id) }}" class="btn btn-info btn-sm">Detail</a>
                
                <!-- Hapus button -->
                <form action="{{ route('tths.destroy', $tth->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Belum ada data TTH.</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
