@extends('user.createForm.layout')
@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    {{-- সংরক্ষিত পদোন্নতির তালিকা --}}
    @if ($promotions->count() > 0)
        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-award-fill me-2 text-primary"></i>সংরক্ষিত পদোন্নতির তালিকা
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">পদবি ও গ্রেড</th>
                                <th class="py-3">পদোন্নতির তারিখ</th>
                                <th class="py-3">বেতন স্কেল</th>
                                <th class="py-3">প্রমাণক</th>
                                <th class="text-center py-3">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($promotions as $promo)
                                <tr>
                                    <td class="ps-4">
                                        <div class=" text-dark">পদবি:
                                            {{ $promo->designation->designation_name_bn ?? 'N/A' }}</div>
                                        <div class="small text-muted">
                                            <span>
                                                গ্রেড: {{ bn_num($promo->payGrade->grade ?? 'N/A') }} তম গ্রেড
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar-check text-secondary me-2"></i>
                                            <span
                                                class="small fw-semibold">{{ bn_date($promo->promotion_date->format('d/m/Y')) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-currency-bangladeshi text-success me-1"></i>
                                            <span
                                                class="small fw-bold text-dark">{{ bn_num(number_format($promo->payScale->basic ?? 0)) }}
                                                টাকা</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($promo->proof_file)
                                            <a href="{{ asset('storage/' . $promo->proof_file) }}" target="_blank"
                                                class="btn btn-sm btn-light border text-primary fw-semibold">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> ফাইল দেখুন
                                            </a>
                                        @else
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">ফাইল
                                                নেই</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            @if ($promo->status != 0)
                                                {{-- Edit Button --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success rounded-circle shadow-sm edit-promo-btn"
                                                    style="width: 32px; height: 32px;" title="এডিট"
                                                    data-info="{{ json_encode($promo) }}">
                                                    <i class="bi bi-pencil small"></i>
                                                </button>

                                                {{-- Delete Button --}}
                                                <form action="{{ route('employee.job.promotions.destroy', $promo->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-circle shadow-sm"
                                                        style="width: 32px; height: 32px;"
                                                        onclick="return confirm('আপনি কি নিশ্চিত?')">
                                                        <i class="bi bi-trash small"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- অনুমোদিত হলে শুধু একটি ব্যাজ বা আইকন দেখাতে পারেন --}}
                                                <span>
                                                    অনুমোদিত
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 bg-light text-muted">কোনো তথ্য নেই।</td>
                                </tr>
                            @endforelse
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

    {{-- ইনপুট ফর্ম --}}
    <form action="{{ route('employee.job.promotions.store', $user->id) }}" method="POST" id="promo-form"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" id="edit_id">

        <div class="card mb-4" id="form-card">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span id="form-title">পদোন্নতির তথ্য যোগ করুন</span>
                <div class="d-flex gap-2">
                    <button type="button" id="cancel-edit" class="btn btn-secondary btn-sm d-none"
                        onclick="resetForm()">বাতিল</button>
                    <button type="button" id="add-row-btn" class="btn btn-success btn-sm"
                        onclick="addRow('promotionTable')">
                        <i class="bi bi-plus-circle"></i> নতুন রো যোগ করুন
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="promotionTable">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 5%">ক্রমিক</th>
                                <th style="width: 20%">পদবী</th>
                                <th style="width: 15%">পদোন্নতির তারিখ</th>
                                <th style="width: 15%">বেতন গ্রেড</th>
                                <th style="width: 15%">বেতন স্কেল</th>
                                <th style="width: 20%">প্রমাণক</th>
                                <th style="width: 10%">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center serial-no">১.</td>
                                <td>
                                    <select name="promotions[0][stuff_designation_id]" id="stuff_designation_id"
                                        class="form-select" required>
                                        <option value="">পদবী নির্বাচন করুন</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}">{{ $designation->designation_name_bn }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="date" name="promotions[0][promotion_date]" id="promotion_date"
                                        class="form-control" required></td>
                                <td>
                                    <select name="promotions[0][pay_grade_id]" id="pay_grade_id" class="form-select">
                                        <option value="">বেতন গ্রেড নির্বাচন করুন</option>
                                        @foreach ($payGrades as $payGrade)
                                            <option value="{{ $payGrade->id }}">{{ $payGrade->grade }} তম গ্রেড</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="promotions[0][pay_scale_id]" id="pay_scale_id" class="form-select">
                                        <option value="">বেতন স্কেল নির্বাচন করুন</option>
                                        @foreach ($payGrades as $payGrade)
                                            <option value="{{ $payGrade->id }}">{{ $payGrade->basic }} টাকা</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="file" name="promotions[0][proof_file]" class="form-control"></td>
                                <td class="text-center">
                                    <span class="text-muted"><i class="bi bi-trash"></i></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 border-top pt-3 text-end">
                    <button type="submit" class="btn btn-primary px-3 shadow-sm" id="submit-btn">
                        সংরক্ষণ
                    </button>
                </div>

            </div>
        </div>
    </form>

    <script>
        const getBnNum = (n) => String(n).replace(/\d/g, d => "০১২৩৪৫৬৭৮৯" [d]);

        // এডিট বাটন লজিক
        document.querySelectorAll('.edit-promo-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const data = JSON.parse(this.dataset.info);
                resetForm();

                document.getElementById('edit_id').value = data.id;
                document.getElementById('stuff_designation_id').value = data.stuff_designation_id;
                document.getElementById('pay_grade_id').value = data.pay_grade_id;
                document.getElementById('pay_scale_id').value = data.pay_scale_id;

                // তারিখ ফরম্যাট ঠিক করা (YYYY-MM-DD)
                if (data.promotion_date) {
                    document.getElementById('promotion_date').value = data.promotion_date.substring(0, 10);
                }

                // UI পরিবর্তন
                document.getElementById('form-title').innerText = "পদোন্নতির তথ্য আপডেট করুন";
                document.getElementById('submit-btn').innerText = "আপডেট করুন";
                document.getElementById('add-row-btn').classList.add('d-none');
                document.getElementById('cancel-edit').classList.remove('d-none');
                document.getElementById('form-card').classList.add('border-success');

                document.getElementById('form-card').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        function resetForm() {
            document.getElementById('promo-form').reset();
            document.getElementById('edit_id').value = '';

            const tableBody = document.querySelector('#promotionTable tbody');
            while (tableBody.rows.length > 1) {
                tableBody.deleteRow(1);
            }

            document.getElementById('form-title').innerText = "পদোন্নতির তথ্য যোগ করুন";
            document.getElementById('submit-btn').innerText = "সংরক্ষণ করুন";
            document.getElementById('add-row-btn').classList.remove('d-none');
            document.getElementById('cancel-edit').classList.add('d-none');
            document.getElementById('form-card').classList.remove('border-success');
        }

        // ডাইনামিক রো অ্যাড লজিক (আগের ফাংশনালিটি বজায় রাখা হয়েছে)
        const designationOptions =
            `<option value="">পদবী নির্বাচন করুন</option>@foreach ($designations as $d)<option value="{{ $d->id }}">{{ $d->designation_name_bn }}</option>@endforeach`;
        const gradeOptions =
            `<option value="">বেতন গ্রেড নির্বাচন করুন</option>@foreach ($payGrades as $p)<option value="{{ $p->id }}">{{ $p->grade }} তম গ্রেড</option>@endforeach`;
        const scaleOptions =
            `<option value="">বেতন স্কেল নির্বাচন করুন</option>@foreach ($payGrades as $p)<option value="{{ $p->id }}">{{ $p->basic }} টাকা</option>@endforeach`;

        function addRow(tableId) {
            const table = document.getElementById(tableId).getElementsByTagName('tbody')[0];
            const rowCount = table.rows.length;
            const newRow = table.insertRow(rowCount);
            newRow.innerHTML = `
                <td class="text-center serial-no">${getBnNum(rowCount + 1)}.</td>
                <td><select name="promotions[${rowCount}][stuff_designation_id]" class="form-select" required>${designationOptions}</select></td>
                <td><input type="date" name="promotions[${rowCount}][promotion_date]" class="form-control" required></td>
                <td><select name="promotions[${rowCount}][pay_grade_id]" class="form-select">${gradeOptions}</select></td>
                <td><select name="promotions[${rowCount}][pay_scale_id]" class="form-select">${scaleOptions}</select></td>
                <td><input type="file" name="promotions[${rowCount}][proof_file]" class="form-control"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeRow(this, '${tableId}')"><i class="bi bi-trash"></i></button>
                </td>`;
        }

        function removeRow(btn, tableId) {
            if (confirm('মুছে ফেলতে চান?')) {
                btn.closest('tr').remove();
                updateSerials(tableId);
            }
        }

        function updateSerials(tableId) {
            const rows = document.querySelectorAll(`#${tableId} tbody tr`);
            rows.forEach((row, index) => {
                row.querySelector('.serial-no').innerText = getBnNum(index + 1) + '.';
                row.querySelectorAll('input, select').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) input.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
                });
            });
        }
    </script>
@endsection
