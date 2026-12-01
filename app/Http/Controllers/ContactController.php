<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\SiteSetting;
use App\Notifications\ContactInquiryNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['bail', 'required', 'string', 'min:2', 'max:120'],
            'email' => ['bail', 'required', 'string', 'email:rfc,strict,filter', 'max:255'],
            'subject' => ['bail', 'required', 'string', 'min:3', 'max:160'],
            'message' => ['bail', 'required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ], [
            'name.required' => 'Enter your name.',
            'name.min' => 'Your name must be at least 2 characters.',
            'name.max' => 'Your name cannot exceed 120 characters.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Enter a valid email address, such as name@example.com.',
            'email.max' => 'Your email address cannot exceed 255 characters.',
            'subject.required' => 'Enter a subject.',
            'subject.min' => 'Your subject must be at least 3 characters.',
            'subject.max' => 'Your subject cannot exceed 160 characters.',
            'message.required' => 'Enter your message.',
            'message.min' => 'Your message must be at least 10 characters.',
            'message.max' => 'Your message cannot exceed 5,000 characters.',
        ]);
        unset($data['website']);

        $recipient = SiteSetting::contactRecipient();
        $inquiry = ContactInquiry::query()->create($data + [
            'status' => 'new',
            'notification_recipient' => $recipient,
        ]);

        try {
            Notification::route('mail', $recipient)->notifyNow(new ContactInquiryNotification($inquiry));
            $inquiry->update(['notified_at' => now(), 'notification_error' => null]);
        } catch (Throwable $exception) {
            $inquiry->update(['notification_error' => Str::limit($exception->getMessage(), 2000)]);
            report($exception);
        }

        return back()->with('success', 'Thank you. Your message has been received by our editorial team.');
    }
}
