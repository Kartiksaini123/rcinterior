@extends('backend.layouts.app')

@section('title', 'Website Settings')

@section('content')
    <h1>Website Settings</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.website-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

       <div class="form-group">
    <label for="logo">Logo</label>
            @if(!empty($settings['logo']))
                <div class="mb-2">
                   <img src="{{ asset('logos/' . $settings->logo) }}" alt="Logo" style="height: 50px">
                </div>
            @endif
            <input type="file" name="logo" id="logo" class="form-control">
        </div>

        <div class="form-group">
            <label for="email1">Primary Email</label>
            <input type="email" name="email1" id="email1" value="{{ old('email1', $settings['email1'] ?? '') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email2">Secondary Email</label>
            <input type="email" name="email2" id="email2" value="{{ old('email2', $settings['email2'] ?? '') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="phone1">Primary Phone</label>
            <input type="text" name="phone1" id="phone1" value="{{ old('phone1', $settings['phone1'] ?? '') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="phone2">Secondary Phone</label>
            <input type="text" name="phone2" id="phone2" value="{{ old('phone2', $settings['phone2'] ?? '') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" rows="3" class="form-control" required>{{ old('address', $settings['address'] ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="registration_number">Registration Number</label>
            <input type="text" name="registration_number" id="registration_number" value="{{ old('registration_number', $settings['registration_number'] ?? '') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="footer_text">Footer Text</label>
            <textarea name="footer_text" id="footer_text" rows="3" class="form-control">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Save </button>
    </form>
@endsection
<style>
 .fl-wrapper[data-position$="-right"] {
    top: 0px !important; /* move it down */
    right: 20px !important; /* keep right aligned */
    z-index: 2050 !important; /* above header */
}

</style>