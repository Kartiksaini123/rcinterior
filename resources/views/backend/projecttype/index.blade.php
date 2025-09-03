@extends('backend.layouts.app')
@section('title', 'Website Settings')
@section('content')
<div class="container mt-4">
    <h3>Project Types</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.projecttype.create') }}" class="btn btn-primary mb-3">+ Add New</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Project Type Name</th>
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($types as $type)
                <tr>
                    <td>{{ $type->name }}</td>
                    <td>
                        <a href="{{ route('admin.projecttype.edit', $type->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.projecttype.destroy', $type->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">
                                    Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">No Project Types found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
<style>
 .fl-wrapper[data-position$="-right"] {
    top: 0px !important; /* move it down */
    right: 20px !important; /* keep right aligned */
    z-index: 2050 !important; /* above header */
}

</style>