@extends('backend.layouts.app')
@section('title', 'Website Settings')

@section('title', 'Add Item')

@section('content')
<div class="container">
    <h1>Add Item</h1>

    <form action="{{ route('admin.items.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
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