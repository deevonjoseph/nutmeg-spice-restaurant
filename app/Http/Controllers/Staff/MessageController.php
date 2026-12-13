<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * The contact inbox as the floor uses it.
 *
 * Two independent flags: "read" tells the next shift that somebody has seen
 * the note, and "replied" tells them a reply has gone out. Neither changes a
 * word of what the visitor wrote, and deleting a message stays with the owner.
 */
class MessageController extends Controller
{
    public function index(): View
    {
        return view('staff.messages.index', [
            'messages' => Message::latestFirst()->paginate(10),
            'unread' => Message::where('is_read', false)->count(),
            'unreplied' => Message::where('is_replied', false)->count(),
        ]);
    }

    /**
     * Flip the read flag so the badge stays honest.
     */
    public function toggleRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with('status', 'Message from '.$message->name.' marked as '.($message->is_read ? 'read' : 'unread').'.');
    }

    /**
     * Flip the replied flag once an answer has gone out.
     */
    public function toggleReplied(Message $message): RedirectResponse
    {
        $message->update(['is_replied' => ! $message->is_replied]);

        return back()->with('status', 'Message from '.$message->name.' marked as '.($message->is_replied ? 'replied' : 'waiting for a reply').'.');
    }
}
