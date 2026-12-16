@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Legal</span>
            <h1 class="cin-page-hero__title text-gradient">Privacy Policy</h1>
            <p class="cin-page-hero__desc">
                Your privacy is critically important to us.
            </p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Privacy Policy</span>
            </div>
        </div>
    </section>

    {{-- ══ CONTENT SECTION ══ --}}
    <section class="cin-page-section">
        <div class="container">
            <div class="cin-glass-panel" style="padding: 3rem 4rem; text-align: left; margin: 0 auto; max-width: 900px; color: var(--text-muted); line-height: 1.8;">
                
                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">1. Information We Collect</h2>
                <p style="margin-bottom: 2rem;">
                    We collect information you provide directly to us when you fill out forms on our website, subscribe to our newsletter, request support, or communicate with us. This may include your name, email address, phone number, and project details. We also automatically collect certain information about your device and how you interact with our website, such as IP addresses, browser types, and usage data via cookies.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">2. How We Use Your Information</h2>
                <p style="margin-bottom: 2rem;">
                    The information we collect is used in the following ways:
                    <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                        <li>To provide, operate, and maintain our services.</li>
                        <li>To improve, personalize, and expand our website.</li>
                        <li>To communicate with you regarding your projects, updates, and customer support.</li>
                        <li>To send you emails and newsletters, which you can opt out of at any time.</li>
                        <li>To find and prevent fraud.</li>
                    </ul>
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">3. Data Security</h2>
                <p style="margin-bottom: 2rem;">
                    We take the security of your personal information seriously. We implement a variety of security measures to maintain the safety of your personal data. However, please remember that no method of transmission over the internet, or method of electronic storage, is 100% secure. While we strive to use commercially acceptable means to protect your personal data, we cannot guarantee its absolute security.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">4. Third-Party Services</h2>
                <p style="margin-bottom: 2rem;">
                    We may employ third-party companies and individuals due to the following reasons: to facilitate our Service; to provide the Service on our behalf; to perform Service-related services; or to assist us in analyzing how our Service is used. These third parties have access to your Personal Information only to perform these tasks on our behalf and are obligated not to disclose or use it for any other purpose.
                </p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">5. Cookies</h2>
                <p style="margin-bottom: 2rem;">
                    Our website uses "cookies" to enhance user experience. You can choose to set your web browser to refuse cookies or to alert you when cookies are being sent. If you do so, note that some parts of the site may not function properly.
                </p>
                <p>On selected public pages, Webzy offers optional Microsoft Clarity analytics, including page interaction recordings and heatmaps, to improve the site. Clarity does not load before you opt in. You can change your choice at any time using Analytics preferences at the bottom of this page. See the <a href="https://privacy.microsoft.com/privacystatement" rel="noopener noreferrer">Microsoft Privacy Statement</a>.</p>

                <h2 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">6. Changes to This Privacy Policy</h2>
                <p style="margin-bottom: 2rem;">
                    We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page. You are advised to review this Privacy Policy periodically for any changes.
                </p>

                <p style="font-size: 0.9rem; margin-top: 3rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
                    Last Updated: {{ date('F j, Y') }}<br>
                    If you have any questions about this Privacy Policy, please <a href="{{ route('contact') }}" style="color: var(--primary);">contact us</a>.
                </p>
            </div>
        </div>
    </section>

@endsection
