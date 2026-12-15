
@extends('layouts.app')

@section('title', 'Apply - ' . $job->title)

@section('content')

<section class="min-h-screen bg-slate-50 py-8 md:py-12">

    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        <!-- Back Navigation -->
        <a href="{{ route('careers') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-7">
            <span class="text-lg">←</span>
            Back to Open Opportunities
        </a>

        <!-- Hero Header -->
        
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-7 md:p-10 mb-8 shadow-soft">

    <div class="absolute -right-20 -top-24 w-80 h-80 bg-brand-400/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -left-16 w-80 h-80 bg-brand-300/20 rounded-full blur-3xl"></div>

    <div class="relative z-10">

        <div class="flex flex-wrap items-center gap-3 mb-6">

            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-white text-xs font-bold tracking-wide uppercase">
                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                We're Hiring
            </span>

            <span class="text-brand-100 text-xs font-medium">
                Nuog Housing Payments
            </span>

        </div>

        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight leading-tight">
            Your Next Chapter<br>
            <span class="text-brand-300">Starts Here.</span>
        </h1>

        <p class="text-brand-100 mt-4 max-w-xl text-sm md:text-base leading-relaxed">
            We're excited to learn more about you. Share your details and take the first step towards joining our growing team.
        </p>

        <!-- Job Information -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-9">

            <div class="bg-white/10 border border-white/15 rounded-2xl p-4">
                <p class="text-brand-200 text-xs mb-2">Department</p>
                <p class="text-white font-semibold text-sm">{{ $job->department }}</p>
            </div>

            <div class="bg-white/10 border border-white/15 rounded-2xl p-4">
                <p class="text-brand-200 text-xs mb-2">Location</p>
                <p class="text-white font-semibold text-sm">{{ $job->district }}, {{ $job->state }}</p>
            </div>

            <div class="bg-white/10 border border-white/15 rounded-2xl p-4">
                <p class="text-brand-200 text-xs mb-2">Designation</p>
                <p class="text-white font-semibold text-sm">{{ $job->designation }}</p>
            </div>

            <div class="bg-white/10 border border-white/15 rounded-2xl p-4">
                <p class="text-brand-200 text-xs mb-2">Position</p>
                <p class="text-white font-semibold text-sm">{{ $job->title }}</p>
            </div>

        </div>
    </div>
