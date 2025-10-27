@extends('layouts.app')
@section('content')

<h2>Detail TTH: {{ $tth->TTHNo }}</h2>
<p><strong>Customer:</strong> {{ $tth->customer->Name }}</p>
<p><strong>Tanggal:</strong> {{ $tth->DocDate }}</p>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Jenis Hadiah</th>
            <th>Jumlah</th>
            <th>Unit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tth->details as $d)
        <tr>
            <td>{{ $d->Jenis }}</td>
            <td>{{ $d->Qty }}</td>
            <td>{{ $d->Unit }}</td>
            <td>
                <!-- Edit Form -->
                <form action="{{ route('tth-details.update', $d->ID) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <div class="row g-1">
                        <div class="col-auto">
                            <select name="Jenis" class="form-control form-control-sm">
                                <option value="Emas" {{ strtolower($d->Jenis) == 'emas' ? 'selected' : '' }}>Emas</option>
                                <option value="Voucher" {{ strtolower($d->Jenis) == 'voucher' ? 'selected' : '' }}>Voucher</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <input type="number" name="Qty" class="form-control form-control-sm" value="{{ $d->Qty }}" min="1" required>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                        </div>
                    </div>
                </form>

                <!-- Hapus Detail -->
                <form action="{{ route('tth-details.destroy', $d->ID) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus detail ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('tths.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar TTH</a>

@endsection