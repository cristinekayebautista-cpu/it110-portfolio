<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    /**
     * Public endpoint: store a visitor inquiry.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return back()->with('success', 'Thank you! Your message has been sent.');
    }

    /**
     * Owner inbox: view all visitor messages.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Inbox', [
            'messages' => ContactMessage::query()->latest()->get(),
        ]);
    }

    /**
     * Owner inbox: mark a message as read.
     */
    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }
}
