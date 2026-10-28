@extends('layouts.layout3')
@section('title', 'Reset Password || Courtice Home Healthcare')

@section('content')
    <x-strickyHeader />

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4" style="background: #fff; padding: 40px;">
                    <div class="text-center mb-4">
                        <h2 style="color: #0D2137; font-weight: 600; margin-bottom: 10px;">Set a New Password</h2>
                        <p style="color: #666; font-size: 14px;">Choose a new password for your account (at least 8 characters).</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mb-3" style="border-radius: 10px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" style="display: block; margin-bottom: 8px; color: #0D2137; font-weight: 500;">Email Address <span style="color: red;">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required value="{{ old('email', $email) }}" style="border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; font-size: 14px;">
                        </div>

                        <div class="mb-3">
                            <label for="password" style="display: block; margin-bottom: 8px; color: #0D2137; font-weight: 500;">New Password <span style="color: red;">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password..." required minlength="8" style="border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; font-size: 14px;">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" style="display: block; margin-bottom: 8px; color: #0D2137; font-weight: 500;">Confirm New Password <span style="color: red;">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter new password..." required minlength="8" style="border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; font-size: 14px;">
                        </div>

                        <button type="submit" class="btn btn-primary w-100" style="background: #0D2137; border: none; border-radius: 10px; padding: 12px; font-weight: 600; color: white; font-size: 16px;">
                            Reset Password
                        </button>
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