</div>


        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-2xl p-5 mb-7">
                <div class="flex gap-3">
                    <span class="text-red-600 text-xl">⚠</span>
                    <div>
                        <h3 class="font-bold text-red-800">Please correct the following errors</h3>
                        <ul class="list-disc pl-5 mt-2 text-sm text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form Introduction -->
        <div class="mb-7">
            <h2 class="text-2xl font-extrabold text-slate-900">Application Form</h2>
            <p class="text-sm text-slate-500 mt-1">
                Please provide accurate information to help us process your application.
            </p>
        </div>

        <form id="applicationForm"
              action="{{ route('careers.apply.store', $job) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <!-- SECTION 01: DOCUMENTS -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-number">01</div>
                    <div>
                        <h2>Documents & Photograph</h2>
                        <p>Upload your latest resume and photograph.</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">

                    <!-- Photo -->
                    <div>
                        <label class="field-label">Candidate Photograph</label>

                        <label class="upload-box">

                            <span class="upload-icon">📷</span>

                            <span class="font-bold text-slate-800 text-sm">
                                Upload your photo
                            </span>

                            <span class="text-xs text-slate-400 mt-1">
                                JPG, PNG or WEBP · Max 5MB
                            </span>

                            <input type="file"
                                   name="photo"
                                   accept="image/*"
                                   class="upload-input"
                                   onchange="showFileName(this, 'photoName')">

                            <span id="photoName" class="file-name"></span>
                        </label>
                    </div>

                    <!-- Resume -->
                    <div>
                        <label class="field-label">Resume / CV</label>

                        <label class="upload-box">

                            <span class="upload-icon">📄</span>

                            <span class="font-bold text-slate-800 text-sm">
                                Upload your resume
                            </span>

                            <span class="text-xs text-slate-400 mt-1">
                                PDF, DOC or DOCX · Max 10MB
                            </span>

                            <input type="file"
                                   name="resume"
                                   accept=".pdf,.doc,.docx"
                                   class="upload-input"
                                   onchange="showFileName(this, 'resumeName')">

                            <span id="resumeName" class="file-name"></span>
                        </label>
                    </div>

                </div>
            </div>

            <!-- SECTION 02: PERSONAL DETAILS -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-number">02</div>
                    <div>
                        <h2>Personal & Contact Details</h2>
                        <p>Tell us a little about yourself.</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-x-6 gap-y-5">

                    <div>
                        <label class="field-label">
                            Full Name <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               class="form-input"
                               required>
                    </div>
                    <div>
                        <label class="field-label">
                            Phone Number <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="Enter your phone number"
                               class="form-input"
                               required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="field-label">
                            Email Address <span class="required">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email address"
                               class="form-input"
                               required>
                    </div>

                </div>
            </div>

            <!-- SECTION 03: EXPERIENCE -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-number">03</div>
                    <div>
                        <h2>Experience & Qualifications</h2>
                        <p>Share your educational and professional background.</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-x-6 gap-y-5">

                    <div>
                        <label class="field-label">Highest Qualification</label>
                        <input type="text"
                               name="qualification"
                               value="{{ old('qualification') }}"
                               placeholder="e.g. B.Com, MBA, B.Tech"
                               class="form-input">
                    </div>

                    <div>
                        <label class="field-label">Current CTC (₹ Lakh / Year)</label>
                        <input type="text"
                               name="current_ctc"
                               value="{{ old('current_ctc') }}"
                               placeholder="e.g. 3.5"
                               class="form-input">
                    </div>

                    <div>
                        <label class="field-label">Expected CTC (₹ Lakh / Year)</label>
                        <input type="text"
                               name="expected_ctc"
                               value="{{ old('expected_ctc') }}"
                               placeholder="e.g. 5.0"
                               class="form-input">
                    </div>

                </div>
            </div>

            <!-- SECTION 04: FIELD READINESS -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-number">04</div>
                    <div>
                        <h2>Field Readiness</h2>
                        <p>A few additional details about your availability.</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">

                    <label class="check-card">
                        <input type="checkbox"
                               name="has_two_wheeler"
                               value="1"
                               {{ old('has_two_wheeler') ? 'checked' : '' }}
                               class="check-input">

                        <span class="check-icon">🏍️</span>

                        <span class="flex-1">
                            <span class="block font-bold text-sm text-slate-800">
                                Two-Wheeler Availability
                            </span>
                            <span class="block text-xs text-slate-500 mt-1 leading-relaxed">
                                Do you own or have daily access to a two-wheeler?
                            </span>
                        </span>

                        <span class="check-indicator"></span>
                    </label>

                    <label class="check-card">
                        <input type="checkbox"
                               name="has_driving_license"
                               value="1"
                               {{ old('has_driving_license') ? 'checked' : '' }}
                               class="check-input">

                        <span class="check-icon">🪪</span>

                        <span class="flex-1">
                            <span class="block font-bold text-sm text-slate-800">
                                Valid Driving License
                            </span>
                            <span class="block text-xs text-slate-500 mt-1 leading-relaxed">
                                Do you hold a valid Indian driving license?
                            </span>
                        </span>

                        <span class="check-indicator"></span>
                    </label>

                </div>
            </div>

            <!-- SUBMIT SECTION -->
            <div class="form-card">

                <div class="flex items-start gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        🔒
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">
                            Your Information is Secure
                        </h3>

                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Your information and documents will be shared securely with the Nuog Housing Payments recruitment team for application processing.
                        </p>
                    </div>
                </div>

                <div class="pt-5 border-t border-slate-100">

                    <button type="submit"
                            id="submitBtn"
                            class="submit-btn">

                        <span id="submitText">Submit Application</span>
                        <span id="submitIcon">→</span>

                    </button>

                    <p class="text-center text-xs text-slate-400 mt-4">
                        Thank you for your interest in joining our team.
                    </p>

                </div>

            </div>

        </form>

    </div>
