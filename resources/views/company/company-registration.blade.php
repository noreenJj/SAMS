<x-app-layout>
    <title>Register Company | {{ env('APP_NAME', 'SAMS') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/company-create.css') }}?v=20261222d">

    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i> Home</a></li>
                <li><a href="{{ route('companies.index') }}">Companies</a></li>
                <li class="active">Register company</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content company-create">
        <div class="cc-hero">
            <h1>Register a company</h1>
            <p>Add the company profile used for exhibition participation, permits, and communication. Required fields are marked with an asterisk.</p>
        </div>

        @if (session('fail'))
            <div class="cc-alert error">{{ session('fail') }}</div>
        @endif

        <div class="cc-alert error" id="formErrorSummary" hidden>
            Please correct the highlighted fields and try again.
        </div>

        @if ($errors->any())
            <div class="cc-alert error">
                Please correct the highlighted fields and try again.
            </div>
        @endif

        <form action="{{ route('register_company') }}" method="POST" enctype="multipart/form-data" id="companyCreateForm" novalidate>
            @csrf
            <input type="hidden" name="TSRN" value="">

            <div class="cc-form">
                <div class="cc-field full">
                    <label for="companyLogo">Company logo</label>
                    <div class="cc-logo">
                        <div class="cc-logo-preview" id="logoPreview">No logo</div>
                        <div class="cc-drop">
                            <strong>Upload a PNG, JPG, or JPEG file</strong>
                            <span class="cc-help">Maximum size 2 MB.</span>
                            <input type="file" name="companyLogo" id="companyLogo" class="form-control {{ $errors->has('companyLogo') ? 'is-invalid' : '' }}" accept=".png,.jpg,.jpeg,image/png,image/jpeg">
                            <span class="cc-error" data-error-for="companyLogo">@error('companyLogo'){{ $message }}@enderror</span>
                        </div>
                    </div>
                </div>

                <div class="cc-grid">
                    <div class="cc-field">
                        <label for="company_name">Company / business name <span class="cc-required">*</span></label>
                        <input type="text" name="company_name" id="company_name" class="form-control {{ $errors->has('company_name') ? 'is-invalid' : '' }}" placeholder="e.g. TanTrade Supplies Ltd" value="{{ old('company_name') }}" required>
                        <span class="cc-error" data-error-for="company_name">@error('company_name'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="company_email">Company email <span class="cc-required">*</span></label>
                        <input type="email" name="company_email" id="company_email" class="form-control {{ $errors->has('company_email') ? 'is-invalid' : '' }}" placeholder="info@company.co.tz" value="{{ old('company_email') }}" required>
                        <span class="cc-error" data-error-for="company_email">@error('company_email'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="company_phone">Company phone <span class="cc-required">*</span></label>
                        <input type="text" name="company_phone" id="company_phone" class="form-control {{ $errors->has('company_phone') ? 'is-invalid' : '' }}" placeholder="255712345678" value="{{ old('company_phone') }}" required>
                        <span class="cc-help">Start with the country code, for example 255, 254, or 257. Do not include +.</span>
                        <span class="cc-error" data-error-for="company_phone">@error('company_phone'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="company_address">Company address <span class="cc-required">*</span></label>
                        <input type="text" name="company_address" id="company_address" class="form-control {{ $errors->has('company_address') ? 'is-invalid' : '' }}" placeholder="Street, city, country" value="{{ old('company_address') }}" required>
                        <span class="cc-error" data-error-for="company_address">@error('company_address'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="website">Company website</label>
                        <input type="text" name="website" id="website" class="form-control {{ $errors->has('website') ? 'is-invalid' : '' }}" placeholder="https://tantrade.go.tz" value="{{ old('website') }}">
                        <span class="cc-error" data-error-for="website">@error('website'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="searchSectors">Company sector</label>
                        <select id="searchSectors" name="company_sector" class="form-control cc-select {{ $errors->has('company_sector') ? 'is-invalid' : '' }}" data-placeholder="Search sector">
                            <option value=""></option>
                            @foreach ($sectors as $sector)
                                <option value="{{ $sector->sectorID }}" {{ old('company_sector') == $sector->sectorID ? 'selected' : '' }}>{{ $sector->sectorName }}</option>
                            @endforeach
                        </select>
                        <span class="cc-error" data-error-for="searchSectors">@error('company_sector'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="searchCountry">Country <span class="cc-required">*</span></label>
                        <select id="searchCountry" name="companyLocation" class="form-control cc-select {{ $errors->has('companyLocation') || $errors->has('country') ? 'is-invalid' : '' }}" data-placeholder="Search country" required>
                            <option value=""></option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->country_name }}" {{ old('companyLocation') == $country->country_name ? 'selected' : '' }}>{{ $country->country_name }}</option>
                            @endforeach
                        </select>
                        <span class="cc-error" data-error-for="searchCountry">@error('companyLocation'){{ $message }}@enderror @error('country'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="company_category">Company category <span class="cc-required">*</span></label>
                        <select id="company_category" name="company_category" class="form-control cc-select {{ $errors->has('company_category') ? 'is-invalid' : '' }}" data-placeholder="Search category" required>
                            <option value=""></option>
                            <option value="Individuals" {{ old('company_category') == 'Individuals' ? 'selected' : '' }}>Individuals</option>
                            <option value="Small Traders" {{ old('company_category') == 'Small Traders' ? 'selected' : '' }}>Small Traders</option>
                            <option value="Medium-Sized Enterprises" {{ old('company_category') == 'Medium-Sized Enterprises' ? 'selected' : '' }}>Medium-Sized Enterprises</option>
                            <option value="Large Corporates" {{ old('company_category') == 'Large Corporates' ? 'selected' : '' }}>Large Corporates</option>
                            <option value="Government Insititution" {{ old('company_category') == 'Government Insititution' ? 'selected' : '' }}>Government Institution</option>
                        </select>
                        <span class="cc-error" data-error-for="company_category">@error('company_category'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="originality">Company type / originality <span class="cc-required">*</span></label>
                        <select id="originality" name="originality" class="form-control cc-select {{ $errors->has('originality') ? 'is-invalid' : '' }}" data-placeholder="Search company type" required>
                            <option value=""></option>
                            <option value="DOMESTIC" {{ old('originality') == 'DOMESTIC' ? 'selected' : '' }}>Domestic company</option>
                            <option value="FOREIGN" {{ old('originality') == 'FOREIGN' ? 'selected' : '' }}>Foreign company</option>
                            <option value="JOINT_VENTURE" {{ old('originality') == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint venture</option>
                        </select>
                        <span class="cc-error" data-error-for="originality">@error('originality'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="registrationNo">Business / company registration number</label>
                        <input type="text" name="registrationNo" id="registrationNo" class="form-control {{ $errors->has('registrationNo') ? 'is-invalid' : '' }}" placeholder="Registration number" value="{{ old('registrationNo') }}">
                        <span class="cc-error" data-error-for="registrationNo">@error('registrationNo'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="companyTin">Tax Identification Number (TIN)</label>
                        <input type="text" name="TIN" id="companyTin" class="form-control {{ $errors->has('TIN') ? 'is-invalid' : '' }}" placeholder="9-digit TIN" value="{{ old('TIN') }}" maxlength="20">
                        <span class="cc-error" data-error-for="companyTin">@error('TIN'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="hasOtherCompanies">Other companies under this profile <span class="cc-required">*</span></label>
                        <select id="hasOtherCompanies" name="hasOtherCompanies" class="form-control cc-select {{ $errors->has('hasOtherCompanies') ? 'is-invalid' : '' }}" data-placeholder="Search option" required>
                            <option value=""></option>
                            <option value="YES" {{ old('hasOtherCompanies') == 'YES' ? 'selected' : '' }}>Yes, other companies will participate under this profile</option>
                            <option value="NO" {{ old('hasOtherCompanies') == 'NO' ? 'selected' : '' }}>No, only this company will participate under this profile</option>
                        </select>
                        <span class="cc-error" data-error-for="hasOtherCompanies">@error('hasOtherCompanies'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="personalName">Contact person name <span class="cc-required">*</span></label>
                        <input type="text" name="personalName" id="personalName" class="form-control {{ $errors->has('personalName') ? 'is-invalid' : '' }}" placeholder="Full name" value="{{ old('personalName') }}" required>
                        <span class="cc-error" data-error-for="personalName">@error('personalName'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="personalTitle">Title</label>
                        <input type="text" name="personalTitle" id="personalTitle" class="form-control {{ $errors->has('personalTitle') ? 'is-invalid' : '' }}" placeholder="e.g. Managing Director" value="{{ old('personalTitle') }}">
                        <span class="cc-error" data-error-for="personalTitle">@error('personalTitle'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="personalEmail">Contact email</label>
                        <input type="email" name="personalEmail" id="personalEmail" class="form-control {{ $errors->has('personalEmail') ? 'is-invalid' : '' }}" placeholder="name@company.co.tz" value="{{ old('personalEmail') }}">
                        <span class="cc-error" data-error-for="personalEmail">@error('personalEmail'){{ $message }}@enderror</span>
                    </div>
                    <div class="cc-field">
                        <label for="personalPhone">Contact phone</label>
                        <input type="text" name="personalPhone" id="personalPhone" class="form-control {{ $errors->has('personalPhone') ? 'is-invalid' : '' }}" placeholder="255712345678" value="{{ old('personalPhone') }}">
                        <span class="cc-error" data-error-for="personalPhone">@error('personalPhone'){{ $message }}@enderror</span>
                    </div>
                </div>

                <div class="cc-terms {{ $errors->has('isAcceptedTerms') ? 'is-invalid' : '' }}">
                    <input type="checkbox" name="isAcceptedTerms" id="isAcceptedTerms" value="1" {{ old('isAcceptedTerms') ? 'checked' : '' }} required>
                    <label for="isAcceptedTerms">
                        I confirm that the company details are accurate and I agree to the
                        <a href="{{ route('terms_and_condition.index') }}" target="_blank" rel="noopener">Terms and Conditions</a>.
                    </label>
                    <span class="cc-error" data-error-for="isAcceptedTerms">@error('isAcceptedTerms'){{ $message }}@enderror</span>
                </div>

                <div class="cc-actions">
                    <a href="{{ route('companies.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="submitButton">
                        Complete registration <i class="icon-arrow-right13"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>

<script>
    $(document).ready(function () {
        $('.cc-select').each(function () {
            var $select = $(this);
            $select.select2({
                width: '100%',
                placeholder: $select.data('placeholder'),
                allowClear: !$select.prop('required'),
                minimumResultsForSearch: 0
            });
        });

        $(document).on('select2:open', function () {
            window.setTimeout(function () {
                var searchField = document.querySelector('.select2-container--open .select2-search__field');
                if (searchField) {
                    searchField.focus();
                }
            }, 0);
        });

        const form = document.getElementById('companyCreateForm');
        const summary = document.getElementById('formErrorSummary');
        const logoInput = document.getElementById('companyLogo');
        const logoPreview = document.getElementById('logoPreview');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^\d{12,}$/;
        const tinPattern = /^\d{9}$/;
        const websitePattern = /^(https?:\/\/)?([a-z0-9-]+\.)+[a-z]{2,}(\/\S*)?$/i;
        const allowedLogoTypes = ['image/png', 'image/jpeg', 'image/jpg'];

        function errorNode(field) {
            return form.querySelector('[data-error-for="' + field.id + '"]');
        }

        function setInvalid(field, message) {
            field.classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
            if (field.classList.contains('cc-select')) {
                $(field).next('.select2-container').addClass('is-invalid');
            }
            if (field.id === 'isAcceptedTerms') {
                field.closest('.cc-terms').classList.add('is-invalid');
            }
            const node = errorNode(field);
            if (node) {
                node.textContent = message;
            }
        }

        function clearInvalid(field) {
            field.classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
            if (field.classList.contains('cc-select')) {
                $(field).next('.select2-container').removeClass('is-invalid');
            }
            if (field.id === 'isAcceptedTerms') {
                field.closest('.cc-terms').classList.remove('is-invalid');
            }
            const node = errorNode(field);
            if (node) {
                node.textContent = '';
            }
        }

        function validateLogo(showEmpty) {
            const file = logoInput.files[0];
            if (!file) {
                if (showEmpty) {
                    clearInvalid(logoInput);
                }
                return true;
            }
            const extension = (file.name.split('.').pop() || '').toLowerCase();
            const typeOk = allowedLogoTypes.indexOf(file.type) !== -1 || ['png', 'jpg', 'jpeg'].indexOf(extension) !== -1;
            if (!typeOk) {
                setInvalid(logoInput, 'Upload a PNG, JPG, or JPEG logo.');
                return false;
            }
            if (file.size > 2 * 1024 * 1024) {
                setInvalid(logoInput, 'The logo must be 2 MB or smaller.');
                return false;
            }
            clearInvalid(logoInput);
            return true;
        }

        function validateField(field) {
            const value = (field.type === 'checkbox') ? field.checked : String(field.value || '').trim();

            if (field.id === 'companyLogo') {
                return validateLogo(true);
            }

            if (field.id === 'isAcceptedTerms') {
                if (!field.checked) {
                    setInvalid(field, 'Accept the Terms and Conditions to continue.');
                    return false;
                }
                clearInvalid(field);
                return true;
            }

            if (field.required && !value) {
                const messages = {
                    company_name: 'Enter the company or business name.',
                    company_email: 'Enter the company email.',
                    company_phone: 'Enter the company phone number.',
                    company_address: 'Enter the company address.',
                    searchCountry: 'Select the country.',
                    company_category: 'Select the company category.',
                    originality: 'Select the company type.',
                    hasOtherCompanies: 'Select whether other companies participate under this profile.',
                    personalName: 'Enter the contact person name.'
                };
                setInvalid(field, messages[field.id] || 'This field is required.');
                return false;
            }

            if (!value) {
                clearInvalid(field);
                return true;
            }

            if ((field.id === 'company_email' || field.id === 'personalEmail') && !emailPattern.test(value)) {
                setInvalid(field, 'Enter a valid email address.');
                return false;
            }

            if ((field.id === 'company_phone' || field.id === 'personalPhone')) {
                if (!/^\d+$/.test(value)) {
                    setInvalid(field, 'Use numbers only, starting with the country code.');
                    return false;
                }
                if (!phonePattern.test(value)) {
                    setInvalid(field, 'Enter at least 12 digits, starting with the country code.');
                    return false;
                }
            }

            if (field.id === 'website' && !websitePattern.test(value)) {
                setInvalid(field, 'Enter a valid website address.');
                return false;
            }

            if (field.id === 'companyTin' && !tinPattern.test(value)) {
                setInvalid(field, 'Enter a 9-digit TIN.');
                return false;
            }

            clearInvalid(field);
            return true;
        }

        function validateForm() {
            const fields = form.querySelectorAll('input, select');
            let firstInvalid = null;
            fields.forEach(function (field) {
                if (field.type === 'hidden' || field.type === 'submit') {
                    return;
                }
                if (!validateField(field) && !firstInvalid) {
                    firstInvalid = field;
                }
            });
            return firstInvalid;
        }

        logoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!validateLogo(true)) {
                this.value = '';
                logoPreview.textContent = 'No logo';
                return;
            }
            if (!file) {
                logoPreview.textContent = 'No logo';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (event) {
                logoPreview.innerHTML = '<img src="' + event.target.result + '" alt="Company logo preview">';
            };
            reader.readAsDataURL(file);
        });

        form.querySelectorAll('input, select').forEach(function (field) {
            if (field.type === 'hidden') {
                return;
            }
            const eventName = (field.tagName === 'SELECT' || field.type === 'checkbox' || field.type === 'file') ? 'change' : 'blur';
            field.addEventListener(eventName, function () {
                validateField(field);
            });
            if (field.tagName !== 'SELECT' && field.type !== 'checkbox' && field.type !== 'file') {
                field.addEventListener('input', function () {
                    if (field.classList.contains('is-invalid')) {
                        validateField(field);
                    }
                });
            }
        });

        $('.cc-select').on('change', function () {
            validateField(this);
        });

        form.addEventListener('submit', function (event) {
            const firstInvalid = validateForm();
            if (firstInvalid) {
                event.preventDefault();
                summary.hidden = false;
                const focusTarget = firstInvalid.classList.contains('cc-select')
                    ? $(firstInvalid).next('.select2-container').find('.select2-selection')[0]
                    : firstInvalid;
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (focusTarget && typeof focusTarget.focus === 'function') {
                    focusTarget.focus();
                }
                return;
            }
            summary.hidden = true;
            document.getElementById('submitButton').disabled = true;
        });
    });
</script>
