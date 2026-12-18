@php
    $contact = config('bmconnect.contact');
@endphp

<x-bmconnect.layout title="Contact Us" description="Become a member, find a mentor, volunteer, or partner with Black Men Connect. Get in touch with our team.">

    <x-bmconnect.page-header title="Contact Us" />

    <div class="bm-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <x-bmconnect.section-title sub="Get In Touch" title="Let's Connect">Tell us how you would like to be involved and a member of the Black Men Connect team will be in touch.</x-bmconnect.section-title>
                    @if ($contact['email'] || $contact['phone'] || $contact['location'])
                        <div class="bm-card wow fadeInUp">
                            @if ($contact['email'])
                                <p class="mb-3"><strong>Email:</strong> <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
                            @endif
                            @if ($contact['phone'])
                                <p class="mb-3"><strong>Phone:</strong> <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></p>
                            @endif
                            @if ($contact['location'])
                                <p><strong>Location:</strong> {{ $contact['location'] }}</p>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-lg-7">
                    <div id="contact-form" class="contact-form">
                        @if (session('status'))
                            <div class="bm-alert" role="status">{{ session('status') }}</div>
                        @endif

                        <form action="{{ route('bmconnect.contact.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="bm-honeypot" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6 mb-4">
                                    <label for="name">Full Name *</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}" required>
                                    @error('name') <span class="bm-field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-6 mb-4">
                                    <label for="email">Email Address *</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email address" value="{{ old('email') }}" required>
                                    @error('email') <span class="bm-field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-6 mb-4">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" value="{{ old('phone') }}">
                                    @error('phone') <span class="bm-field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-6 mb-4">
                                    <label for="interest">I would like to *</label>
                                    <select name="interest" id="interest" class="form-control" required>
                                        <option value="">Select an option</option>
                                        @foreach (config('bmconnect.interests') as $interest)
                                            <option value="{{ $interest }}" @selected(old('interest', $selectedInterest ?? null) === $interest)>{{ $interest }}</option>
                                        @endforeach
                                    </select>
                                    @error('interest') <span class="bm-field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-12 mb-5">
                                    <label for="message">Message *</label>
                                    <textarea name="message" id="message" class="form-control" rows="5" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                                    @error('message') <span class="bm-field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn-default">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-bmconnect.layout>
