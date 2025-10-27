@extends('layouts.app') {{-- sesuaikan dengan layout Anda --}}

@section('content')
<div class="container mt-4">
    <h2>Tambah TTH Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tths.store') }}">
        @csrf

        <div class="mb-3">
            <label for="TTHNo" class="form-label">Nomor TTH</label>
            <input type="text" class="form-control" name="TTHNo" value="{{ old('TTHNo') }}" required>
        </div>

        <div class="mb-3">
            <label for="CustID" class="form-label">Kode Customer (Contoh: CUST-001)</label>
            <input type="text" 
                   class="form-control" 
                   name="CustID" 
                   value="{{ old('CustID') }}" 
                   placeholder="Masukkan Kode Customer" 
                   required>
            @if($errors->has('CustID'))
                <div class="text-danger">{{ $errors->first('CustID') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="datetime-local" class="form-control" name="tanggal" 
                   value="{{ old('tanggal') }}" required>
        </div>

        <h5>Detail Hadiah</h5>
        <div id="details-container">
            <div class="row mb-2 detail-item">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="details[0][TTOTTPNo]" placeholder="No. Voucher/Emas (opsional)">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="details[0][Jenis]" required>
                        <option value="">-- Jenis --</option>
                        <option value="Emas">Emas</option>
                        <option value="Voucher 100rb">Voucher 100rb</option>
                        <option value="Voucher 50rb">Voucher 50rb</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="details[0][Qty]" min="1" placeholder="Jumlah" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-detail">Hapus</button>
                </div>
            </div>
        </div>

        <button type="button" id="add-detail" class="btn btn-sm btn-outline-primary mb-3">+ Tambah Hadiah</button>

        <div class="mt-3">
            <a href="{{ route('tths.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan TTH</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('add-detail').addEventListener('click', function() {
        const container = document.getElementById('detail-container');
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 detail-row';
        newRow.innerHTML = `
            <div class="col-md-5">
                <select class="form-select" name="jenis_hadiah[]" required>
                    <option value="">-- Jenis Hadiah --</option>
                    <option value="Emas">Emas</option>
                    <option value="Voucher 100rb">Voucher 100rb</option>
                    <option value="Voucher 50rb">Voucher 50rb</option>
                    <option value="Emas 1 Gr">Emas 1 Gr</option>
                </select>
            </div>
            <div class="col-md-5">
                <input type="number" class="form-control" name="jumlah[]" min="1" placeholder="Jumlah" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger btn-remove">Hapus</button>
            </div>
        `;
        container.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            if (document.querySelectorAll('.detail-row').length > 1) {
                e.target.closest('.detail-row').remove();
            } else {
                alert('Minimal harus ada 1 hadiah!');
            }
        }
    });
</script>
@endsection