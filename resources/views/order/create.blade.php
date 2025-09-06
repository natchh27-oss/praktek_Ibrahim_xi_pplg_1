@extends('welcome')

@section('content')
<div class="container">
    <h1>Buat Pesanan</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nomor Meja</label>
            <input type="number" name="table_number" class="form-control" required>
        </div>

        <h5>Pesan Menu:</h5>
            @if($errors->has('quantities'))
                <div class="alert alert-danger">
                {{ $errors->first('quantities') }}
                </div>
            @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $menu)
                <tr>
                    <td>
                        {{ $menu->name }}
                        <input type="hidden" name="menu_ids[]" value="{{ $menu->id }}">
                    </td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td><input type="number" name="quantities[]" class="form-control" min="0" value="0"></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">Kirim Pesanan</button>
        <button type="reset" class="btn btn-secondary">🔄 Reset </button>
    </form>
</div>
@endsection
