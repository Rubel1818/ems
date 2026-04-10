<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* REMOVE TOP AND LEFT SPACING */
        .content-wrapper {
            padding: 0 !important;
            /* Removes padding from main container */
        }

        .main-card {
            border: 1px solid #e0e4e8;
            border-radius: 0;
            /* Square edges at the top/left for flush look, or keep 8px */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin: 0;
            /* Removes outer margin */
            min-height: 100vh;
        }

        .card-header-custom {
            background: linear-gradient(45deg, #198754, #20c997);
            color: white;
            padding: 15px 25px;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #198754;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #f0fdf4;
            border-left: 4px solid #198754;
            display: flex;
            align-items: center;
            border-radius: 4px;
        }

        .form-section-title i {
            margin-right: 10px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1);
        }

        /* Photo Upload UI */
        .photo-preview-container {
            width: 140px;
            height: 140px;
            border: 2px dashed #cbd5e0;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.3s;
        }

        .photo-preview-container:hover {
            border-color: #198754;
        }

        #photoPreview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-save {
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 600;
            background-color: #198754;
            border: none;
            transition: all 0.2s;
        }

        .btn-save:hover {
            background-color: #146c43;
            transform: translateY(-1px);
        }

        .table thead th {
            background-color: #f8f9fa;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #666;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-card {
                margin: 0;
            }
        }
    </style>
</head>

