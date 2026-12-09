@extends('layouts.app', ['title' => 'Contact'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">Contact</p>
        <h1 class="display-title">Send a message to the kitchen</h1>
        <p class="lead-text">
            Catering questions or a note about an allergy — everything sent here
            lands in our inbox. Looking for a table? <a href="{{ route('book.create') }}">Book one online</a>.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        <div class="row gy-5">
            <div class="col-12 col-lg-7" data-reveal>
                <div class="card form-card">
                    <div class="card-body p-4 p-sm-5">
                        <h2 class="section-heading">Write to us</h2>

                        {{-- data-validate lets js/app.js check the form before it
                             is sent; the server checks it again either way. --}}
                        <form method="POST" action="{{ route('contact.store') }}"
                              novalidate data-validate data-contact-form>
                            @csrf

                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="name">Your name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $name) }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           autocomplete="name" required minlength="2" maxlength="80">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           autocomplete="email" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="subject">Subject</label>
                                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                           class="form-control @error('subject') is-invalid @enderror"
                                           required minlength="3" maxlength="120"
                                           placeholder="Table for six on Saturday">
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="body">Message</label>
                                    <textarea name="body" id="body" rows="6"
                                              class="form-control @error('body') is-invalid @enderror"
                                              required minlength="10" maxlength="2000"
                                              placeholder="Tell us what you need and when.">{{ old('body') }}</textarea>
                                    @error('body')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Between 10 and 2,000 characters.</div>
                                </div>

                                <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                                    <button type="submit" class="btn btn-spice" data-contact-submit>Send message</button>
                                    <span class="form-text" data-contact-status role="status"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5" data-reveal>
                <aside class="info-panel">
                    <h2 class="section-heading">Find us</h2>

                    <address class="info-panel__block">
                        <strong>Nutmeg &amp; Spice</strong><br>
                        12 Carenage Road<br>
                        St. George's, Grenada
                        <br><br>
                        <a href="tel:+14734401234">+1 (473) 440-1234</a><br>
                        <a href="mailto:kitchen@nutmegspice.gd">kitchen@nutmegspice.gd</a>
                    </address>

                    <h3 class="info-panel__subhead">Opening hours</h3>
                    <table class="hours-table">
                        <tbody>
                            <tr><th scope="row">Monday – Friday</th><td>11:00 AM – 10:00 PM</td></tr>
                            <tr><th scope="row">Saturday</th><td>11:00 AM – 10:00 PM</td></tr>
                            <tr><th scope="row">Sunday</th><td>Closed</td></tr>
                        </tbody>
                    </table>

                    <h3 class="info-panel__subhead">Getting here</h3>
                    <p class="body-text">
                        Five minutes on foot from the Carenage bus station. Parking is
                        behind the building, off Young Street.
                    </p>
                    <a class="link-arrow" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/search/?api=1&amp;query=Carenage%20St%20George%27s%20Grenada">
                        Open the map<span class="visually-hidden"> (opens in a new tab)</span>
                    </a>
                </aside>
            </div>
        </div>
    </div>
</section>
@endsection
