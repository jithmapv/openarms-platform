<nav>
    <div class="container">
        <div>
            <a href="{{ route('home') }}" class="logo">{{ config('app.name', 'OpenArms') }}</a>
        </div>
        <div style="display: flex; align-items: center; gap: 20px;">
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
                    <a href="{{ route('admin.verifications.index') }}">Verifications</a>
                    <a href="{{ route('admin.reports.index') }}">Reports</a>
                @endif
                <span style="opacity: 0.9;">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="margin-left: 0; padding: 8px 16px;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
