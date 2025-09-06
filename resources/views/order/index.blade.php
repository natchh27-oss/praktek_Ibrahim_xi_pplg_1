@extends('welcome')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Pesanan</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $order->customer_name }}</strong> &mdash; Meja {{ $order->table_number }}
            </div>
            <div>
                <span class="badge bg-primary fs-6">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th style="width: 80px;">Jumlah</th>
                        <th style="width: 120px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>
                            {{ $item->menu->name }} <br>
                            <small class="text-muted">Kategori: {{ ucfirst($item->menu->category) }}</small>
                        </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">Struk</a>
            <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
    @empty
        <div class="alert alert-info">Belum ada pesanan saat ini.</div>
    @endforelse
</div>
@endsection
