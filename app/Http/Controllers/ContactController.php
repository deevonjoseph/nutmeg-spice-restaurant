<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The contact form.
 *
 * The page is the form; the POST writes the message to the `messages` table
 * where the owner reads it in the dashboard. Nothing is emailed, so the site
 * works without a mail server.
 */
class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function create(): View
    {
        return view('pages.contact', [
            // The visitor's details are filled in when they are signed in,
            // which saves typing and keeps the address on file correct.
            'name' => auth()->user()?->name ?? '',
            'email' => auth()->user()?->email ?? '',
        ]);
    }

    /**
     * Validate the message and store it.
     *
     * Every field is validated before it touches the query, and Eloquent
     * binds the values as parameters, so no part of the message can be read
     * as SQL. The visitor is sent back with a confirmation rather than a
     * page of their own input.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:120'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'body.min' => 'Please write at least a few words so we can help.',
        ]);

        Message::create($data);

        // The Ajax submission in js/app.js asks for JSON and gets the
        // confirmation straight back; a plain form post is redirected to the
        // contact page with the same message.
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'Thank you. Your message is in the kitchen inbox.',
            ]);
        }

        return redirect()->route('contact')->with(
            'status',
            'Thank you, '.$data['name'].'. Your message has been sent to the kitchen.',
        );
    }
}
