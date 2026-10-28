@extends('layouts.layout3')
@section('title', 'Forgot Password || Courtice Home Healthcare')

@section('content')
    <x-strickyHeader />

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4" style="background: #fff; padding: 40px;">
                    <div class="text-center mb-4">
                        <h2 style="color: #0D2137; font-weight: 600; margin-bottom: 10px;">Forgot Password?</h2>
                        <p style="color: #666; font-size: 14px;">Enter your email and we'll send you a link to set a new password.</p>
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

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" style="display: block; margin-bottom: 8px; color: #0D2137; font-weight: 500;">Email Address <span style="color: red;">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email..." required value="{{ old('email') }}" style="border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; font-size: 14px;">
                        </div>

                        <button type="submit" class="btn btn-primary w-100" style="background: #0D2137; border: none; border-radius: 10px; padding: 12px; font-weight: 600; color: white; font-size: 16px;">
                            Send Reset Link
                        </button>

                        <p class="text-center mt-3" style="color: #666; font-size: 14px;">
                            <a href="{{ route('login') }}" style="color: #D4581A; text-decoration: none; font-weight: 600;">Back to Login</a>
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