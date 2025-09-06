@extends('welcome')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Pesanan</h2>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="customer_name" class="form-label">Nama Pelanggan</label>
            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $order->customer_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="table_number" class="form-label">Nomor Meja</label>
            <input type="number" name="table_number" class="form-control" value="{{ old('table_number', $order->table_number) }}" min="1" required>
        </div>

        <hr>
        <h5>Daftar Menu</h5>

        <div id="items">
            @php
                $items = old('items', $order->orderItems->map(fn($i) => ['menu_id' => $i->menu_id, 'quantity' => $i->quantity])->toArray());
            @endphp

            @foreach($items as $i => $item)
            <div class="row mb-3 item-row">
                <div class="col-md-6">
                    <select name="items[{{ $i }}][menu_id]" class="form-select" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" {{ $menu->id == $item['menu_id'] ? 'selected' : '' }}>
                                {{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[{{ $i }}][quantity]" class="form-control" min="1" value="{{ $item['quantity'] }}" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger w-100 remove-item">Hapus</button>
                </div>
            </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-outline-secondary mb-3" id="add-item">+ Tambah Item</button>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<template id="item-template">
    <div class="row mb-3 item-row">
        <div class="col-md-6">
            <select name="items[__INDEX__][menu_id]" class="form-select" required>
                <option value="">-- Pilih Menu --</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->id }}">{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="items[__INDEX__][quantity]" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-danger w-100 remove-item">Hapus</button>
        </div>
    </div>
</template>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.getElementById('items');
        const addBtn = document.getElementById('add-item');
        const template = document.getElementById('item-template').innerHTML;
        let index = items.querySelectorAll('.item-row').length;

        addBtn.addEventListener('click', () => {
            const html = template.replace(/__INDEX__/g, index);
            items.insertAdjacentHTML('beforeend', html);
            index++;
        });

        items.addEventListener('click', e => {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-row').remove();
            }
        });
    });
</script>
@endpush
@endsection
