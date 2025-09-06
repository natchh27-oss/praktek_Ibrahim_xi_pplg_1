@extends('welcome')

@section('content')
<div class="container my-4">
    <h1 class="mb-4">Struk Pesanan</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4>Recoll Coffee</h4>
            <small>Meja: {{ $order->table_number }}</small>
        </div>
        <div class="card-body">
            <p><strong>Nama Pelanggan:</strong> {{ $order->customer_name }}</p>
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th class="text-center" style="width: 80px;">Jumlah</th>
                        <th class="text-end" style="width: 120px;">Harga</th>
                        <th class="text-end" style="width: 120px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->menu->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->menu->price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <a href="{{ route('orders.print', $order) }}" class="btn btn-sm btn-outline-primary" target="_blank">
    Cetak Struk
</a>

        <div class="card-footer text-center">
            <small>Terima kasih sudah berkunjung di Recoll Coffee ☕</small>
        </div>
    </div>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar Pesanan</a>
</div>
@endsection
