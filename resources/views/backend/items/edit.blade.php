@extends('backend.layouts.app')
@section('title', 'Website Settings')

@section('title', 'Edit Item')

@section('content')
<div class="container">
    <h1>Edit Item</h1>

    <form action="{{ route('admin.items.update', $item->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
<style>
 .fl-wrapper[data-position$="-right"] {
    top: 0px !important; /* move it down */
    right: 20px !important; /* keep right aligned */
    z-index: 2050 !important; /* above header */
}

</style>