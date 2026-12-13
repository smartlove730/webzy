@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Legal</span>
            <h1 class="cin-page-hero__title text-gradient">Terms of Service</h1>
            <p class="cin-page-hero__desc">
                Please read these terms carefully before using our services.
            </p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Terms of Service</span>
            </div>
        </div>
    </section>

    {{-- ══ CONTENT SECTION ══ --}}
    <section class="cin-page-section">
        <div class="container">
            <div class="cin-glass-panel" style="padding: 3rem 4rem; text-align: left; margin: 0 auto; max-width: 900px; color: var(--text-muted); line-height: 1.8;">
                
                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">1. Introduction</h2>
                <p style="margin-bottom: 2rem;">
                    Welcome to {{ config('app.name', 'Webzy') }}. By accessing our website and using our services, you agree to be bound by the following Terms of Service. These terms govern your use of our digital agency services, including web development, design, and consultancy. If you do not agree with any part of these terms, you must not use our services.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">2. Services Provided</h2>
                <p style="margin-bottom: 2rem;">
                    We specialize in premium web development and design services. The specific details, timelines, and deliverables of any project will be outlined in a separate written agreement or Statement of Work (SOW) signed by both parties. We reserve the right to refuse service to anyone for any reason at any time.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">3. Client Responsibilities</h2>
                <p style="margin-bottom: 2rem;">
                    To ensure the timely delivery of projects, you agree to provide all necessary assets, information, and approvals promptly. Delays in receiving required materials may result in project timeline adjustments. You guarantee that all text, graphics, photos, designs, and trademarks provided to us are owned by you or that you have permission to use them.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">4. Intellectual Property</h2>
                <p style="margin-bottom: 2rem;">
                    Upon full payment, the final website and related custom assets produced for your project will become your property. However, we retain the right to showcase the completed work in our portfolio and marketing materials. Any pre-existing code, libraries, or frameworks utilized remain the property of their respective creators and are licensed accordingly.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">5. Payment Terms</h2>
                <p style="margin-bottom: 2rem;">
                    Payment schedules will be detailed in your project proposal. Generally, we require an upfront deposit before commencing work, with the remaining balance due upon completion and prior to final deployment. All invoices must be paid within the specified timeframe. Late payments may incur additional fees.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">6. Limitation of Liability</h2>
                <p style="margin-bottom: 2rem;">
                    {{ config('app.name', 'Webzy') }} shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of or inability to use our services. We do not guarantee that our services will be completely error-free or uninterrupted, though we strive for the highest quality standards.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">7. Changes to Terms</h2>
                <p style="margin-bottom: 2rem;">
                    We reserve the right to modify these Terms of Service at any time. Any changes will be posted on this page with an updated revision date. Your continued use of our services following any modifications constitutes acceptance of the updated terms.
                </p>

                <p style="font-size: 0.9rem; margin-top: 3rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
                    Last Updated: {{ date('F j, Y') }}<br>
                    If you have any questions about these Terms, please <a href="{{ route('contact') }}" style="color: var(--primary);">contact us</a>.
                </p>
            </div>
        </div>
    </section>

@endsection
