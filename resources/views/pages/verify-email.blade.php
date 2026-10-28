@extends('layouts.layout3')
@section('title', 'Verify Your Email || Courtice Home Healthcare')

@section('content')
    <x-strickyHeader />

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4" style="background: #fff; padding: 40px;">
                    <div class="text-center mb-4">
                        <div style="font-size: 48px; color: #D4581A; margin-bottom: 10px;"><i class="fa fa-envelope"></i></div>
                        <h2 style="color: #0D2137; font-weight: 600; margin-bottom: 10px;">Verify Your Email</h2>
                        <p style="color: #666; font-size: 15px;">
                            We've sent a verification link to
                            <strong>{{ session('verify_email', 'your email address') }}</strong>.
                            Please click the link in that email to activate your account. The link expires in 24 hours.
                        </p>
                        <p style="color: #666; font-size: 13px;">Can't find it? Check your spam or promotions folder.</p>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success mb-3" style="border-radius: 10px;">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger mb-3" style="border-radius: 10px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('verification.resend') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" style="display: block; margin-bottom: 8px; color: #0D2137; font-weight: 500;">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" required value="{{ old('email', session('verify_email')) }}" style="border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; font-size: 14px;">
                        </div>

                        <button type="submit" class="btn btn-primary w-100" style="background: #0D2137; border: none; border-radius: 10px; padding: 12px; font-weight: 600; color: white; font-size: 16px;">
                            Resend Verification Email
                        </button>

                        <p class="text-center mt-3" style="color: #666; font-size: 14px;">
                            Already verified? <a href="{{ route('login') }}" style="color: #D4581A; text-decoration: none; font-weight: 600;">Log In</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-footerThree />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection