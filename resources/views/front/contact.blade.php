@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Get in Touch</span>
            <h1 class="cin-page-hero__title text-gradient">Discuss Your Website Project</h1>
            <p class="cin-page-hero__desc">
                Looking for a web development company in Mohali? Tell Webzy about your business website,
                ecommerce store or mobile app, and request a quote based on your requirements.
            </p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Contact</span>
            </div>
        </div>
    </section>

    {{-- ══ CONTACT FORM + DETAILS ══ --}}
    <section class="cin-page-section">
        <div class="container">
            <div class="cin-two-col cin-enquiry-grid">

                {{-- Left: Form --}}
                <div class="cin-reveal">
                    @if(!empty($status))
                        <div class="cin-form-success cin-reveal">
                            <i class="fa fa-check-circle" style="margin-right:0.5rem;"></i> {{ $status }}
                        </div>
                    @endif

                    <div class="cin-glass-panel">
                        <div id="success-message-container" style="display:none; text-align:center; padding: 2rem 0;">
                            <i class="fa fa-check-circle" style="font-size: 3rem; color: #10B981; margin-bottom: 1rem;"></i>
                            <h2 style="font-size:1.4rem;margin-bottom:0.5rem;">Message Sent!</h2>
                            <p id="success-message-text" style="color:var(--text-muted);font-size:0.9rem;">Your message has been sent successfully.</p>
                        </div>

                        <div id="otp-form-container" style="display:none;">
                            <h2 style="font-size:1.4rem;margin-bottom:0.5rem;">Verify Your Email</h2>
                            <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:2rem;">An OTP has been sent to your email. Please enter it below to verify.</p>
                            <form id="otp-form" action="{{ route('contact.verify_otp.submit') }}" method="POST">
                                @csrf
                                <div id="otp-error" class="cin-form-error" style="display:none; margin-bottom: 1rem; text-align: center;"></div>
                                <div class="cin-form-group">
                                    <label class="cin-form-label" for="otp">OTP</label>
                                    <input type="text" name="otp" id="otp" class="cin-form-input" placeholder="Enter 6-digit OTP" required>
                                </div>
                                <button type="submit" class="cin-form-btn" id="verify-btn" style="width:100%;justify-content:center;">
                                    Verify & Send Message <i class="fa fa-check"></i>
                                </button>
                            </form>
                        </div>

                        <div id="contact-form-container">
                            <h2 style="font-size:1.4rem;margin-bottom:0.5rem;">Send Us a Message</h2>
                            <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:2rem;">Fill out the form below and we'll respond promptly.</p>

                            <form id="contact-form" action="{{ route('contact.submit') }}" method="POST">
                                @csrf
                                {{-- Honeypot: invisible to humans, auto-filled by bots --}}
                                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                                    <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
                                </div>
                                <div id="contact-error" class="cin-form-error" style="display:none; margin-bottom: 1rem; text-align: center;"></div>

                                <div class="cin-enquiry-fields">
                                    <div class="cin-form-group">
                                        <label class="cin-form-label" for="name">Name</label>
                                        <input type="text" name="name" id="name" class="cin-form-input" placeholder="Your full name" required>
                                    </div>
                                    <div class="cin-form-group">
                                        <label class="cin-form-label" for="email">Email</label>
                                        <input type="email" name="email" id="email" class="cin-form-input" placeholder="you@example.com" required>
                                    </div>
                                </div>

                                <div class="cin-enquiry-fields">
                                    <div class="cin-form-group">
                                        <label class="cin-form-label" for="phone">Phone</label>
                                        <input type="text" name="phone" id="phone" class="cin-form-input" placeholder="Your contact number">
                                    </div>
                                    <div class="cin-form-group">
                                        <label class="cin-form-label" for="subject">Subject</label>
                                        <input type="text" name="subject" id="subject" class="cin-form-input" placeholder="What's this about?" required>
                                    </div>
                                </div>

                                <div class="cin-form-group">
                                    <label class="cin-form-label" for="message">Message</label>
                                    <textarea name="message" id="message" rows="5" class="cin-form-textarea" placeholder="Tell us about your project..." required></textarea>
                                </div>

                                @if(!empty($settings['recaptcha_site_key']))
                                    <div class="cin-form-group">
                                        <div class="g-recaptcha" data-size="compact" data-sitekey="{{ $settings['recaptcha_site_key'] }}"></div>
                                    </div>
                                @endif

                                <button type="submit" class="cin-form-btn" id="send-otp-btn" style="width:100%;justify-content:center;">
                                    Send Verification <i class="fa fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Right: Contact Details --}}
                <div class="cin-reveal cin-enquiry-details">
                    <div class="cin-glass-panel cin-tilt-card" style="margin-bottom:2rem;">
                        <h3 style="font-size:1.2rem;margin-bottom:1.5rem;">Contact Information</h3>

                        <div style="display:flex;flex-direction:column;gap:2rem;">
                            @if(filled($settings['address'] ?? null))
                                <div style="display:flex;align-items:flex-start;gap:1rem;">
                                    <div class="cin-feature-icon" style="min-width:48px;width:48px;height:48px;margin-bottom:0;">
                                        <x-icon name="location" size="20" />
                                    </div>
                                    <div>
                                        <strong style="display:block;font-size:0.82rem;text-transform:uppercase;letter-spacing:2px;color:var(--text-muted);margin-bottom:0.3rem;">Address</strong>
                                        <span style="color:#fff;">{{ $settings['address'] }}</span>
                                    </div>
                                </div>
                            @endif
                            <div style="display:flex;align-items:flex-start;gap:1rem;">
                                <div class="cin-feature-icon" style="min-width:48px;width:48px;height:48px;margin-bottom:0;">
                                    <x-icon name="email" size="20" />
                                </div>
                                <div>
                                    <strong style="display:block;font-size:0.82rem;text-transform:uppercase;letter-spacing:2px;color:var(--text-muted);margin-bottom:0.3rem;">Email</strong>
                                    <a href="mailto:{{ $settings['contact_email'] ?? '' }}" style="color:#fff;text-decoration:none;">{{ $settings['contact_email'] ?? 'hello@webzy.com' }}</a>
                                </div>
                            </div>
                            <div style="display:flex;align-items:flex-start;gap:1rem;">
                                <div class="cin-feature-icon" style="min-width:48px;width:48px;height:48px;margin-bottom:0;">
                                    <x-icon name="phone" size="20" />
                                </div>
                                <div>
                                    <strong style="display:block;font-size:0.82rem;text-transform:uppercase;letter-spacing:2px;color:var(--text-muted);margin-bottom:0.3rem;">Phone</strong>
                                    <a href="tel:{{ $settings['contact_phone'] ?? '' }}" style="color:#fff;text-decoration:none;">{{ $settings['contact_phone'] ?? '+1 (555) 123-4567' }}</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Quick response time --}}
                    <div class="cin-glass-panel cin-tilt-card" style="text-align:center;">
                        <div class="cin-feature-icon" style="margin:0 auto 1.25rem;">
                            <x-icon name="quick-response" size="26" />
                        </div>
                        <h3 style="font-size:1.2rem;margin-bottom:0.5rem;">Quick Response</h3>
                        <p style="color:var(--text-muted);font-size:0.93rem;line-height:1.7;">
                            We typically respond within 2-4 hours during business days.
                            For urgent inquiries, give us a call.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
    @if(!empty($settings['recaptcha_site_key']))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contact-form');
            const otpForm = document.getElementById('otp-form');
            const contactFormContainer = document.getElementById('contact-form-container');
            const otpFormContainer = document.getElementById('otp-form-container');
            const successMessageContainer = document.getElementById('success-message-container');

            const contactError = document.getElementById('contact-error');
            const otpError = document.getElementById('otp-error');
            const sendOtpBtn = document.getElementById('send-otp-btn');
            const verifyBtn = document.getElementById('verify-btn');

            if(contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    contactError.style.display = 'none';
                    contactError.innerHTML = '';

                    const originalBtnContent = sendOtpBtn.innerHTML;
                    sendOtpBtn.innerHTML = 'Sending... <i class="fa fa-spinner fa-spin"></i>';
                    sendOtpBtn.disabled = true;

                    fetch(contactForm.action, {
                        method: 'POST',
                        body: new FormData(contactForm),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(({ status, body }) => {
                        sendOtpBtn.innerHTML = originalBtnContent;
                        sendOtpBtn.disabled = false;

                        if(status === 200 || status === 201) {
                            contactFormContainer.style.display = 'none';
                            otpFormContainer.style.display = 'block';
                        } else {
                            if(typeof grecaptcha !== 'undefined') grecaptcha.reset();
                            contactError.style.display = 'block';
                            if(body.errors) {
                                contactError.innerHTML = Object.values(body.errors).map(err => err.join('<br>')).join('<br>');
                            } else {
                                contactError.innerHTML = body.message || 'An error occurred. Please try again.';
                            }
                        }
                    })
                    .catch(error => {
                        if(typeof grecaptcha !== 'undefined') grecaptcha.reset();
                        sendOtpBtn.innerHTML = originalBtnContent;
                        sendOtpBtn.disabled = false;
                        contactError.style.display = 'block';
                        contactError.innerHTML = 'Network error. Please try again.';
                    });
                });
            }

            if(otpForm) {
                otpForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    otpError.style.display = 'none';
                    otpError.innerHTML = '';

                    const originalBtnContent = verifyBtn.innerHTML;
                    verifyBtn.innerHTML = 'Verifying... <i class="fa fa-spinner fa-spin"></i>';
                    verifyBtn.disabled = true;

                    fetch(otpForm.action, {
                        method: 'POST',
                        body: new FormData(otpForm),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(({ status, body }) => {
                        verifyBtn.innerHTML = originalBtnContent;
                        verifyBtn.disabled = false;

                        if(status === 200 || status === 201) {
                            otpFormContainer.style.display = 'none';
                            successMessageContainer.style.display = 'block';
                            if(body.message) {
                                document.getElementById('success-message-text').innerText = body.message;
                            }
                        } else {
                            otpError.style.display = 'block';
                            if(body.errors) {
                                otpError.innerHTML = Object.values(body.errors).map(err => err.join('<br>')).join('<br>');
                            } else {
                                otpError.innerHTML = body.message || 'Invalid OTP. Please try again.';
                            }
                        }
                    })
                    .catch(error => {
                        verifyBtn.innerHTML = originalBtnContent;
                        verifyBtn.disabled = false;
                        otpError.style.display = 'block';
                        otpError.innerHTML = 'Network error. Please try again.';
                    });
                });
            }
        });
    </script>
    @endpush

@endsection
