@extends('layouts.app')

@section('title', 'Contact APF Press | Orders, Rights & Publishing')
@section('description', 'Contact APF Press in Toronto about book orders, course adoption, rights, manuscripts, or academic publishing inquiries.')
@section('handles-errors', 'true')

@section('content')
<header class="page-hero contact-hero">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span>Contact</span></nav>
        <div class="page-hero-grid"><div><p class="eyebrow">Get in touch</p><h1>Let’s continue the conversation.</h1></div><div class="page-hero-aside"><span class="folio">Toronto / Canada</span><p>Questions about a title, course adoption, rights, an order, or a publishing proposal? Write directly to our team.</p></div></div>
    </div>
</header>

<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-details">
            <p class="eyebrow">A small press with a direct line</p>
            <h2>Talk to a person,<br>not a ticket number.</h2>
            <div class="contact-list">
                <div><span>Orders & manuscripts</span><a href="mailto:{{ config('apf.support_email') }}">{{ config('apf.support_email') }}</a><a href="tel:+14168171266">416-817-1266</a></div>
                <div><span>Editorial team</span><p>R. Doyle, PhD · Senior Editor<br>Andrew Urie, PhD · Managing Editor</p></div>
                <div><span>Mailing address</span><address>APF Press<br>4 Carnegie Court<br>Toronto, ON M2M 1W2<br>Canada</address></div>
            </div>
        </div>
        <div class="form-card contact-form-card">
            <div class="form-card-heading"><p class="eyebrow">Send an inquiry</p><h2>How can we help?</h2><p>We will route your note to the right member of our small team.</p></div>
            <form id="contact-form" action="{{ route('contact.store') }}" method="post" data-contact-form novalidate>@csrf
                <div id="contact-error-summary" class="form-error-summary" role="alert" tabindex="-1" data-contact-error-summary @if(!$errors->any()) hidden @endif>
                    <strong>We couldn’t send your message yet.</strong>
                    <p>Review the highlighted fields and try again.</p>
                </div>
                <div class="field honeypot" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="form-grid">
                    <div class="field @error('name') field-invalid @enderror">
                        <label for="name">Your name <span>Required</span></label>
                        <input class="input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="120" required aria-describedby="name-error" data-contact-field data-required-message="Enter your name." data-minlength-message="Your name must be at least 2 characters." @error('name') aria-invalid="true" @enderror>
                        <p id="name-error" class="error" aria-live="polite" @if(!$errors->has('name')) hidden @endif>{{ $errors->first('name') }}</p>
                    </div>
                    <div class="field @error('email') field-invalid @enderror">
                        <label for="email">Email <span>Required</span></label>
                        <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" maxlength="255" pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$" spellcheck="false" required aria-describedby="email-error" data-contact-field data-required-message="Enter your email address." data-format-message="Enter a valid email address, such as name@example.com." @error('email') aria-invalid="true" @enderror>
                        <p id="email-error" class="error" aria-live="polite" @if(!$errors->has('email')) hidden @endif>{{ $errors->first('email') }}</p>
                    </div>
                    <div class="field field-full @error('subject') field-invalid @enderror">
                        <label for="subject">Subject <span>Required</span></label>
                        <input class="input" id="subject" name="subject" value="{{ old('subject', request('subject')) }}" minlength="3" maxlength="160" required aria-describedby="subject-error" data-contact-field data-required-message="Enter a subject." data-minlength-message="Your subject must be at least 3 characters." @error('subject') aria-invalid="true" @enderror>
                        <p id="subject-error" class="error" aria-live="polite" @if(!$errors->has('subject')) hidden @endif>{{ $errors->first('subject') }}</p>
                    </div>
                    <div class="field field-full @error('message') field-invalid @enderror">
                        <label for="message">Your message <span>Required</span></label>
                        <textarea class="textarea" id="message" name="message" minlength="10" maxlength="5000" required aria-describedby="message-error" data-contact-field data-required-message="Enter your message." data-minlength-message="Your message must be at least 10 characters." @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        <p id="message-error" class="error" aria-live="polite" @if(!$errors->has('message')) hidden @endif>{{ $errors->first('message') }}</p>
                    </div>
                </div>
                <button class="button form-submit" type="submit">Send your message <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
