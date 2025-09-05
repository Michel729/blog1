@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3>Categories</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- استخدام route بدلاً من url لتجنب أي خطأ -->
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Category Name:</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter category name" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>

    <table class="table mt-4">
        <thead>
            <tr>
                <th>Name</th>
                <th>Creation</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <!-- تعديل الفورم للحذف باستخدام route -->
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3">No categories found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
