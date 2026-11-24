@extends('user.layouts.main')

@section('title', 'Privacy Policy — LeadGen Spa')
@section('meta_description', 'Learn how LeadGen Spa collects, uses, and protects your personal information.')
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
    <h1>Privacy Policy</h1>
    <p>Last updated: {{ date('F d, Y') }}</p>
</section>

<section class="legal-content">
    <div class="legal-container">
        <p>At LeadGen Spa, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you visit our website, make a booking, or use our services. Please read this policy carefully to understand our practices regarding your personal data.</p>

        <h2>1. Information We Collect</h2>
        <p>We may collect several types of information from and about users of our website, including:</p>
        <ul>
            <li><strong>Personal Identifiable Information (PII):</strong> Name, email address, phone number, billing address, and other identifiers you provide when registering, booking a treatment, or subscribing to our newsletter.</li>
            <li><strong>Transaction Data:</strong> Details about payments and bookings, including the treatments and packages you have purchased. Note that payment card details are processed directly by our secure payment partners and are not stored on our servers.</li>
            <li><strong>Technical Data:</strong> Internet Protocol (IP) address, browser type and version, time zone setting, browser plug-in types, operating system, and platform.</li>
            <li><strong>Usage Data:</strong> Information about how you interact with our website, including pages visited, time spent on pages, and navigation paths.</li>
            <li><strong>Marketing and Communications Data:</strong> Your preferences in receiving marketing from us and your communication preferences.</li>
        </ul>

        <h2>2. How We Use Your Information</h2>
        <p>We use the information we collect for various purposes, including to:</p>
        <ul>
            <li>Process and manage your bookings, appointments, and payments.</li>
            <li>Provide, operate, and maintain our website and services.</li>
            <li>Improve, personalize, and expand our website and service offerings.</li>
            <li>Communicate with you, either directly or through one of our partners, including for customer service, to provide you with updates and other information relating to the website, and for marketing and promotional purposes (only if you have opted in).</li>
            <li>Send you emails and newsletters.</li>
            <li>Find and prevent fraud.</li>
            <li>Comply with legal obligations and enforce our terms.</li>
        </ul>

        <h2>3. Legal Basis for Processing (GDPR)</h2>
        <p>If you are from the European Economic Area (EEA), our legal basis for collecting and using the personal information described above depends on the personal information concerned and the specific context in which we collect it. We normally collect personal information from you only where we have your consent, where we need the personal information to perform a contract with you, or where the processing is in our legitimate interests and not overridden by your data protection interests or fundamental rights and freedoms.</p>

        <h2>4. Sharing Your Information</h2>
        <p>We do not sell, trade, or rent your personal information to others. We may share generic aggregated demographic information not linked to any personal identification information regarding visitors and users with our business partners, trusted affiliates, and advertisers. We may share your data in the following circumstances:</p>
        <ul>
            <li><strong>Service Providers:</strong> We may share your information with third-party vendors, service providers, contractors, or agents who perform services for us or on our behalf (e.g., payment processing, email delivery, hosting services).</li>
            <li><strong>Legal Requirements:</strong> We may disclose your information where required to do so by law or subpoena or if we believe that such action is necessary to comply with the law and the reasonable requests of law enforcement.</li>
            <li><strong>Business Transfers:</strong> If LeadGen Spa is involved in a merger, acquisition, or sale of all or a portion of its assets, your information may be transferred as part of that transaction.</li>
        </ul>

        <h2>5. Data Retention</h2>
        <p>We will retain your personal information only for as long as is necessary for the purposes set out in this Privacy Policy. We will retain and use your information to the extent necessary to comply with our legal obligations, resolve disputes, and enforce our policies.</p>

        <h2>6. Data Security</h2>
        <p>We implement appropriate technical and organizational security measures designed to protect the security of any personal information we process. However, please also remember that we cannot guarantee that the internet itself is 100% secure. Although we will do our best to protect your personal information, transmission of personal information to and from our website is at your own risk.</p>

        <h2>7. Your Data Protection Rights</h2>
        <p>Depending on your location, you may have the following rights regarding your personal data:</p>
        <ul>
            <li><strong>The right to access:</strong> You have the right to request copies of your personal data.</li>
            <li><strong>The right to rectification:</strong> You have the right to request that we correct any information you believe is inaccurate or incomplete.</li>
            <li><strong>The right to erasure:</strong> You have the right to request that we erase your personal data, under certain conditions.</li>
            <li><strong>The right to restrict processing:</strong> You have the right to request that we restrict the processing of your personal data, under certain conditions.</li>
            <li><strong>The right to object to processing:</strong> You have the right to object to our processing of your personal data, under certain conditions.</li>
            <li><strong>The right to data portability:</strong> You have the right to request that we transfer the data that we have collected to another organization, or directly to you, under certain conditions.</li>
        </ul>
        <p>If you make a request, we have one month to respond to you. If you would like to exercise any of these rights, please contact us via our <a href="{{ route('contact.index') }}">Contact page</a>.</p>

        <h2>8. Cookies and Tracking Technologies</h2>
        <p>We use cookies and similar tracking technologies to track the activity on our website and store certain information. Cookies are files with a small amount of data which may include an anonymous unique identifier. You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent.</p>

        <h2>9. Third-Party Websites</h2>
        <p>Our website may contain links to other websites that are not operated by us. If you click on a third-party link, you will be directed to that third party's site. We strongly advise you to review the Privacy Policy of every site you visit. We have no control over and assume no responsibility for the content, privacy policies, or practices of any third-party sites or services.</p>

        <h2>10. Children's Privacy</h2>
        <p>Our services are not intended for use by children under the age of 13. We do not knowingly collect personally identifiable information from children under 13. If you become aware that a child has provided us with personal data, please contact us.</p>

        <h2>11. Changes to This Privacy Policy</h2>
        <p>We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date at the top of this policy.</p>

        <h2>12. Contact Us</h2>
        <p>If you have any questions about this Privacy Policy, please contact us via our <a href="{{ route('contact.index') }}">Contact page</a>.</p>
    </div>
</section>
@endsection