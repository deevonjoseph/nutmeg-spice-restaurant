<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Signing in, signing up and signing out.
 *
 * Everything that touches credentials lives here so the rules for who may
 * enter the site are in one place.
 */
class AuthController extends Controller
{
    /**
     * Show the login page.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Check the credentials and start a session.
     *
     * The session id is regenerated after a successful attempt so a session
     * fixation attack cannot ride in on the pre-login session.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'That email and password do not match an account.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Send the visitor to the page they asked for before being asked to
        // sign in, otherwise to the home page.
        return redirect()->intended('/')->with('status', 'Welcome back.');
    }

    /**
     * Show the registration page.
     */
    public function createRegistration(): View
    {
        return view('auth.register');
    }

    /**
     * Create the account and sign the new member in immediately.
     *
     * The password rule comes from Laravel's Password object: at least eight
     * characters, with letters and numbers, so a weak password is refused
     * before it ever reaches the hashing step.
     */
    public function storeRegistration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.min' => 'Please enter your name.',
            'email.unique' => 'An account already exists for that address.',
        ]);

        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => \App\Models\User::ROLE_MEMBER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('status', 'Your account is ready. Welcome to Nutmeg & Spice.');
    }

    /**
     * End the session and go back to the login page.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
