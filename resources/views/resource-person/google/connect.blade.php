@extends('layouts.app')

@section('title', 'Connect Google Calendar')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1 style="margin-top: 0; color: #2d3748;">Connect Google Calendar</h1>

        <div style="background: #e6fffa; border: 1px solid #38b2ac; border-radius: 8px; padding: 20px; margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #234e52;">
                📅 Google Calendar Integration
            </h3>
            <p style="color: #2c7a7b; margin-bottom: 0;">
                Connecting your Google Calendar will enable automatic video meeting links for your sessions and sync your bookings to your calendar.
            </p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3 style="color: #2d3748;">Benefits:</h3>
            <ul style="color: #4a5568; line-height: 1.8;">
                <li>✅ Automatic Google Meet links for all sessions</li>
                <li>✅ Automatic calendar event creation</li>
                <li>✅ Meeting invitations sent to patients</li>
                <li>✅ Real-time updates for rescheduled bookings</li>
            </ul>
        </div>

        <div style="padding: 20px; background: #f7fafc; border-radius: 8px; margin-bottom: 30px;">
            <h4 style="margin-top: 0; color: #2d3748;">How It Works:</h4>
            <ol style="color: #4a5568; line-height: 1.8;">
                <li>Click "Connect Google Calendar" below</li>
                <li>Sign in with your Google account</li>
                <li>Grant calendar access permissions</li>
                <li>All new bookings will automatically create calendar events with Google Meet links</li>
            </ol>
        </div>

        @if(!config('services.google.client_id') || isset($configurationMissing) && $configurationMissing)
        <div style="background: #fff5f5; border: 1px solid #fc8181; border-radius: 8px; padding: 15px; margin-bottom: 30px;">
            <p style="color: #c53030; margin: 0; font-size: 14px;">
                <strong>⚠️ Configuration Required:</strong> Google OAuth credentials need to be configured. Please contact your administrator.
            </p>
        </div>
        @endif

        <div style="display: flex; gap: 15px;">
            <a href="{{ route('resource-person.dashboard') }}" class="btn btn-secondary">
                Back to Dashboard
            </a>

            @if(config('services.google.client_id') && isset($authUrl) && $authUrl)
                <a href="{{ $authUrl }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Connect Google Calendar
                </a>
            @else
                <button class="btn btn-primary" disabled style="opacity: 0.5; cursor: not-allowed;">
                    Connect Google Calendar (Setup Required)
                </button>
            @endif
        </div>        <div style="margin-top: 30px; padding: 15px; background: #f7fafc; border-radius: 8px;">
            <h4 style="margin-top: 0; color: #2d3748; font-size: 14px;">Privacy & Permissions:</h4>
            <p style="color: #4a5568; margin: 0; font-size: 13px; line-height: 1.6;">
                We only request access to create and manage calendar events. We never read your existing calendar events or personal information. You can disconnect at any time from your dashboard.
            </p>
        </div>
    </div>
</div>
@endsection
