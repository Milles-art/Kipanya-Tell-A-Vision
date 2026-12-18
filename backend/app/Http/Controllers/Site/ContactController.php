<?php

namespace App\Http\Controllers\Site;

use App\Mail\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ContactController
{
    public const TOPICS = ['Partnerships', 'Story ideas', 'KP Wear', 'Something else'];

    public function show(): View
    {
        return view('public.contact', ['topics' => self::TOPICS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $inquiry = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'topic' => ['required', Rule::in(self::TOPICS)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Honeypot: real visitors never see or fill this field.
            'website' => ['prohibited'],
        ]);

        unset($inquiry['website']);

        $recipient = (string) config('content.contact.email');
        if ($recipient === '') {
            return back()->withInput()->with('error', 'The contact address is not configured yet.');
        }

        try {
            Mail::to($recipient)->send(new ContactInquiry($inquiry));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Your message could not be sent right now. Please try again later.');
        }

        return back()->with('status', 'Asante! Your message is on its way. We will get back to you.');
    }
}
