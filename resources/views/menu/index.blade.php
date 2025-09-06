@extends('welcome')

@section('content')

<div class="container">
    <h1 class="mb-4">Menu List</h1>

    <a href="{{ route('menus.create') }}" class="btn btn-primary mb-3">Add Menu</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-borderd">
            <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 5%;">No</th>
                    <th scope="col">Name Menu</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price</th>
                    <th scope="col">Description</th>
                    <th scope="col" style="width: 20%;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $index => $menu)
                    <tr>
                        <th scope="row">{{ $index + 1 }}</th>
                        <td>{{ $menu->name }}</td>
                        <td>{{ ucfirst($menu->category) }}</td>
                        <td>{{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>{{ $menu->description }}</td>
                        <td>
                            <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-outline-info me-2">Show</a>
                            <a href="{{ route('menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure want to delete?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($menus->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center text-muted">No menu available.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection
