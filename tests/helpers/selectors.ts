/**
 * Test selectors - centralized data-testid values for consistency
 */

export const selectors = {
    // Authentication
    auth: {
        loginEmail: "login-email",
        loginPassword: "login-password",
        loginSubmit: "login-submit",
        registerName: "register-name",
        registerEmail: "register-email",
        registerPassword: "register-password",
        registerPasswordConfirmation: "register-password-confirmation",
        registerSubmit: "register-submit",
    },

    // Doctor Profile
    profile: {
        verificationStatus: "verification-status",
        bio: "bio",
        specialization: "specialization",
        yearsOfExperience: "years-of-experience",
        languages: "languages",
        education: "education",
        certifications: "certifications",
        hourlyRate: "hourly-rate",
        profileSave: "profile-save",
    },

    // Services
    service: {
        title: "service-title",
        description: "service-description",
        duration: "service-duration",
        rate: "service-rate",
        modeOnline: "service-mode-online",
        submit: "service-submit",
    },

    // Booking
    booking: {
        bookNow: "book-now",
        confirmBooking: "booking-confirm",
    },

    // Admin
    admin: {
        verifyApprove: "verify-approve",
        verifyReject: "verify-reject",
    },
};

/**
 * Test user accounts (matching E2ETestSeeder)
 */
export const testUsers = {
    admin: {
        email: "admin@e2e.test",
        password: "password123",
    },
    patient: {
        email: "patient@e2e.test",
        password: "password123",
    },
    doctorVerified: {
        email: "doctor_verified@e2e.test",
        password: "password123",
    },
    doctorUnverified: {
        email: "doctor_unverified@e2e.test",
        password: "password123",
    },
    doctorNew: {
        email: "doctor_new@e2e.test",
        password: "password123",
    },
};
