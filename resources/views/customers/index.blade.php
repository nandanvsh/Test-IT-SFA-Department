<!DOCTYPE html>
<html>
<head>
    <title>Daftar Customer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h1>Daftar Customer</h1>

<!-- Form tambah customer -->
<h4>Tambah Customer</h4>
<form action="{{ route('customers.store') }}" method="POST" class="mb-4">
    @csrf
    <input type="text" name="CustID" placeholder="ID Customer" class="form-control mb-2" required>
    <input type="text" name="Name" placeholder="Nama" class="form-control mb-2" required>
    <input type="text" name="Address" placeholder="Alamat" class="form-control mb-2">
    <input type="text" name="PhoneNo" placeholder="Telepon" class="form-control mb-2">
    <button type="submit" class="btn btn-primary">Tambah Customer</button>
</form>

<!-- Tabel daftar customer -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->CustID }}</td>
            <td>{{ $customer->Name }}</td>
            <td>{{ $customer->Address }}</td>
            <td>{{ $customer->PhoneNo }}</td>
            <td>
                <!-- Hapus customer -->
                <form action="{{ route('customers.destroy', $customer->CustID) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus customer ini?')" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
