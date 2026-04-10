@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- ১. সংরক্ষিত তথ্যের টেবিল ভিউ --}}
    @if ($employee)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-3">
                <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-person-badge me-2"></i>ব্যক্তিগত তথ্যের তালিকা</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">ছবি</th>
                                <th>নাম ও অভিভাবক</th>
                                <th>এনআইডি</th>
                                <th>স্থায়ী ঠিকানা</th>
                                <th>জন্ম তারিখ</th>
                                <th class="text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <img src="{{ $employee->photo ? asset('storage/' . $employee->photo) : asset('default-avatar.png') }}"
                                        class="rounded-circle border" width="45" height="45"
                                        style="object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ auth()->user()->name_ban }}</div>
                                    <div class="small text-muted">পিতা: {{ $employee->father_name_bn }}</div>
                                    <div class="small text-muted">মাতা: {{ $employee->mother_name_bn }}</div>
                                </td>
                                <td class="small">
                                    <div>এন আই ডি: {{ $employee->nid }}</div>
                                    <div>ইটিন নম্বর: {{ $employee->etin_number }}</div>
                                    <div>বিকল্প মোবাইল: {{ $employee->alternate_mobile }}</div>
                                </td>
                                <td class="small text-wrap" style="max-width: 200px;">
                                    <div class="small text-muted">ঠিকানা: {{ $employee->permanent_address_bn }}</div>
                                    <div class="small text-muted">জেলা:
                                        {{ $employee->permanentDistrict->district_name_bn ?? '' }}</div>
                                    <div class="small text-muted">উপজেলা: {{ $employee->upazila->name_bn ?? 'ঠিকানা নেই' }}
                                    </div>
                                </td>
                                <td class="small">
                                    {{ $employee->birth_date }}<br>
                                    {{ $employee->gender == 'male' ? 'পুরুষ' : 'মহিলা' }}<br>
                                    {{ $employee->religion }}
                                </td>
                                {{--  --}}

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">



                                        <a href="#input-form-section" class="btn btn-sm btn-outline-success rounded-circle"
                                            title="এডিট">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('employee.job.personal-info.delete', $employee->id) }}"
                                            method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"
                                                title="ডিলিট">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>


                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info shadow-sm border-0 mb-4">
            <i class="bi bi-info-circle me-2"></i>কোনো তথ্য সংরক্ষিত নেই।
        </div>
    @endif

    {{-- ২. ইনপুট ফর্ম (Create/Update using single Store Route) --}}
    <main class="col-12 content-wrapper" id="input-form-section">
        <div class="card main-card shadow-sm border-0 {{ $employee ? 'border-top border-success' : '' }}"
            style="border-width: 3px !important;">
            <div class="card-body p-3 p-md-4">
                {{-- @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4"
                        style="border-left: 5px solid #dc3545 !important;">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li><i class="bi bi-exclamation-circle me-2"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}

                {{-- Unified Store Route --}}
                <form action="{{ route('employee.job.personal-info.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    {{-- Hidden ID field if updating --}}
                    @if ($employee)
                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    @endif

                    <h6 class="form-section-title mb-4 text-primary fw-bold">
                        <i class="bi {{ $employee ? 'bi-pencil-square' : 'bi-person-plus-fill' }} me-2"></i>
                        {{ $employee ? 'ব্যক্তিগত তথ্য পরিবর্তন করুন' : 'ব্যক্তিগত ও পারিবারিক তথ্য প্রদান করুন' }}
                    </h6>

                    <div class="row mb-4 flex-column-reverse flex-md-row">
                        <div class="col-md-9">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label">নাম (বাংলা)</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ auth()->user()->name_ban }}" readonly>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">নাম (ইংরেজি)</label>
                                    <input type="text" class="form-control bg-light"
                                        value="{{ auth()->user()->name_eng }}" readonly>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label @error('father_name_bn') is-invalid @enderror">পিতার নাম
                                        (বাংলা) <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name_bn" class="form-control"
                                        value="{{ old('father_name_bn', $employee->father_name_bn ?? '') }}" required>
                                    @error('father_name_bn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label @error('father_name_en') is-invalid @enderror">পিতার নাম
                                        (ইংরেজি) <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name_en" class="form-control"
                                        value="{{ old('father_name_en', $employee->father_name_en ?? '') }}" required>
                                    @error('father_name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label @error('mother_name_bn') is-invalid @enderror">মাতার নাম
                                        (বাংলা) <span class="text-danger">*</span></label>
                                    <input type="text" name="mother_name_bn" class="form-control"
                                        value="{{ old('mother_name_bn', $employee->mother_name_bn ?? '') }}" required>
                                    @error('mother_name_bn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">মাতার নাম (ইংরেজি) <span class="text-danger">*</span></label>
                                    <input type="text" name="mother_name_en" class="form-control"
                                        value="{{ old('mother_name_en', $employee->mother_name_en ?? '') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label @error('birth_date') is-invalid @enderror">জন্ম তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" class="form-control"
                                        value="{{ old('birth_date', $employee->birth_date ?? '') }}" required>
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label @error('nid') is-invalid @enderror">জাতীয় পরিচয় নম্বর <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="nid" class="form-control"
                                        value="{{ old('nid', $employee->nid ?? '') }}" required>
                                    @error('nid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex flex-column align-items-center pt-2 mb-4 mb-md-0">
                            <div class="photo-preview-container mb-3 shadow-sm"
                                style="width: 150px; height: 150px; border: 2px dashed #ddd; display: flex; align-items: center; justify-content: center; overflow: hidden; background-color: #f8f9fa; border-radius: 8px;">
                                <img id="photoPreview"
                                    src="{{ $employee && $employee->photo ? asset('storage/' . $employee->photo) : '#' }}"
                                    alt="Preview" class="{{ $employee && $employee->photo ? '' : 'd-none' }}"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                                <i id="placeholderIcon"
                                    class="bi bi-person-square text-secondary {{ $employee && $employee->photo ? 'd-none' : '' }}"
                                    style="font-size: 3.5rem;"></i>
                            </div>
                            <label class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-camera me-1"></i>
                                {{ $employee && $employee->photo ? 'ছবি পরিবর্তন করুন' : 'ছবি আপলোড' }}
                                <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*"
                                    onchange="previewPhoto(event)">
                            </label>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">নিজের রক্তের গ্রুপ</label>
                            <select class="form-select" name="blood_group">
                                <option value="">নির্বাচন করুন</option>
                                @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                                    <option value="{{ $group }}"
                                        {{ old('blood_group', $employee->blood_group ?? '') == $group ? 'selected' : '' }}>
                                        {{ $group }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold @error('alternate_mobile') is-invalid @enderror">বিকল্প মোবাইল নম্বর</label>
                            <input type="tel" class="form-control" name="alternate_mobile"
                                value="{{ old('alternate_mobile', $employee->alternate_mobile ?? '') }}"
                                placeholder="017XXXXXXXX" pattern="01[3-9][0-9]{8}" maxlength="11">
                            @error('alternate_mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold @error('etin_number') is-invalid @enderror">ই-টিআইএন নম্বর (যদি থাকে)</label>
                            <input type="text" class="form-control" name="etin_number"
                                value="{{ old('etin_number', $employee->etin_number ?? '') }}">
                            @error('etin_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ধর্ম</label>
                            <div class="mt-1">
                                @foreach (['ইসলাম', 'হিন্দু', 'বৌদ্ধ', 'খ্রিস্টান', 'অন্যান্য'] as $rel)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="religion"
                                            value="{{ $rel }}"
                                            {{ old('religion', $employee->religion ?? '') == $rel ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $rel }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">লিঙ্গ</label>
                            <div class="mt-1">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" value="male"
                                        {{ old('gender', $employee->gender ?? '') == 'male' ? 'checked' : '' }}>
                                    <label class="form-check-label">পুরুষ</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" value="female"
                                        {{ old('gender', $employee->gender ?? '') == 'female' ? 'checked' : '' }}>
                                    <label class="form-check-label">মহিলা</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ব্যক্তিগত ই-মেইল</label>
                            <input type="email" class="form-control" name="email"
                                value="{{ old('email', $employee->email ?? '') }}">
                        </div>
                    </div>

                    <h6 class="form-section-title mt-4 mb-3"><i class="bi bi-geo-alt"></i> স্থায়ী ঠিকানা</h6>
                    <div class="row g-3 p-3 border rounded bg-white mx-0 shadow-sm">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">ঠিকানা (বাংলা)</label>
                            <textarea name="permanent_address_bn" rows="2" class="form-control"
                                placeholder="গ্রাম, রাস্তা, ডাকঘর (বাংলা)">{{ old('permanent_address_bn', $employee->permanent_address_bn ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Address (English)</label>
                            <textarea name="permanent_address_en" rows="2" class="form-control"
                                placeholder="Village, Road, Post Office (English)">{{ old('permanent_address_en', $employee->permanent_address_en ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">জেলা <span class="text-danger">*</span></label>
                            <select name="permanent_district_id" id="district" class="form-select select2-search"
                                required>
                                <option value="">জেলা নির্বাচন করুন</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}"
                                        {{ old('permanent_district_id', $employee->permanent_district_id ?? '') == $district->id ? 'selected' : '' }}>
                                        {{ $district->district_name_bn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">উপজেলা <span class="text-danger">*</span></label>
                            <select name="upazila_id" id="upazila" class="form-select select2-search" required>
                                @if ($employee && $employee->upazila)
                                    <option value="{{ $employee->upazila_id }}" selected>
                                        {{ $employee->upazila->name_bn }}</option>
                                @else
                                    <option value="">প্রথমে জেলা নির্বাচন করুন</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        {{-- <a href="{{ route('NormalUser.create') }}" class="btn btn-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> পিছনে যান
                        </a> --}}
                        <button type="submit"
                            class="btn {{ $employee ? 'btn-primary' : 'btn-success' }} px-3 shadow-sm">
                            <i class="bi {{ $employee ? 'bi-save' : 'bi-check2-circle' }} me-1"></i>
                            {{ $employee ? 'সংরক্ষণ' : 'সংরক্ষণ' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    {{-- Scripts remain unchanged --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function previewPhoto(event) {

            const input = event.target;

            const preview = document.getElementById('photoPreview');

            const icon = document.getElementById('placeholderIcon');

            if (input.files && input.files[0]) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    preview.src = e.target.result;

                    preview.classList.remove('d-none');

                    icon.classList.add('d-none');

                }

                reader.readAsDataURL(input.files[0]);

            }

        }



        $(document).ready(function() {

            $('.select2-search').select2({

                width: '100%',

                placeholder: "খুঁজুন..."

            });



            $('#district').on('change', function() {

                var districtId = $(this).val();

                var upazilaSelect = $('#upazila');

                upazilaSelect.empty().append('<option value="">লোড হচ্ছে...</option>').trigger('change');



                if (districtId) {

                    $.ajax({

                        url: '/get-upazilas/' + districtId,

                        type: 'GET',

                        success: function(data) {

                            upazilaSelect.empty().append(

                                '<option value="">উপজেলা নির্বাচন করুন</option>');

                            $.each(data, function(key, value) {

                                upazilaSelect.append('<option value="' + value.id +

                                    '">' +

                                    (value.name_bn || value.upazila_name_bn) +

                                    '</option>');

                            });

                            upazilaSelect.trigger('change');

                        }

                    });

                }

            });

        }); // ... (Keep existing script functions) ...
    </script>
@endsection
