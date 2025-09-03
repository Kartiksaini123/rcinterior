@extends('backend.layouts.app')
@section('title', 'Website Settings')

@section('content')
<div class="container mt-4">
    <h3>Add Project Type</h3>

    <form action="{{ route('admin.projecttype.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Project Type Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('admin.projecttype.index') }}" class="btn btn-secondary">Back</a>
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