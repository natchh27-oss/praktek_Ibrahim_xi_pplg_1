@extends('welcome')

@section('content')

<div class="container">
    <h1 class="mb-4">Menu Details</h1>

    <div class="card">
        <div class="card-header">
            <h3>{{ $menu->name }}</h3>
        </div>
        <div class="card-body">
            <p><strong>Category:</strong> {{ ucfirst($menu->category) }}</p>
            <p><strong>Price:</strong> Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
            <p><strong>Description:</strong></p>
            <p>{{ $menu->description }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('menus.edit', $menu) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure want to delete this menu?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>

@endsection
