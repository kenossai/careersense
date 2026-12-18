<?php

namespace App\Http\Controllers\CareerSense;

use App\Http\Controllers\Controller;
use App\Http\Requests\CareerSense\StoreContactInquiryRequest;
use App\Mail\CareerSense\ContactInquiryReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the contact page, preselecting an area of interest when linked from elsewhere on the site.
     */
    public function create(Request $request): View
    {
        $interest = $request->query('interest');

        return view('careersense.contact', [
            'selectedInterest' => in_array($interest, config('careersense.interests'), true) ? $interest : null,
        ]);
    }

    /**
     * Send the inquiry to the Career Sense inbox.
     */
    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        Mail::to(config('careersense.contact.inbox'))->send(
            new ContactInquiryReceived($request->safe()->only(['name', 'email', 'phone', 'audience', 'interest', 'message']) + ['phone' => null])
        );

        return redirect()
            ->to(route('careersense.contact').'#contact-form')
            ->with('status', 'Thank you for reaching out. A member of the Career Sense team will be in touch soon.');
    }
}
