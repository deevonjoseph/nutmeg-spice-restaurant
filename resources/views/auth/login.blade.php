@extends('layouts.app', ['title' => 'Sign in'])

@section('content')
@php
    // Which form was submitted? Laravel flashes the value of `_form`, so a
    // failed registration reopens with its own errors and a failed sign-in
    // does not paint the other form red. Anything else is a fresh visit.
    $submitted = old('_form') === 'register' ? 'register' : 'login';
    $focusRegister = $submitted === 'register' || request()->routeIs('register');
    $focusLogin = ! $focusRegister && $submitted === 'login';
@endphp

<section class="auth-screen">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-75">
            <div class="col-12 col-lg-10 col-xl-9">

                <div class="card auth-card auth-card--wide shadow-sm">
                    <div class="card-body p-4 p-sm-5">
                        <p class="eyebrow">Members</p>
                        <h1 class="display-title">Welcome to Nutmeg &amp; Spice</h1>
                        <p class="lead-text">
                            The kitchen doors open after you sign in. Use your own account, or
                            borrow one of the demo logins below.
                        </p>

                        <div class="row g-4 g-lg-5 mt-1">

                            {{-- Sign in --}}
                            <div class="col-12 col-lg-6">
                                <h2 class="auth-heading">Sign in</h2>

                                <form method="POST" action="{{ route('login.attempt') }}" novalidate data-validate>
                                    @csrf
                                    <input type="hidden" name="_form" value="login">

                                    <div class="mb-3">
                                        <label class="form-label" for="signin_email">Email address</label>
                                        <input type="email" name="email" id="signin_email"
                                               value="{{ $submitted === 'login' ? old('email') : '' }}"
                                               class="form-control {{ $submitted === 'login' && $errors->has('email') ? 'is-invalid' : '' }}"
                                               autocomplete="username" required
                                               @if ($focusLogin) autofocus @endif
                                               @if ($submitted === 'login' && $errors->has('email')) aria-describedby="signin_emailError" @endif>
                                        @if ($submitted === 'login')
                                            @error('email')
                                                <div class="invalid-feedback" id="signin_emailError">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="signin_password">Password</label>
                                        <input type="password" name="password" id="signin_password"
                                               class="form-control {{ $submitted === 'login' && $errors->has('password') ? 'is-invalid' : '' }}"
                                               autocomplete="current-password" required minlength="3"
                                               @if ($submitted === 'login' && $errors->has('password')) aria-describedby="signin_passwordError" @endif>
                                        @if ($submitted === 'login')
                                            @error('password')
                                                <div class="invalid-feedback" id="signin_passwordError">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                        <label class="form-check-label" for="remember">
                                            Keep me signed in on this computer
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-spice w-100">Sign in</button>
                                </form>
                            </div>

                            {{-- Create an account --}}
                            <div class="col-12 col-lg-6 auth-col--create" id="create-account">
                                <h2 class="auth-heading">Create an account</h2>
                                <p class="auth-hint">
                                    Use your own email address and a password you choose. You will be
                                    signed in straight away.
                                </p>

                                <form method="POST" action="{{ route('register.store') }}"
                                      novalidate data-validate data-password-match>
                                    @csrf
                                    <input type="hidden" name="_form" value="register">

                                    <div class="mb-3">
                                        <label class="form-label" for="register_name">Your name</label>
                                        <input type="text" name="name" id="register_name"
                                               value="{{ $submitted === 'register' ? old('name') : '' }}"
                                               class="form-control {{ $submitted === 'register' && $errors->has('name') ? 'is-invalid' : '' }}"
                                               autocomplete="name" required minlength="2" maxlength="80"
                                               @if ($focusRegister) autofocus @endif
                                               @if ($submitted === 'register' && $errors->has('name')) aria-describedby="register_nameError" @endif>
                                        @if ($submitted === 'register')
                                            @error('name')
                                                <div class="invalid-feedback" id="register_nameError">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="register_email">Email address</label>
                                        <input type="email" name="email" id="register_email"
                                               value="{{ $submitted === 'register' ? old('email') : '' }}"
                                               class="form-control {{ $submitted === 'register' && $errors->has('email') ? 'is-invalid' : '' }}"
                                               autocomplete="email" required
                                               @if ($submitted === 'register' && $errors->has('email')) aria-describedby="register_emailError" @endif>
                                        @if ($submitted === 'register')
                                            @error('email')
                                                <div class="invalid-feedback" id="register_emailError">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="register_password">Password</label>
                                        <input type="password" name="password" id="register_password"
                                               class="form-control {{ $submitted === 'register' && $errors->has('password') ? 'is-invalid' : '' }}"
                                               autocomplete="new-password" required minlength="8"
                                               aria-describedby="register_passwordHelp{{ $submitted === 'register' && $errors->has('password') ? ' register_passwordError' : '' }}">
                                        <div class="form-text" id="register_passwordHelp">
                                            At least 8 characters, including a letter and a number.
                                        </div>
                                        @if ($submitted === 'register')
                                            @error('password')
                                                <div class="invalid-feedback" id="register_passwordError">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label" for="register_password_confirmation">Confirm password</label>
                                        <input type="password" name="password_confirmation" id="register_password_confirmation"
                                               class="form-control" autocomplete="new-password" required minlength="8">
                                    </div>

                                    <button type="submit" class="btn btn-spice w-100">Create account</button>
                                </form>
                            </div>

                        </div>

                        <aside class="demo-note" aria-label="Demo login details">
                            <strong>Demo accounts</strong>
                            <dl>
                                <dt>Owner</dt>
                                <dd><code>admin@nutmegspice.test</code> · <code>123</code></dd>
                                <dt>Staff</dt>
                                <dd><code>staff@nutmegspice.gd</code> · <code>123</code></dd>
                                <dt>Member</dt>
                                <dd><code>member@nutmegspice.test</code> · <code>123</code></dd>
                            </dl>
                            <p class="demo-note__hint">
                                A work address at <code>@nutmegspice.gd</code> signs in to the
                                service board; everyone else lands on the public site.
                            </p>
                        </aside>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection