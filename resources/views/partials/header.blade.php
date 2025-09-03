 <!-- Header -->
    <div class="header d-flex justify-content-between align-items-center mb-3">

        <!-- Left side: Logo + Company Info -->
        <div class="d-flex align-items-center">
            <!-- Logo -->
            @if(!empty($settings->logo))
                <img src="{{ asset('logos/' . $settings->logo) }}" alt="Logo" style="height:60px; width:auto; margin-right:8px;">
            @else
                <img src="{{ asset('logos/default-logo.png') }}" alt="Default Logo" style="height:60px; width:auto; margin-right:8px;">
            @endif

            <!-- Company Info -->
            <div>
                <h2 class="mb-0">{{ $settings->company_name ?? 'RC INTERIOR' }}</h2>
                <p class="mb-0">Registration No: {{ $settings->registration_number  }}</p>
            </div>
        </div>

        <!-- Right side: Contact Info -->
        <div class="text-end">
            <p><b>📞 {{ $settings->phone1 }}</b></p>
            <p>📍 {{ $settings->address  }}</p>
        </div>
    </div>