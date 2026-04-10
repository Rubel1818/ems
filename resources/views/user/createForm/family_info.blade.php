@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    @if ($familyInfos->isNotEmpty())
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-3">
                <h6 class="mb-0 fw-bold text-secondary">
                    <i class="bi bi-people-fill me-2"></i>পরিবারের সদস্য ও বৈবাহিক তথ্যের তালিকা
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>বৈবাহিক অবস্থা</th>
                                <th class="ps-4">স্বামী/স্ত্রীর নাম </th>

                                <th>স্বামী/স্ত্রীর জন্ম তারিখ</th>
                                <th>বিবাহের প্রমানক</th>
                                <th class="text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($familyInfos as $info)
                                <tr>
                                    <td>
                                        <span class="badge text-dark font-weight-normal">
                                            @if ($info->maritalStatus == 'unmarried')
                                                অবিবাহিত
                                            @elseif($info->maritalStatus == 'married')
                                                বিবাহিত
                                            @elseif($info->maritalStatus == 'widowed')
                                                বিপত্নীক/বিধবা
                                            @elseif($info->maritalStatus == 'divorced')
                                                তালাকপ্রাপ্ত
                                            @else
                                                {{ $info->maritalStatus }} {{-- অন্য কিছু থাকলে সেটিই দেখাবে --}}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $info->spouse_name_bn ?: 'N/A' }}</div>
                                    </td>

                                    <td class="small">
                                        <i class="bi bi-calendar3 me-1"></i> {{ bn_date($info->spouse_dob ?: 'N/A') }}
                                    </td>
                                    <td>
                                        @if ($info->marriage_certificate)
                                            {{-- ফাইল থাকলে ডাউনলোড বা ভিউ করার বাটন --}}
                                            <a href="{{ asset('storage/' . $info->marriage_certificate) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm"
                                                title="বিবাহের সনদ দেখুন">
                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> প্রমাণক
                                            </a>
                                        @else
                                            {{-- ফাইল না থাকলে 'প্রযোজ্য নয়' বা খালি মেসেজ --}}
                                            <span class="badge bg-light text-muted border px-2 py-1 small">
                                                <i class="bi bi-x-circle me-1"></i> নেই
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if ($info->status != 0)
                                                {{-- এডিট বাটন: যখন স্ট্যাটাস ০ নয় --}}
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle edit-family-btn"
                                                    title="এডিট" data-id="{{ $info->id }}"
                                                    data-status="{{ $info->maritalStatus }}"
                                                    data-name_bn="{{ $info->spouse_name_bn }}"
                                                    data-name_en="{{ $info->spouse_name_en }}"
                                                    data-dob="{{ $info->spouse_dob }}"
                                                    data-nid="{{ $info->spouse_nid_birth_reg }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন: যখন স্ট্যাটাস ০ নয় --}}
                                                <form action="{{ route('employee.job.family-info.destroy', $info->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-circle"
                                                        onclick="return confirm('আপনি কি নিশ্চিত?')" title="ডিলিট">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- স্ট্যাটাস ০ হলে একটি লক আইকন বা ব্যাজ দেখানো যেতে পারে (ঐচ্ছিক) --}}
                                                <span class="badge bg-light text-muted border px-2 py-1 small"
                                                    title="অনুমোদিত তথ্য পরিবর্তনযোগ্য নয়">
                                                    <i class="bi bi-lock-fill"></i> অনুমোদিত
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info border-0 shadow-sm">
            <i class="bi bi-info-circle me-2"></i> কোনো পরিবারের তথ্য পাওয়া যায়নি।
        </div>
    @endif

    <main class="col-12 content-wrapper">
        <div class="card main-card">
            <div class="card-body p-4">
                {{-- ডাইনামিক অ্যাকশন এবং আইডি --}}
                <form action="{{ route('employee.job.family-info.store') }}" method="POST" enctype="multipart/form-data"
                    id="familyForm">
                    @csrf
                    <input type="hidden" name="family_info_id" id="family_info_id"> {{-- এডিট মোডের জন্য হিডেন আইডি --}}

                    <h6 class="form-section-title mt-4">
                        <i class="bi bi-heart-fill"></i> <span id="form-mode-title">বিবাহ সম্পর্কিত তথ্য প্রদান করুন</span>
                    </h6>

                    <div class="p-3 border rounded bg-white mb-4">
                        <div class="row g-3">
                            <div class="col-md-12 mb-2">
                                <label class="form-label d-block fw-bold">বৈবাহিক অবস্থা</label>
                                <div class="mt-1">
                                    @foreach (['married' => 'বিবাহিত', 'unmarried' => 'অবিবাহিত', 'widowed' => 'বিধবা', 'divorced' => 'তালাকপ্রাপ্ত', 'other' => 'অন্যান্য'] as $val => $label)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input marital-status-radio" type="radio"
                                                name="maritalStatus" id="{{ $val }}" value="{{ $val }}"
                                                {{ old('maritalStatus') == $val ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="{{ $val }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row g-3" id="spouse-info-fields">
                                <div class="col-md-4">
                                    <label class="form-label @error('spouse_name_bn') is-invalid @enderror">স্বামী/স্ত্রীর
                                        নাম (বাংলা)</label>
                                    <input type="text" class="form-control @error('spouse_name_bn') is-invalid @enderror"
                                        name="spouse_name_bn" id="spouse_name_bn" value="{{ old('spouse_name_bn') }}">
                                    @error('spouse_name_bn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label @error('spouse_name_en') is-invalid @enderror">স্বামী/স্ত্রীর
                                        নাম (ইংরেজি)</label>
                                    <input type="text" class="form-control @error('spouse_name_en') is-invalid @enderror"
                                        name="spouse_name_en" id="spouse_name_en" value="{{ old('spouse_name_en') }}">
                                    @error('spouse_name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">স্বামী/স্ত্রীর জন্ম তারিখ</label>
                                    <input type="date" class="form-control" name="spouse_dob" id="spouse_dob"
                                        value="{{ old('spouse_dob') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">বিবাহের প্রমাণক <span class="text-muted small">(পরিবর্তন
                                            করতে
                                            চাইলে আপলোড করুন)</span></label>
                                    <input type="file"
                                        class="form-control @error('marriage_certificate') is-invalid @enderror"
                                        name="marriage_certificate">
                                    @error('marriage_certificate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label
                                        class="form-label @error('spouse_nid_birth_reg') is-invalid @enderror">স্বামী/স্ত্রীর
                                        জাতীয় পরিচয় নম্বর</label>
                                    <input type="text" name="spouse_nid_birth_reg" id="spouse_nid_birth_reg"
                                        class="form-control @error('spouse_nid_birth_reg') is-invalid @enderror"
                                        placeholder="NID নম্বর লিখুন">
                                    @error('spouse_nid_birth_reg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="button" id="cancelEdit" class="btn btn-secondary d-none">বাতিল</button>
                        <button type="submit" class="btn btn-primary px-3 shadow-sm" id="submit-btn">
                            সংরক্ষণ
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function toggleSpouseFields() {
                if ($('#unmarried').is(':checked')) {
                    $('#spouse-info-fields').fadeOut();
                } else {
                    $('#spouse-info-fields').fadeIn();
                }
            }

            toggleSpouseFields();

            $('.marital-status-radio').change(function() {
                toggleSpouseFields();
            });

            // এডিট বাটনে ক্লিক করার লজিক
            $('.edit-family-btn').on('click', function() {
                const data = $(this).data();

                // ফরম ফিল্ডে ডাটা সেট করা
                $('#family_info_id').val(data.id);
                $('#spouse_name_bn').val(data.name_bn);
                $('#spouse_name_en').val(data.name_en);
                $('#spouse_dob').val(data.dob);
                $('#spouse_nid_birth_reg').val(data.nid);

                // রেডিও বাটন সিলেক্ট করা
                $(`input[name="maritalStatus"][value="${data.status}"]`).prop('checked', true).trigger(
                    'change');

                // UI পরিবর্তন
                $('#form-mode-title').text('বিবাহ সম্পর্কিত তথ্য আপডেট করুন');
                $('#submitBtn').text('আপডেট করুন');
                $('#cancelEdit').removeClass('d-none');

                // স্ক্রল করে ফরমে নিয়ে যাবে
                $('html, body').animate({
                    scrollTop: $("#familyForm").offset().top - 100
                }, 200);
            });

            // এডিট বাতিল করার লজিক
            $('#cancelEdit').on('click', function() {
                $('#familyForm')[0].reset();
                $('#family_info_id').val('');
                $('#form-mode-title').text('বিবাহ সম্পর্কিত তথ্য প্রদান করুন');
                $('#submitBtn').text('সংরক্ষণ');
                $(this).addClass('d-none');
                toggleSpouseFields();
            });
        });
    </script>
@endsection
