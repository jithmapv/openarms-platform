<nav>
    <div class="container">
        <div>
            <a href="{{ route('home') }}" class="logo">OpenArms.</a>
        </div>

        <div class="nav-links">
            @auth
                @if(auth()->user()->isPatient())
                    <a href="{{ route('patient.dashboard') }}">Dashboard</a>
                    <a href="{{ route('patient.profile.edit') }}">My Profile</a>
                    <a href="{{ route('search.professionals') }}">Find Professionals</a>
                    <a href="{{ route('patient.prescriptions.index') }}">My Prescriptions</a>

                @elseif(auth()->user()->isResourcePerson())
                    <a href="{{ route('resource-person.dashboard') }}">Dashboard</a>
                    <a href="{{ route('resource-person.profile.edit') }}">My Profile</a>
                    <a href="{{ route('resource-person.services.index') }}">My Services</a>
                    <a href="{{ route('resource-person.availability.index') }}">Availability</a>
                    <a href="{{ route('resource-person.bookings.index') }}">Bookings</a>
                    <a href="{{ route('resource-person.prescriptions.index') }}">Prescriptions</a>
                    <a href="{{ route('resource-person.reviews.index') }}">Reviews</a>

                @elseif(auth()->user()->isAdmin())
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

                <span class="user-name">{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
