@extends('welcome')

@section('content')
<div class="container">
    <h1 class="mb-4">Buat Pesanan</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        {{-- Nama Pelanggan --}}
        <div class="mb-3">
            <label for="customer_name" class="form-label">Nama Pelanggan</label>
            <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
        </div>

        {{-- Nomor Meja --}}
        <div class="mb-3">
            <label for="table_number" class="form-label">Nomor Meja</label>
            <input type="number" name="table_number" id="table_number" class="form-control" value="{{ old('table_number') }}" min="1" required>
        </div>

        {{-- Tabel Menu --}}
        <h5 class="mt-4">Pesan Menu:</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $index => $menu)
                <tr>
                    <td>
                        {{ $menu->name }}
                        <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}">
                    </td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td>
                        <input
                            type="number"
                            name="items[{{ $index }}][quantity]"
                            class="form-control"
                            min="0"
                            value="{{ old("items.$index.quantity", 0) }}"
                        >
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Info total harga (statis karena tanpa JS) --}}
        <div class="mt-3">
            <h5>Total Harga: <em>Hitung total akan dilakukan setelah submit.</em></h5>
        </div>

        {{-- Tombol --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-success">✅ Kirim Pesanan</button>
            <button type="reset" class="btn btn-secondary">🔄 Reset</button>
        </div>
    </form>
</div>
@endsection
