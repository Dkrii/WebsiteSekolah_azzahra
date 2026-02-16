<?php

namespace App\Services;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\SchoolProfile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    /**
     * Store a new contact message.
     */
    public function storeMessage(array $data): ContactMessage
    {
        $contactMessage = ContactMessage::create($data);

        $this->sendSchoolNotification($contactMessage);

        return $contactMessage;
    }

    /**
     * Get unread messages.
     */
    public function getUnreadMessages()
    {
        return ContactMessage::unread()->latest()->get();
    }

    /**
     * Get all messages with pagination.
     */
    public function getAllMessages(int $perPage = 15)
    {
        return ContactMessage::latest()->paginate($perPage);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(int $id): ContactMessage
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        return $message;
    }

    /**
     * Send email notification to school email.
     */
    private function sendSchoolNotification(ContactMessage $contactMessage): void
    {
        $schoolEmail = SchoolProfile::query()->value('email');

        if (! filled($schoolEmail)) {
            $schoolEmail = config('services.school_contact.email');
        }

        if (! filled($schoolEmail)) {
            $schoolEmail = config('mail.from.address');
        }

        if (! filled($schoolEmail)) {
            return;
        }

        try {
            $mailable = new ContactMessageReceived($contactMessage);

            if (filled($contactMessage->email)) {
                $mailable->replyTo($contactMessage->email, $contactMessage->name);
            }

            Mail::to($schoolEmail)->send($mailable);
        } catch (\Throwable $exception) {
            Log::error('Failed to send contact form email notification.', [
                'contact_message_id' => $contactMessage->id,
                'school_email' => $schoolEmail,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
