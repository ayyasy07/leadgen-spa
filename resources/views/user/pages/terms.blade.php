@extends('user.layouts.main')

@section('title', 'Terms & Conditions — LeadGen Spa')
@section('meta_description', 'Read the terms and conditions for using LeadGen Spa services and website.')
@section('footer_type', 'grid')

@push('styles')
<style>
    .legal-hero { background: var(--bg-cream); padding: 80px 20px 40px; text-align: center; }
    .legal-hero h1 { font-size: 2.5rem; font-weight: 800; color: var(--ink); margin-bottom: 16px; }
    .legal-hero p { color: var(--gray); font-size: 15px; max-width: 600px; margin: 0 auto; }
    .legal-content { padding: 40px 20px 90px; background: #fff; }
    .legal-container { max-width: 800px; margin: 0 auto; color: var(--gray); font-size: 15px; line-height: 1.8; }
    .legal-container h2 { font-size: 22px; font-weight: 700; color: var(--ink); margin: 40px 0 16px; }
    .legal-container h3 { font-size: 18px; font-weight: 600; color: var(--ink); margin: 24px 0 12px; }
    .legal-container p { margin-bottom: 16px; }
    .legal-container ul { list-style-type: disc; padding-left: 24px; margin-bottom: 20px; }
    .legal-container li { margin-bottom: 8px; }
    .legal-container a { color: var(--primary); text-decoration: none; font-weight: 600; }
    .legal-container a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<section class="legal-hero">
    <h1>Terms & Conditions</h1>
    <p>Last updated: {{ date('F d, Y') }}</p>
</section>

<section class="legal-content">
    <div class="legal-container">
        <p>Welcome to LeadGen Spa. These Terms & Conditions ("Terms") govern your use of our website and services. By accessing or using our website, booking a treatment, or using our services, you agree to be bound by these Terms. If you disagree with any part of these terms, please do not use our website or services.</p>

        <h2>1. Definitions</h2>
        <p>"Company," "We," "Us," or "Our" refers to LeadGen Spa. "You" refers to the user or viewer of our website and services. "Services" refers to the spa treatments, bookings, and related services provided by LeadGen Spa.</p>

        <h2>2. Eligibility and Account Registration</h2>
        <p>By using our services, you represent and warrant that you are at least 18 years of age and legally capable of entering into binding contracts. If you create an account on our website, you are responsible for maintaining the confidentiality of your account and password and for restricting access to your computer.</p>

        <h2>3. Booking and Appointments</h2>
        <ul>
            <li>All bookings are subject to availability and confirmation by LeadGen Spa.</li>
            <li>You agree to provide accurate, current, and complete information when making a booking.</li>
            <li>You are responsible for arriving on time for your scheduled appointment. Late arrivals may result in a shortened treatment time to accommodate the next client.</li>
        </ul>

        <h2>4. Cancellation and Rescheduling Policy</h2>
        <p>If you need to cancel or reschedule your appointment, please notify us at least 24 hours in advance. Cancellations made within less than 24 hours or no-shows may be subject to a cancellation fee or forfeiture of any deposit paid, at our discretion.</p>

        <h2>5. Pricing and Payments</h2>
        <ul>
            <li>All prices displayed on our website are in the local currency and are subject to change without prior notice.</li>
            <li>Payments must be made in full at the time of booking or upon arrival at the spa, as specified during the booking process.</li>
            <li>We use secure third-party payment gateways. We do not store or process credit card information directly on our servers.</li>
            <li>Any additional services requested during your visit will be charged separately.</li>
        </ul>

        <h2>6. Health and Safety Disclaimer</h2>
        <p>Our spa treatments are intended for relaxation and wellness purposes only. They are not a substitute for professional medical advice, diagnosis, or treatment. Please inform our staff of any medical conditions, allergies, injuries, or if you are pregnant before your treatment. LeadGen Spa is not liable for any adverse reactions, injuries, or complications arising from undisclosed health conditions.</p>

        <h2>7. Code of Conduct</h2>
        <p>We strive to maintain a peaceful and relaxing environment. We ask all guests to respect other guests, staff, and the premises. Any inappropriate, aggressive, or disruptive behavior may result in refusal of service or removal from the premises without a refund.</p>

        <h2>8. Intellectual Property</h2>
        <p>All content on this website, including text, graphics, logos, images, and software, is the property of LeadGen Spa and is protected by international copyright and intellectual property laws. You may not reproduce, distribute, modify, or republish any content without our prior written consent.</p>

        <h2>9. Limitation of Liability</h2>
        <p>To the maximum extent permitted by law, LeadGen Spa, its directors, employees, or agents shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising out of or related to your use of our website or services. This includes, without limitation, any loss of profits, data, use, goodwill, or other intangible losses.</p>

        <h2>10. Indemnification</h2>
        <p>You agree to defend, indemnify, and hold harmless LeadGen Spa and its employees from and against any claims, damages, obligations, losses, liabilities, costs, or debt, and expenses (including but not limited to attorney's fees) arising from your use of our website or services or your violation of these Terms.</p>

        <h2>11. Governing Law</h2>
        <p>These Terms shall be governed and construed in accordance with the laws of the jurisdiction in which LeadGen Spa operates, without regard to its conflict of law provisions.</p>

        <h2>12. Changes to Terms</h2>
        <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. We will provide notice of any significant changes by updating the "Last updated" date at the top of this page. Your continued use of the website after any such changes constitutes your acceptance of the new Terms.</p>

        <h2>13. Contact Us</h2>
        <p>If you have any questions about these Terms, please contact us via our <a href="{{ route('contact.index') }}">Contact page</a>.</p>
    </div>
</section>
@endsection