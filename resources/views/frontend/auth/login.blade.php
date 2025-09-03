@extends('frontend.layouts.app')

@section('title', app_name() . ' | Login')

@section('content')
<div class="login-wrapper">
    <div class="row justify-content-center align-items-center w-100">
        <div class="col col-sm-8 align-self-center">
            <div class="card">
                <div class="card-header">
                    <strong>
                       Welcome To RC Interior
                    </strong>
                </div><!--card-header-->

                <div class="card-body">
                   <form method="POST" action="{{ route('frontend.auth.login') }}">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                   <label for="email">Email</label>

                                   <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control"
                                        placeholder="Enter your email"
                                        maxlength="191"
                                        required
                                    >
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                  <label for="password">Password</label>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control"
                                        placeholder="Enter your password"
                                        required
                                    >

                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <div class="form-check">
                                       <input type="checkbox" name="remember" id="remember" value="1" checked class="form-check-input">
                                       <label class="form-check-label" for="remember">
                                            Remember Me
                                        </label>
                                    </div>
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        @if(config('access.captcha.login'))
                            <div class="row">
                                <div class="col">
                                    @captcha
                                    <input type="hidden" name="captcha_status" value="true" />
                                </div><!--col-->
                            </div><!--row-->
                        @endif

                        <div class="row">
                            <div class="col">
                                <div class="form-group clearfix">
                                   <button type="submit" class="btn btn-primary">
                                        Login
                                    </button>
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group text-right">
                                    @php
                                        $passwordResetRouteExists = Route::has('frontend.auth.password.reset');
                                    @endphp

                                    @if ($passwordResetRouteExists)
                                        <a href="{{ route('frontend.auth.password.request') }}">Forgot Your Password?</a>
                                    @else
                                        <a href="{{ url('password/reset') }}">Forgot Your Password?</a>
                                    @endif
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->
                   </form>

                    <div class="row">
                        <div class="col">
                            <div class="text-center">
                                @include('frontend.auth.includes.socialite')
                            </div>
                        </div><!--col-->
                    </div><!--row-->
                </div><!--card body-->
            </div><!--card-->
        </div><!-- col-md-8 -->
    </div>
</div><!-- row -->
@endsection

@push('after-scripts')
    @if(config('access.captcha.login'))
        @captchaScripts
    @endif
@endpush


@push('after-styles')
<style>
    /* Full-page center using grid */
.login-wrapper {
    height: 100vh;
    display: grid;
    place-items: center;
    background-color: #f4f7fa;
    /* padding: 20px; */
    box-sizing: border-box;

}

  

.card {
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    padding: 30px ;
    background-color: #ffffff;
}

.card-header {
    background-color: #4A90E2; /* nice blue */
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
    border-radius: 12px 12px 0 0;
    padding: 20px 30px;
    text-align: center;
}

/* Form inputs */
.form-control {
    border: 1.5px solid #ddd;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    border-color: #4A90E2;
    box-shadow: 0 0 8px rgba(74, 144, 226, 0.5);
    outline: none;
}

/* Labels */
label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    display: inline-block;
}

/* Checkbox */
.form-check-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.form-check-label {
    font-size: 0.95rem;
    cursor: pointer;
}

/* Submit button */
.btn-primary {
    background-color: #4A90E2;
    border: none;
    border-radius: 8px;
    padding: 12px 25px;
    font-size: 1.1rem;
    font-weight: 700;
    transition: background-color 0.3s ease;
    width: 100%;
}

.btn-primary:hover,
.btn-primary:focus {
    background-color: #357ABD;
    outline: none;
}

/* Forgot password link */
.form-group.text-right a {
    font-size: 0.9rem;
    color: #4A90E2;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.form-group.text-right a:hover {
    color: #357ABD;
    text-decoration: underline;
}

/* Responsive tweaks */
@media (max-width: 576px) {
    .card {
        padding: 20px;
    }
    
    .card-header {
        font-size: 1.25rem;
        padding: 15px 20px;
    }
}

</style>
@endpush

