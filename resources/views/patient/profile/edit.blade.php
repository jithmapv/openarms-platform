@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 30px;">Edit Your Profile</h1>

    <div class="card">
        <form method="POST" action="{{ route('patient.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="age_range">Age Range *</label>
                <select id="age_range" name="age_range" class="form-control" required>
                    <option value="">Select age range...</option>
                    @foreach($ageRanges as $value => $label)
                        <option value="{{ $value }}" {{ old('age_range', $profile->age_range) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('age_range')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Main Concerns * <span style="font-weight: normal; color: #6b7280;">(Select all that apply)</span></label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; margin-top: 8px;">
                    @foreach($availableConcerns as $concern)
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input
                                type="checkbox"
                                name="main_concerns[]"
                                value="{{ $concern }}"
                                {{ in_array($concern, old('main_concerns', $profile->main_concerns ?? [])) ? 'checked' : '' }}
                                style="margin-right: 8px;"
                            >
                            <span style="text-transform: capitalize;">{{ str_replace('_', ' ', $concern) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('main_concerns')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Languages * <span style="font-weight: normal; color: #6b7280;">(Select all that apply)</span></label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; margin-top: 8px;">
                    @foreach($availableLanguages as $language)
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input
                                type="checkbox"
                                name="languages[]"
                                value="{{ $language }}"
                                {{ in_array($language, old('languages', $profile->languages ?? [])) ? 'checked' : '' }}
                                style="margin-right: 8px;"
                            >
                            <span style="text-transform: capitalize;">{{ $language }}</span>
                        </label>
                    @endforeach
                </div>
                @error('languages')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="timezone">Timezone *</label>
                <select id="timezone" name="timezone" class="form-control" required>
                    <option value="">Select timezone...</option>
                    @foreach($timezones as $tz)
                        <option value="{{ $tz }}" {{ old('timezone', $profile->timezone) == $tz ? 'selected' : '' }}>
                            {{ $tz }}
                        </option>
                    @endforeach
                </select>
                @error('timezone')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">Emergency Contact (Optional)</h3>

                <div class="form-group">
                    <label class="form-label" for="emergency_contact_name">Emergency Contact Name</label>
                    <input
                        id="emergency_contact_name"
                        type="text"
                        name="emergency_contact_name"
                        class="form-control"
                        value="{{ old('emergency_contact_name', $profile->emergency_contact_name) }}"
                    >
                    @error('emergency_contact_name')
                        <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="emergency_contact_phone">Emergency Contact Phone</label>
                    <input
                        id="emergency_contact_phone"
                        type="tel"
                        name="emergency_contact_phone"
                        class="form-control"
                        value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone) }}"
                        placeholder="+1 (555) 123-4567"
                    >
                    @error('emergency_contact_phone')
                        <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Save Profile</button>
                <a href="{{ route('patient.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
