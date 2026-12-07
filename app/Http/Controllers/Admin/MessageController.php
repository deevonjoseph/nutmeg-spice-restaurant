<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * The contact inbox.
 *
 * A message arrives unread; staff can mark it read (or unread again) and
 * delete it once it has been dealt with. Nothing is ever edited in place,
 * because the words a visitor wrote should stay exactly as they wrote them.
 */
class MessageController extends Controller
{
    /**
     * Every message, newest first, ten to a page.
     */
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => Message::latestFirst()->paginate(10),
            'unread' => Message::where('is_read', false)->count(),
        ]);
    }

    /**
     * Flip the read flag so the inbox badge stays honest.
     */
    public function toggleRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with(
            'status',
            $message->is_read
                ? 'Message from '.$message->name.' marked as read.'
                : 'Message from '.$message->name.' marked as unread.',
        );
    }

    /**
     * Delete a message for good.
     */
    public function destroy(Message $message): RedirectResponse
    {
        $name = $message->name;
        $message->delete();

        return back()->with('status', 'Message from '.$name.' deleted.');
    }
}
