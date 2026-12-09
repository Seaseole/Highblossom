<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage contact messages from visitors.
 */
final class ContactMessageController
{
    public function __construct(
        private readonly ContactMessageService $contactMessageService,
    ) {}

    /**
     * Display the contact-message table.
     *
     * The filtering, searching and paging all happen inside the
     * `admin.record-table` component, so the controller only has to hand it the
     * page.
     */
    public function index(): View
    {
        return view('admin.contact-messages.index');
    }

    /**
     * Display the specified contact message and mark it as read.
     */
    public function show(ContactMessage $message): View
    {
        $this->contactMessageService->markAsRead($message);

        return view('admin.contact-messages.show', compact('message'));
    }

    /**
     * Mark the specified message as read explicitly.
     */
    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        $this->contactMessageService->markAsRead($message);

        return redirect()
            ->route('admin.contact-messages.show', $message)
            ->with('success', __('messages.contact_message_marked_read'));
    }

    /**
     * Delete the specified contact message.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $this->contactMessageService->delete($message);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', __('messages.contact_message_deleted'));
    }
}
