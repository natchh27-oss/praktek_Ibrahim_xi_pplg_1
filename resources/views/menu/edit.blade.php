@extends('welcome')
@section('content')

<div class="container">
    <h1 class="mb-4">Add Menu</h1>

    <form action="{{ route('menus.store')}}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name Menu</label>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $menu->name ?? '') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category"
                    class="form-select @error('category') is-invalid @enderror" required>
                <option value="" disabled {{ old('category', $menu->category ?? '') == '' ? 'selected' : '' }}>-- Pilih Kategori --</option>
                <option value="makanan" {{ old('category', $menu->category ?? '') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="minuman" {{ old('category', $menu->category ?? '') == 'minuman' ? 'selected' : '' }}>Minuman</option>
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (Rp)</label>
            <input type="number" id="price" name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', $menu->price ?? '') }}" required min="0" step="1000">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $menu->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success me-2">Save</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Cancel</a>

    </form>
</div>

@endsection
