<?php

namespace App\Http\Controllers\BMConnect;

use App\Http\Controllers\Controller;
use App\Http\Requests\BMConnect\StoreContactInquiryRequest;
use App\Mail\BMConnect\ContactInquiryReceived;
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

        return view('bmconnect.contact', [
            'selectedInterest' => in_array($interest, config('bmconnect.interests'), true) ? $interest : null,
        ]);
    }

    /**
     * Send the inquiry to the Black Men Connect inbox.
     */
    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        Mail::to(config('bmconnect.contact.inbox'))->send(
            new ContactInquiryReceived($request->safe()->only(['name', 'email', 'phone', 'interest', 'message']))
        );

        return redirect()
            ->to(route('bmconnect.contact').'#contact-form')
            ->with('status', 'Thank you for reaching out. A member of the Black Men Connect team will be in touch soon.');
    }
}
