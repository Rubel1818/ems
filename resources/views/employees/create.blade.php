<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>নতুন কর্মচারী যোগ করুন | মন্ত্রিপরিষদ বিভাগ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 0.85rem;
            /* ফন্ট সাইজ কমানো হয়েছে */
            color: #334155;
        }

        /* কার্ড রিমুভ করে ক্লিন লুক */
        .form-container {
            background: transparent;
            padding: 10px 0;
        }

        .form-section-header {
            border-left: 4px solid #198754;
            padding-left: 10px;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        .form-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #198754;
            margin-bottom: 0;
            display: flex;
            align-items: center;
        }

        .form-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.8rem;
            /* লেবেল সাইজ কমানো হয়েছে */
            margin-bottom: 4px;
        }

        .form-control,
        .form-select {
            font-size: 0.85rem;
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.1);
            border-color: #198754;
        }

        /* ফটো প্রিভিউ এরিয়া ছোট করা হয়েছে */
        .photo-preview-container {
            width: 100px;
            height: 100px;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f1f5f9;
            transition: all 0.3s;
        }

        #photoPreview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-save {
            font-size: 0.85rem;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-back {
            font-size: 0.8rem;
            text-decoration: none;
            color: #64748b;
        }

        .input-group-text {
            background: #f1f5f9;
            font-size: 0.8rem;
        }

        /* ইনপুট বক্সের উচ্চতা কিছুটা কমানো */
        input[type="date"] {
            height: 35px;
        }
    </style>
</head>

<body>

    @include('employees.head_navbar')

    <div class="container-fluid">
        <div class="row">

            @include('employees.sidebar')

            <main class="col-md-9 col-lg-10 px-4 py-3">

                <div class="form-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">কর্মকর্তা/কর্মচারী নিবন্ধন ফর্ম</h6>
                            <p class="text-muted small mb-0">সঠিক তথ্য দিয়ে ফরমটি পূরণ করুন।</p>
                        </div>
                        <a href="{{ route('employees.index') }}" class="btn btn-sm btn-light border btn-back">
                            <i class="bi bi-arrow-left"></i> তালিকায় ফিরে যান
                        </a>
                    </div>

                    <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-section-header">
                            <h6 class="form-section-title"><i class="bi bi-person-circle me-2"></i> ব্যক্তিগত তথ্য</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-9">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">কর্মচারীর আইডি</label>
                                        <input type="text" class="form-control bg-light" value="Auto Generated"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">জন্ম তারিখ <span class="text-danger">*</span></label>
                                        <input type="date" name="birth_date" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">নাম (বাংলা) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ auth()->user()->name_ban }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">নাম (ইংরেজি) <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ auth()->user()->name_eng }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 d-flex flex-column align-items-center">
                                <div class="photo-preview-container mb-2 shadow-sm">
                                    <img id="photoPreview" src="" class="d-none">
                                    <i id="placeholderIcon" class="bi bi-person-bounding-box text-muted fs-2"></i>
                                </div>
                                <label class="btn btn-xs btn-outline-secondary py-1 px-2"
                                    style="font-size: 11px; cursor: pointer;">
                                    <i class="bi bi-upload"></i> ছবি আপলোড
                                    <input type="file" name="photo" class="d-none" accept="image/*"
                                        onchange="previewPhoto(event)">
                                </label>
                            </div>
                        </div>

                        <div class="form-section-header">
                            <h6 class="form-section-title"><i class="bi bi-geo-alt-fill me-2"></i> ঠিকানার বিস্তারিত
                            </h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 bg-white border border-dashed rounded">
                                    <label class="form-label fw-bold text-success small">বর্তমান ঠিকানা</label>
                                    <textarea name="present_address_bn" rows="2" class="form-control mb-2" placeholder="গ্রাম, রাস্তা, ডাকঘর..."></textarea>
                                    <label class="form-label">জেলা</label>
                                    <select name="district_id" class="form-select" required>
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach (\App\Models\District::orderBy('district_name_bn')->get() as $district)
                                            <option value="{{ $district->id }}">{{ $district->district_name_bn }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-white border border-dashed rounded">
                                    <label class="form-label fw-bold text-primary small">স্থায়ী ঠিকানা</label>
                                    <textarea name="permanent_address_bn" rows="2" class="form-control mb-2" placeholder="গ্রাম, রাস্তা, ডাকঘর..."></textarea>
                                    <label class="form-label">জেলা</label>
                                    <select name="district_id" class="form-select" required>
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach (\App\Models\District::orderBy('district_name_bn')->get() as $district)
                                            <option value="{{ $district->id }}">{{ $district->district_name_bn }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section-header">
                            <h6 class="form-section-title"><i class="bi bi-briefcase-fill me-2"></i> দাপ্তরিক তথ্য</h6>
                        </div>

                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label">পদবি</label>
                                <select name="stuff_designation_id" class="form-select">
                                    <option value="">পদবি নির্বাচন করুন</option>
                                    @foreach (\App\Models\StuffDesignation::orderBy('designation_name_bn')->get() as $designation)
                                        <option value="{{ $designation->id }}">{{ $designation->designation_name_bn }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">কর্মরত শাখা</label>
                                <select name="section_id" class="form-select">
                                    <option value="">শাখা নির্বাচন করুন</option>
                                    @foreach (\App\Models\Section::orderBy('section_name_bn')->get() as $section)
                                        <option value="{{ $section->id }}">{{ $section->section_name_bn }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">দপ্তরে যোগদানের তারিখ</label>
                                <input type="date" name="office_duration" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">মূল চাকরিতে যোগদান</label>
                                <input type="date" name="joining_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">স্থায়ীকরণের তারিখ</label>
                                <input type="date" name="confirmation_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">সার্ভিসবুক (PDF/Image)</label>
                                <input type="file" name="service_book" class="form-control">
                            </div>
                        </div>

                        <div class="py-3 mt-4 border-top d-flex justify-content-end gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-light border px-4 btn-save"
                                style="color: #64748b;">বাতিল</a>
                            <button type="submit" class="btn btn-success px-4 btn-save">
                                <i class="bi bi-cloud-arrow-up me-1"></i> তথ্য সংরক্ষণ করুন
                            </button>
                        </div>
                    </form>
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