</section>

<style>
    /* Form Cards */
    .form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 2px 15px -3px rgba(0, 0, 0, 0.07),
                0 10px 20px -2px rgba(0, 0, 0, 0.04);
}

    .form-card:hover {
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.045);
    }

    /* Section Heading */
    .section-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
    }

    .section-number {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading h2 {
    color: #0f172a;
    font-size: 18px;
    font-weight: 800;
}

    .section-heading p {
    color: #64748b;
    font-size: 13px;
}

    /* Labels */
    .field-label {
    display: block;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 9px;
}

    .required {
        color: #ef4444;
    }

    /* Inputs */
    .form-input {
    width: 100%;
    min-height: 49px;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #f8fafc;
    color: #0f172a;
    font-size: 13px;
    outline: none;
    transition: all 0.2s ease;
}

    .form-input::placeholder {
    color: #94a3b8;
}


    .form-input:hover {
        border-color: #cbd5e1;
    }

    .form-input:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.09);
}

    /* Upload Boxes */
    .upload-box {
        position: relative;
        min-height: 175px;
        padding: 24px 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        border-radius: 17px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .upload-box:hover {
        background: #eff6ff;
        border-color: #3b82f6;
    }

    .upload-icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2ff;
        border-radius: 14px;
        font-size: 23px;
        margin-bottom: 12px;
    }

    .upload-input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-name {
        color: #2563eb;
        font-size: 11px;
        font-weight: 700;
        margin-top: 10px;
        max-width: 100%;
        overflow-wrap: anywhere;
        position: relative;
        z-index: 1;
        pointer-events: none;
    }

    /* Readiness Cards */
    .check-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .check-card:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .check-input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .check-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        border-radius: 13px;
        font-size: 20px;
    }

    .check-indicator {
        width: 21px;
        height: 21px;
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .check-input:checked ~ .check-indicator {
        background: #2563eb;
        border-color: #2563eb;
        position: relative;
    }

    .check-input:checked ~ .check-indicator::after {
        content: '✓';
        position: absolute;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .check-card:has(.check-input:checked) {
        background: #eff6ff;
        border-color: #60a5fa;
    }

    .check-input:focus-visible ~ .check-indicator {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    /* Submit Button */
    .submit-btn {
    width: 100%;
    min-height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    border-radius: 14px;
    background: #2563eb;
    color: #ffffff;
    font-size: 14px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.18);
    transition: all 0.2s ease;
}

    .submit-btn:hover:not(:disabled) {
    background: #1d4ed8;
    transform: translateY(-2px);
}

    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    @media (max-width: 640px) {
        .form-card {
        padding: 20px 17px;
        border-radius: 19px;
    }

        .section-heading {
            gap: 12px;
            margin-bottom: 23px;
        }

        .section-number {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            font-size: 14px;
        }

        .section-heading h2 {
            font-size: 16px;
        }

        .upload-box {
            min-height: 155px;
        }
    }
</style>

<script>
    function showFileName(input, targetId) {
        const target = document.getElementById(targetId);

        if (input.files && input.files.length > 0) {
            target.textContent = '✓ ' + input.files[0].name;
        } else {
            target.textContent = '';
        }
    }

    document.getElementById('applicationForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');

        btn.disabled = true;

        document.getElementById('submitText').textContent = 'Submitting Application...';
        document.getElementById('submitIcon').textContent = '⏳';
    });
</script>

@endsection
