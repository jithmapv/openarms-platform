@php
    $vm = view_contract($vm ?? get_defined_vars(), required: ['currentUser', 'isAuthenticated'], defaults: []);
@endphp

<nav>
    <div class="container">
        <div>
            <a href="{{ route('home') }}" class="logo">OpenArms.</a>
        </div>

        <div class="nav-links">
            @if ($vm['isAuthenticated'])
                @if ($vm['currentUser']->isPatient())
                    <a href="{{ route('patient.dashboard') }}">Dashboard</a>
                    <a href="{{ route('patient.profile.edit') }}">My Profile</a>
                    <a href="{{ route('search.professionals') }}">Find Professionals</a>
                    <a href="{{ route('patient.prescriptions.index') }}">My Prescriptions</a>
                @elseif($vm['currentUser']->isResourcePerson())
                    <a href="{{ route('resource-person.dashboard') }}">Dashboard</a>
                    <a href="{{ route('resource-person.profile.edit') }}">My Profile</a>
                    <a href="{{ route('resource-person.services.index') }}">My Services</a>
                    <a href="{{ route('resource-person.availability.index') }}">Availability</a>
                    <a href="{{ route('resource-person.bookings.index') }}">Bookings</a>
                    <a href="{{ route('resource-person.prescriptions.index') }}">Prescriptions</a>
                    <a href="{{ route('resource-person.reviews.index') }}">Reviews</a>
                @elseif($vm['currentUser']->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.analytics') }}">Analytics</a>

                    <a href="{{ route('admin.verifications.index') }}">Verifications</a>
                    <a href="{{ route('admin.reports.index') }}">Reports</a>

                    <a href="{{ route('admin.bookings.index') }}">Bookings</a>

                    <a href="{{ route('admin.payments.index') }}">Payments</a>
                    <a href="{{ route('admin.payments.refunds') }}">Refunds</a>

                    <a href="{{ route('admin.reviews.index') }}">Reviews</a>
                    <a href="{{ route('admin.feedback.index') }}">Feedback</a>
                    <a href="{{ route('admin.settings.index') }}">Settings</a>
                @endif

                <span class="user-name">{{ $vm['currentUser']->name }}</span>

                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endif
        </div>
    </div>
</nav>
