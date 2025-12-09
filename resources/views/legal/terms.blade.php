@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Terms of Service</h1>

        <div class="bg-white rounded-lg shadow-md p-8 prose prose-blue max-w-none">
            <p class="text-sm text-gray-500 mb-6">Last Updated: December 9, 2025</p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">1. Acceptance of Terms</h2>
            <p class="text-gray-700 mb-4">
                By accessing and using this mental health consultancy platform ("Service"), you accept and agree to be bound by the terms and provision of this agreement.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">2. Service Description</h2>
            <p class="text-gray-700 mb-4">
                Our platform connects patients with verified mental health professionals for online consultations. We facilitate booking, payment, and virtual meeting coordination.
            </p>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                <p class="text-yellow-800 font-semibold">⚠️ Important Notice</p>
                <p class="text-yellow-700 text-sm mt-2">
                    This platform is NOT an emergency service. If you are experiencing a mental health emergency, please call your local emergency services or crisis hotline immediately.
                </p>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">3. User Responsibilities</h2>
            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">Patients</h3>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Provide accurate and truthful information</li>
                <li>Attend scheduled sessions or cancel at least 24 hours in advance</li>
                <li>Maintain confidentiality of login credentials</li>
                <li>Use the platform responsibly and ethically</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">Resource Persons (Professionals)</h3>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Maintain valid professional licenses and credentials</li>
                <li>Provide services according to professional standards</li>
                <li>Maintain client confidentiality per applicable laws</li>
                <li>Honor scheduled appointments or provide adequate notice</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">4. Booking and Cancellation Policy</h2>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li><strong>Cancellation:</strong> Full refund if cancelled 24+ hours before appointment</li>
                <li><strong>Late Cancellation:</strong> No refund if cancelled less than 24 hours before appointment</li>
                <li><strong>No-Show:</strong> No refund for missed appointments without notice</li>
                <li><strong>Rescheduling:</strong> Available up to 24 hours before appointment</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">5. Payment Terms</h2>
            <p class="text-gray-700 mb-4">
                All payments are processed securely through Stripe. By booking a session, you authorize us to charge the specified amount to your payment method.
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Payments are required at time of booking</li>
                <li>Refunds follow our cancellation policy</li>
                <li>Platform commission rates are disclosed to professionals before registration</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">6. Professional Verification</h2>
            <p class="text-gray-700 mb-4">
                We verify professional credentials before approval. However, users acknowledge that:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Verification does not guarantee specific outcomes</li>
                <li>Professional relationships are between the patient and provider</li>
                <li>The platform facilitates connections but is not a party to the therapeutic relationship</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">7. Confidentiality and Privacy</h2>
            <p class="text-gray-700 mb-4">
                Please refer to our <a href="{{ route('privacy') }}" class="text-primary hover:underline">Privacy Policy</a> for detailed information about how we collect, use, and protect your data.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">8. Limitation of Liability</h2>
            <p class="text-gray-700 mb-4">
                The platform provides a marketplace service. We are not liable for:
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                <li>Quality of professional services provided</li>
                <li>Outcomes of therapeutic relationships</li>
                <li>Technical issues during video sessions</li>
                <li>Actions or omissions of professionals or patients</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">9. Dispute Resolution</h2>
            <p class="text-gray-700 mb-4">
                Users agree to report any disputes through our platform's reporting system. We will mediate in good faith but are not responsible for resolution.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">10. Termination</h2>
            <p class="text-gray-700 mb-4">
                We reserve the right to terminate or suspend accounts that violate these terms, engage in abusive behavior, or pose safety risks to the community.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">11. Changes to Terms</h2>
            <p class="text-gray-700 mb-4">
                We may update these terms periodically. Continued use of the Service after changes constitutes acceptance of updated terms.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">12. Contact Information</h2>
            <p class="text-gray-700 mb-4">
                For questions about these Terms of Service, contact us at:
            </p>
            <p class="text-gray-700">
                Email: <a href="mailto:legal@consultancy.com" class="text-primary hover:underline">legal@consultancy.com</a>
            </p>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</div>
@endsection
