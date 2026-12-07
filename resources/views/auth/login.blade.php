@extends('layouts.app', ['title' => 'Sign in'])

@section('content')
<section class="auth-screen">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-75">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6">

                <div class="card auth-card shadow-sm">
                    <div class="card-body p-4 p-sm-5">
                        <p class="eyebrow">Members</p>
                        <h1 class="display-title">Sign in</h1>
                        <p class="lead-text">
                            The kitchen doors open after you sign in. Use the demo
                            details below, or create your own account.
                        </p>

                        <form method="POST" action="{{ route('login.attempt') }}" novalidate data-validate>
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="email">Email address</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       autocomplete="username" required autofocus
                                       aria-describedby="emailError">
                                @error('email')
                                    <div class="invalid-feedback" id="emailError">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="current-password" required
                                       minlength="8" aria-describedby="passwordError">
                                @error('password')
                                    <div class="invalid-feedback" id="passwordError">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label" for="remember">
                                    Keep me signed in on this computer
                                </label>
                            </div>

                            <button type="submit" class="btn btn-spice w-100">Sign in</button>
                        </form>

                        <p class="auth-switch">
                            No account yet?
                            <a href="{{ route('register') }}">Create one</a>.
                        </p>

                        <aside class="demo-note" aria-label="Demo login details">
                            <strong>Demo accounts</strong>
                            <dl>
                                <dt>Owner</dt>
                                <dd><code>admin@nutmegspice.test</code> · <code>password123</code></dd>
                                <dt>Member</dt>
                                <dd><code>member@nutmegspice.test</code> · <code>password123</code></dd>
                            </dl>
                        </aside>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
