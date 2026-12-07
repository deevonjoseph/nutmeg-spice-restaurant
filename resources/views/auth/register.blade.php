@extends('layouts.app', ['title' => 'Create an account'])

@section('content')
<section class="auth-screen">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-75">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6">

                <div class="card auth-card shadow-sm">
                    <div class="card-body p-4 p-sm-5">
                        <p class="eyebrow">Join us</p>
                        <h1 class="display-title">Create an account</h1>
                        <p class="lead-text">
                            An account lets you sign in and send messages to the kitchen.
                            We only keep your name and email address.
                        </p>

                        <form method="POST" action="{{ route('register.store') }}" novalidate data-validate>
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="name">Your name</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       autocomplete="name" required minlength="2" maxlength="80"
                                       aria-describedby="nameError">
                                @error('name')
                                    <div class="invalid-feedback" id="nameError">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="email">Email address</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       autocomplete="email" required aria-describedby="emailError">
                                @error('email')
                                    <div class="invalid-feedback" id="emailError">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="new-password" required minlength="8"
                                       aria-describedby="passwordHelp passwordError">
                                <div class="form-text" id="passwordHelp">
                                    At least 8 characters, including a letter and a number.
                                </div>
                                @error('password')
                                    <div class="invalid-feedback" id="passwordError">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">Confirm password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control" autocomplete="new-password" required minlength="8">
                            </div>

                            <button type="submit" class="btn btn-spice w-100">Create account</button>
                        </form>

                        <p class="auth-switch">
                            Already registered?
                            <a href="{{ route('login') }}">Sign in</a>.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
