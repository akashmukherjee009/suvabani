@extends('frontend.layouts.app')

@section('title', 'Volunteer Page')

@push('styles')
<style>
    .volunteer-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .volunteer-inquiry-panel[hidden] {
        display: none !important;
    }

    .volunteer-glow {
        animation: volunteer-button-glow 1.8s ease-in-out infinite;
        box-shadow: 0 0 0 rgba(0, 63, 136, 0.55);
    }

    @keyframes volunteer-button-glow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(0, 63, 136, 0.55); }
        50% { box-shadow: 0 0 0 8px rgba(0, 63, 136, 0); }
    }
</style>
@endpush

@section('content')

<div class="container my-5">
    <div class="volunteer-page-header">
        <h1 class="h2 mb-0" style="color:#003f88;">Volunteer with us</h1>
        <button type="button" class="btn btn-primary volunteer-glow" id="toggleVolunteerInquiry"
                aria-controls="volunteerInquiryPanel"
                aria-expanded="{{ $errors->any() || session('inquiry_success') ? 'true' : 'false' }}">
            Interested in volunteering
        </button>
    </div>

    @if(session('inquiry_success'))
        <div class="alert alert-success text-center" role="alert">
            {{ session('inquiry_success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-5 volunteer-inquiry-panel" id="volunteerInquiryPanel"
         @if(!$errors->any() && !session('inquiry_success')) hidden @endif>
        <div class="card-body p-4">
            <h2 class="fw-bold text-primary">Volunteer inquiry</h2>
            <p class="text-muted">Share your details and our team will get back to you.</p>

            <form method="POST" action="{{ route('volunteer_inquiries.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="volunteerName" class="form-label">Name <span class="text-danger">*</span></label>
                        <input id="volunteerName" type="text" name="name" value="{{ old('name') }}" class="form-control" maxlength="255" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="volunteerMobile" class="form-label">Mobile no <span class="text-danger">*</span></label>
                        <input id="volunteerMobile" type="tel" name="mobile_no" value="{{ old('mobile_no') }}" class="form-control" maxlength="30" required>
                        @error('mobile_no') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="volunteerAlternateMobile" class="form-label">Alt mobile no <span class="text-danger">*</span></label>
                        <input id="volunteerAlternateMobile" type="tel" name="alt_mobile_no" value="{{ old('alt_mobile_no') }}" class="form-control" maxlength="30" required>
                        @error('alt_mobile_no') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="volunteerEmail" class="form-label">Email <span class="text-danger">*</span></label>
                        <input id="volunteerEmail" type="email" name="email" value="{{ old('email') }}" class="form-control" maxlength="255" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-9">
                        <label for="volunteerAddress" class="form-label">Address <span class="text-danger">*</span></label>
                        <textarea id="volunteerAddress" name="address" class="form-control" rows="3" maxlength="1000" required>{{ old('address') }}</textarea>
                        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="volunteerPinCode" class="form-label">Pin code <span class="text-danger">*</span></label>
                        <input id="volunteerPinCode" type="text" name="pin_code" value="{{ old('pin_code') }}" class="form-control" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
                        @error('pin_code') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="aadharFront" class="form-label">Aadhaar card — front side <span class="text-danger">*</span></label>
                        <input id="aadharFront" type="file" name="aadhar_front" class="form-control" accept="image/jpeg,image/png,image/webp" data-accepted-types="image/jpeg,image/png,image/webp" data-preview="aadharFrontPreview" required>
                        <img id="aadharFrontPreview" class="img-thumbnail mt-2 d-none" alt="Aadhaar front preview" style="max-height:160px;">
                        <small class="form-text text-muted">JPG, PNG or WEBP; up to 5 MB.</small>
                        @error('aadhar_front') <small class="text-danger d-block">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="aadharBack" class="form-label">Aadhaar card — back side <span class="text-danger">*</span></label>
                        <input id="aadharBack" type="file" name="aadhar_back" class="form-control" accept="image/jpeg,image/png,image/webp" data-accepted-types="image/jpeg,image/png,image/webp" data-preview="aadharBackPreview" required>
                        <img id="aadharBackPreview" class="img-thumbnail mt-2 d-none" alt="Aadhaar back preview" style="max-height:160px;">
                        <small class="form-text text-muted">JPG, PNG or WEBP; up to 5 MB.</small>
                        @error('aadhar_back') <small class="text-danger d-block">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="volunteerPanCard" class="form-label">PAN card <span class="text-danger">*</span></label>
                        <input id="volunteerPanCard" type="file" name="pan_card" class="form-control" accept=".jpg,.jpeg,.png,.pdf" data-accepted-types="image/jpeg,image/png,application/pdf" required>
                        @error('pan_card') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="volunteerImage" class="form-label">Profile photograph <span class="text-danger">*</span></label>
                        <input id="volunteerImage" type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" data-accepted-types="image/jpeg,image/png,image/webp" data-preview="volunteerImagePreview" required>
                        <img id="volunteerImagePreview" class="img-thumbnail mt-2 d-none" alt="Profile photo preview" style="max-height:160px;">
                        @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4 volunteer-glow">Submit Inquiry</button>
            </form>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6 text-center">
            <input type="text" id="search" placeholder="Search by name or designation..." 
                   class="form-control form-control-lg shadow-sm w-100" onkeyup="searchVolunteer()">
        </div>
    </div>

    <!-- VOLUNTEER LIST -->
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color: #003f88;">Our Volunteers</h2>
    </div>

    @if($volunteers->isEmpty())
        <p class="text-center text-muted">No volunteers found.</p>
    @else
        <div class="row g-4" id="volunteerContainer">
            @foreach($volunteers as $v)
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 volunteer-card">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        @if($v->profile_pic)
                            <img src="{{ asset('storage/'.$v->profile_pic) }}" 
                                 class="card-img-top" style="height:200px;object-fit:cover;"
                                 alt="{{ $v->name }}">
                        @else
                            <img src="{{ asset('assests/images/default-user.png') }}" 
                                 class="card-img-top" style="height:200px;object-fit:cover;"
                                 alt="{{ $v->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary">{{ $v->name }}</h5>
                            <p class="card-text mb-1 text-muted fst-italic">{{ $v->designation ?? '' }}</p>

                            @if($v->profile_pic)
                                <a href="{{ asset('storage/'.$v->profile_pic) }}"
                                   download="{{ Str::slug($v->name) }}-id-card"
                                   class="btn btn-sm btn-outline-primary mt-2"
                                   style="border-radius:20px; font-size:13px;">
                                    ⬇ Download ID Card
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.querySelectorAll('#volunteerInquiryPanel input[type="file"]').forEach(input => {
    let previewUrl = null;
    input.addEventListener('change', () => {
        input.setCustomValidity('');
        const file = input.files[0];
        const preview = document.getElementById(input.dataset.preview);
        if (previewUrl) URL.revokeObjectURL(previewUrl);

        if (file && !input.dataset.acceptedTypes.split(',').includes(file.type)) {
            input.setCustomValidity('Choose a file in one of the accepted formats.');
        } else if (file && file.size > 5 * 1024 * 1024) {
            input.setCustomValidity('Each uploaded file must be 5 MB or smaller.');
        }

        if (preview) {
            if (file && file.type.startsWith('image/')) {
                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.classList.remove('d-none');
            } else {
                preview.removeAttribute('src');
                preview.classList.add('d-none');
                previewUrl = null;
            }
        }
    });
});
</script>
<script>
function searchVolunteer(){
    const input = document.getElementById('search').value.toLowerCase();
    const cards = document.querySelectorAll('.volunteer-card');

    cards.forEach(card => {
        const name = card.querySelector('h5').innerText.toLowerCase();
        const designation = card.querySelector('p') ? card.querySelector('p').innerText.toLowerCase() : '';
        if(name.includes(input) || designation.includes(input)){
            card.style.display = "";
        } else {
            card.style.display = "none";
        }
    });
}
</script>
<script>
const volunteerInquiryToggle = document.getElementById('toggleVolunteerInquiry');
const volunteerInquiryPanel = document.getElementById('volunteerInquiryPanel');

volunteerInquiryToggle?.addEventListener('click', function () {
    const isHidden = volunteerInquiryPanel.hasAttribute('hidden');
    volunteerInquiryPanel.toggleAttribute('hidden', !isHidden);
    this.setAttribute('aria-expanded', String(isHidden));

    if (isHidden) {
        volunteerInquiryPanel.querySelector('input, textarea')?.focus();
    }
});
</script>
@endpush