<body>
    @include('employees.header')
    <div class="container-fluid p-0">
        <div class="row g-0">
            @include('employees.sidebar')

            <main class="col-md-9 col-lg-10 content-wrapper">
                <div class="card main-card">
                    <div class="card-body p-4">

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4"
                                role="alert" style="border-left: 5px solid #dc3545 !important;">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
                                    <div>
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('NormalUser.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <h6 class="form-section-title">
                                <i class="bi bi-person-bounding-box"></i> ব্যক্তিগত ও পারিবারিক তথ্য
                            </h6>

                            <div class="row mb-4">
                                <div class="col-md-9">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">নাম (বাংলা) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_ban }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">নাম (ইংরেজি) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_eng }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">পিতার নাম (বাংলা) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_ban }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">পিতার নাম (ইংরেজি) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_eng }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">মাতার নাম (বাংলা) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_ban }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">মাতার নাম (ইংরেজি) <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ auth()->user()->name_eng }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">কর্মচারীর আইডি</label>
                                            <input type="text" class="form-control bg-light text-muted"
                                                value="Auto Generated" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">জন্ম তারিখ <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" name="birth_date" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 d-flex flex-column align-items-center pt-2">
                                    <div class="photo-preview-container mb-3">
                                        <img id="photoPreview" src="" class="d-none">
                                        <i id="placeholderIcon" class="bi bi-person-square text-light-emphasis"
                                            style="font-size: 3rem;"></i>
                                    </div>
                                    <label class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-upload me-1"></i> ছবি আপলোড
                                        <input type="file" name="photo" class="d-none" accept="image/*"
                                            onchange="previewPhoto(event)">
                                    </label>
                                </div>
                            </div>

                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-geo-alt"></i> ঠিকানার বিস্তারিত
                            </h6>

                            <div class="row mb-4 g-3">
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-white">
                                        <label class="form-label text-success">বর্তমান ঠিকানা</label>
                                        <textarea name="present_address_bn" rows="2" class="form-control mb-2"
                                            placeholder="গ্রাম, রাস্তা, ডাকঘর (বাংলা)"></textarea>
                                        <textarea name="present_address_en" rows="2" class="form-control mb-3"
                                            placeholder="Village, Road, Post Office (English)"></textarea>

                                        <label class="form-label">জেলা</label>
                                        <select name="district_id" class="form-select" required>
                                            <option value="">-- জেলা নির্বাচন করুন --</option>
                                            @foreach (\App\Models\District::orderBy('district_name_bn')->get() as $district)
                                                <option value="{{ $district->id }}">{{ $district->district_name_bn }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-white">
                                        <label class="form-label text-success">স্থায়ী ঠিকানা</label>
                                        <textarea name="permanent_address_bn" rows="2" class="form-control mb-2"
                                            placeholder="গ্রাম, রাস্তা, ডাকঘর (বাংলা)"></textarea>
                                        <textarea name="permanent_address_en" rows="2" class="form-control mb-3"
                                            placeholder="Village, Road, Post Office (English)"></textarea>

                                        <label class="form-label">জেলা</label>
                                        <select name="district_id" class="form-select" required>
                                            <option value="">-- জেলা নির্বাচন করুন --</option>
                                            @foreach (\App\Models\District::orderBy('district_name_bn')->get() as $district)
                                                <option value="{{ $district->id }}">{{ $district->district_name_bn }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-heart-fill"></i> বিবাহ ও অন্যান্য তথ্য
                            </h6>

                            <div class="p-3 border rounded bg-white mb-4">
                                <div class="row g-3">
                                    <div class="col-md-12 mb-2">
                                        <label class="form-label d-block">বৈবাহিক অবস্থা</label>
                                        <div class="mt-1">
                                            @foreach (['married' => 'বিবাহিত', 'unmarried' => 'অবিবাহিত', 'widowed' => 'বিধবা', 'divorced' => 'তালাকপ্রাপ্ত', 'other' => 'অন্যান্য'] as $val => $label)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        name="maritalStatus" id="{{ $val }}"
                                                        value="{{ $val }}">
                                                    <label class="form-check-label"
                                                        for="{{ $val }}">{{ $label }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">স্বামী/স্ত্রীর নাম (বাংলা)</label>
                                        <input type="text" class="form-control" name="spouse_name_bn">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">স্বামী/স্ত্রীর নাম (ইংরেজি)</label>
                                        <input type="text" class="form-control" name="spouse_name_en">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">স্বামী/স্ত্রীর জন্ম তারিখ</label>
                                        <input type="date" class="form-control" name="spouse_dob">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">ধর্ম</label>
                                        <div class="mt-1">
                                            @foreach (['ইসলাম', 'হিন্দু', 'বৌদ্ধ', 'খ্রিস্টান', 'অন্যান্য'] as $rel)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="religion"
                                                        value="{{ $rel }}">
                                                    <label class="form-check-label">{{ $rel }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">লিঙ্গ</label>
                                        <div class="mt-1">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    value="male">
                                                <label class="form-check-label">পুরুষ</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    value="female">
                                                <label class="form-check-label">মহিলা</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">ই-মেইল</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                </div>
                            </div>

                            <h6 class="form-section-title">
                                <i class="bi bi-people-fill"></i> সন্তান সম্পর্কিত তথ্যাদি
                            </h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover border">
                                    <thead>
                                        <tr class="table-light">
                                            <th class="text-center" style="width: 50px;">ক্রমিক</th>
                                            <th>নাম (বাংলা)</th>
                                            <th>নাম (ইংরেজি)</th>
                                            <th>জন্ম তারিখ</th>
                                            <th>NID/জন্ম নিবন্ধন</th>
                                            <th>মন্তব্য</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for ($i = 0; $i < 3; $i++)
                                            <tr>
                                                <td class="text-center">{{ $i + 1 }}.</td>
                                                <td><input type="text" class="form-control form-control-sm"
                                                        name="child[{{ $i }}][name_bn]"></td>
                                                <td><input type="text" class="form-control form-control-sm"
                                                        name="child[{{ $i }}][name_en]"></td>
                                                <td><input type="date" class="form-control form-control-sm"
                                                        name="child[{{ $i }}][dob]"></td>
                                                <td><input type="text" class="form-control form-control-sm"
                                                        name="child[{{ $i }}][nid_birth_reg]"></td>
                                                <td><input type="text" class="form-control form-control-sm"
                                                        name="child[{{ $i }}][remarks]"></td>
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>


                            <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-light px-4 border">
                                    <i class="bi bi-x-circle me-1"></i> বাতিল করুন
                                </a>
                                <button type="submit" class="btn btn-success btn-save">
                                    <i class="bi bi-check2-all me-1"></i> সংরক্ষণ করুন
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>
