<?php

namespace App\Http\Controllers;

use App\Models\User;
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
            'password' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            // Keep the marker that tells the shared page which form failed, so
            // the error appears under Sign in and never under Create account.
            return back()
                ->withErrors(['email' => 'That email and password do not match an account.'])
                ->withInput(['_form' => 'login', 'email' => $credentials['email']]);
        }

        $request->session()->regenerate();

        // People who work in the restaurant land on their own screen: the
        // owner on the dashboard, a colleague on the service board. A diner
        // still goes to the page they were trying to reach before signing in.
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('status', 'Welcome back.');
        }

        if ($user->isStaff()) {
            return redirect()->route('staff.dashboard')
                ->with('status', 'Welcome back, '.$user->name.'. Here is today\'s service.');
        }

        // Send the visitor to the page they asked for before being asked to
        // sign in, otherwise to the home page.
        return redirect()->intended('/')->with('status', 'Welcome back.');
    }

    /**
     * Show the registration page.
     *
     * Signing in and signing up share one page: the login view carries both
     * forms, so a visitor can use their own email and password without
     * hunting for a separate screen. This route still exists so the navbar
     * link and the documented URL keep working.
     */
    public function createRegistration(): View
    {
        return view('auth.login');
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

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::roleForEmail($data['email']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isStaff()) {
            return redirect()->route('staff.dashboard')
                ->with('status', 'Your staff account is ready. Welcome to the service board.');
        }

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
