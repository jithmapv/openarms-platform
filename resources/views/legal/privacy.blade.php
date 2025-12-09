@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Privacy Policy</h1>

        <div class="bg-white rounded-lg shadow-md p-8 prose prose-blue max-w-none">
            <p class="text-sm text-gray-500 mb-6">Last Updated: December 9, 2025</p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">1. Information We Collect</h2>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">Personal Information</h3>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Account Information:</strong> Name, email address, password</li>
                <li><strong>Profile Information:</strong> Age range, timezone, preferred language, main concerns</li>
                <li><strong>Professional Information:</strong> Licenses, credentials, certifications, bio, specializations</li>
                <li><strong>Payment Information:</strong> Processed securely through Stripe (we don't store full card details)</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">Usage Data</h3>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Session dates, times, and durations</li>
                <li>Search queries and browsing behavior</li>
                <li>Device information and IP addresses</li>
                <li>Communication between users and the platform</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">2. How We Use Your Information</h2>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Service Delivery:</strong> Facilitate bookings, payments, and video sessions</li>
                <li><strong>Communication:</strong> Send booking confirmations, reminders, and platform updates</li>
                <li><strong>Safety:</strong> Verify professional credentials and investigate reported incidents</li>
                <li><strong>Improvement:</strong> Analyze usage patterns to enhance user experience</li>
                <li><strong>Legal Compliance:</strong> Meet regulatory requirements and respond to legal requests</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">3. Information Sharing</h2>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                <p class="text-blue-800 font-semibold">🔒 Your Privacy is Our Priority</p>
                <p class="text-blue-700 text-sm mt-2">
                    We never sell your personal information to third parties.
                </p>
            </div>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">We Share Information With:</h3>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Professionals You Book:</strong> Your name, contact info, and session notes</li>
                <li><strong>Service Providers:</strong> Stripe (payments), Google (Meet links), email services</li>
                <li><strong>Legal Authorities:</strong> When required by law or to protect safety</li>
                <li><strong>With Your Consent:</strong> Any other sharing requires your explicit permission</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">4. Data Security</h2>
            <p class="text-gray-700 mb-4">
                We implement industry-standard security measures to protect your data:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>SSL/TLS encryption for all data in transit</li>
                <li>Encrypted storage of sensitive information</li>
                <li>Regular security audits and updates</li>
                <li>Restricted access to personal data (need-to-know basis)</li>
                <li>Secure password hashing (bcrypt)</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">5. Your Rights</h2>
            <p class="text-gray-700 mb-4">
                You have the right to:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Access:</strong> Request a copy of your personal data</li>
                <li><strong>Correction:</strong> Update inaccurate or incomplete information</li>
                <li><strong>Deletion:</strong> Request deletion of your account and associated data</li>
                <li><strong>Portability:</strong> Export your data in a machine-readable format</li>
                <li><strong>Opt-Out:</strong> Unsubscribe from marketing communications</li>
            </ul>
            <p class="text-gray-700 mb-4">
                To exercise these rights, contact us at <a href="mailto:privacy@consultancy.com" class="text-primary hover:underline">privacy@consultancy.com</a>
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">6. Data Retention</h2>
            <p class="text-gray-700 mb-4">
                We retain your information as long as your account is active or as needed to provide services. After account deletion:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Personal data is deleted within 90 days</li>
                <li>Financial records kept for 7 years (legal requirement)</li>
                <li>Anonymized analytics data may be retained indefinitely</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">7. Cookies and Tracking</h2>
            <p class="text-gray-700 mb-4">
                We use cookies and similar technologies for:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Essential Cookies:</strong> Authentication and security</li>
                <li><strong>Functional Cookies:</strong> Remember your preferences</li>
                <li><strong>Analytics:</strong> Understand usage patterns (anonymized)</li>
            </ul>
            <p class="text-gray-700 mb-4">
                You can control cookie preferences through your browser settings.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">8. Third-Party Services</h2>
            <p class="text-gray-700 mb-4">
                Our platform integrates with:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Stripe:</strong> Payment processing (<a href="https://stripe.com/privacy" target="_blank" class="text-primary hover:underline">Privacy Policy</a>)</li>
                <li><strong>Google Meet:</strong> Video conferencing (<a href="https://policies.google.com/privacy" target="_blank" class="text-primary hover:underline">Privacy Policy</a>)</li>
            </ul>
            <p class="text-gray-700 mb-4">
                These services have their own privacy policies. We encourage you to review them.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">9. Children's Privacy</h2>
            <p class="text-gray-700 mb-4">
                Our service is not directed to individuals under 18. We do not knowingly collect information from minors. If you believe a child has provided us with personal data, please contact us immediately.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">10. International Users</h2>
            <p class="text-gray-700 mb-4">
                Your information may be transferred to and processed in countries where our servers are located. By using our service, you consent to this transfer.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">11. Changes to This Policy</h2>
            <p class="text-gray-700 mb-4">
                We may update this policy periodically. We'll notify you of significant changes via email or platform notification. Continued use after changes constitutes acceptance.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">12. Contact Us</h2>
            <p class="text-gray-700 mb-4">
                For privacy-related questions or concerns:
            </p>
            <p class="text-gray-700">
                Email: <a href="mailto:privacy@consultancy.com" class="text-primary hover:underline">privacy@consultancy.com</a><br>
                Data Protection Officer: <a href="mailto:dpo@consultancy.com" class="text-primary hover:underline">dpo@consultancy.com</a>
            </p>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</div>
@endsection
