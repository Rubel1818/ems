@extends('user.createForm.layout')
@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    @if ($higherScales->count() > 0)
        <div class="mt-0 mb-5">
            <h6 class="fw-bold mb-4 text-dark">
                <i class="bi bi-list-ul me-2 text-primary"></i> উচ্চতর স্কেল প্রাপ্তির তথ্য
            </h6>

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th class="ps-4 py-3">প্রাপ্তির তারিখ</th>
                                <th class="py-3">বেতন গ্রেড</th>
                                <th class="py-3">বেতন স্কেল</th>
                                <th class="py-3">প্রমাণক</th>
                                <th class="text-center py-3">অ্যাকশন</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse($higherScales as $info)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar-check-fill me-2 text-success"></i>
                                            <span class="fw-bold">
                                                {{ bn_date($info->receive_date ? bn_date($info->receive_date->format('d/m/Y')) : 'N/A') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span>
                                            {{ bn_num($info->payGrade->grade ?? 'N/A') }} তম গ্রেড
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-secondary">
                                            <i class="bi bi-currency-bangladeshi me-1"></i>
                                            {{ bn_num($info->payScale->start_salary ?? '0') }} -
                                            {{ bn_num($info->payScale->end_salary ?? '0') }} টাকা
                                        </div>
                                    </td>
                                    {{-- প্রমাণক ফাইল কলাম --}}
                                    <td>
                                        @if ($info->proof)
                                            <a href="{{ asset('storage/' . $info->proof) }}" target="_blank"
                                                class="btn btn-link btn-sm text-decoration-none p-0">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger"></i> ফাইল দেখুন
                                            </a>
                                        @else
                                            <span class="text-muted small">ফাইল নেই</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if ($info->status != 0)
                                                {{-- এডিট বাটন --}}
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle shadow-sm edit-higher-btn"
                                                    style="width: 35px; height: 35px;"
                                                    data-info='@json($info)' title="এডিট করুন">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন --}}
                                                <form action="{{ route('employee.job.higher-scale.destroy', $info->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-circle shadow-sm"
                                                        style="width: 35px; height: 35px;"
                                                        onclick="return confirm('আপনি কি নিশ্চিত?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span>অনুমোদিত</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 bg-light text-muted">কোনো তথ্য পাওয়া যায়নি।
                                    </td>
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
    <form action="{{ route('employee.job.higher-scale.store') }}" method="POST" id="higher-scale-form"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" id="edit_id">

        <div class="card mb-4" id="form-card">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span id="form-title">উচ্চতর স্কেল তথ্য</span>
                <div class="d-flex gap-2">
                    <button type="button" id="cancel-edit" class="btn btn-secondary btn-sm d-none"
                        onclick="resetForm()">বাতিল</button>
                    <button type="button" id="add-row-btn" class="btn btn-success btn-sm"
                        onclick="addRow('higherScaleTable')">
                        <i class="bi bi-plus-circle"></i> নতুন রো যোগ করুন
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="higherScaleTable">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 5%">ক্রমিক</th>
                                <th style="width: 15%">প্রাপ্তির তারিখ</th>
                                <th style="width: 20%">বেতন গ্রেড</th>
                                <th style="width: 25%">বেতন স্কেল</th>
                                <th style="width: 25%">প্রমাণক (Proof)</th>
                                <th style="width: 10%">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center serial-no">১.</td>
                                <td>
                                    <input type="date" name="higher_scales[0][receive_date]" id="receive_date"
                                        class="form-control" required>
                                </td>
                                <td>
                                    <select name="higher_scales[0][pay_grade_id]" id="pay_grade_id" class="form-select"
                                        required>
                                        <option value="">গ্রেড নির্বাচন করুন</option>
                                        @foreach ($payScales as $scale)
                                            <option value="{{ $scale->id }}">{{ bn_num($scale->grade) }}তম গ্রেড</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="higher_scales[0][pay_scale_id]" id="pay_scale_id" class="form-select"
                                        required>
                                        <option value="">স্কেল নির্বাচন করুন</option>
                                        @foreach ($payScales as $scale)
                                            <option value="{{ $scale->id }}">{{ bn_num($scale->start_salary) }} -
                                                {{ bn_num($scale->end_salary) }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td id="proof-container">
                                    <input type="file" name="higher_scales[0][proof]" class="form-control">
                                    <small class="text-muted text-xs">PDF, JPG বা PNG (সর্বোচ্চ ২MB)</small>
                                </td>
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

        // এডিট বাটন লজিক (ইভেন্ট ডেলিগেশন ব্যবহার করা হয়েছে)
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.edit-higher-btn');
            if (btn) {
                const data = JSON.parse(btn.getAttribute('data-info'));
                resetForm();

                // ID ও ডাটা সেট করা
                document.getElementById('edit_id').value = data.id;
                document.getElementById('receive_date').value = data.receive_date ? data.receive_date.substring(0,
                    10) : '';
                document.getElementById('pay_grade_id').value = data.pay_grade_id;
                document.getElementById('pay_scale_id').value = data.pay_scale_id;

                // ফাইল প্রিভিউ লিঙ্ক
                if (data.proof) {
                    const container = document.getElementById('proof-container');
                    const link = document.createElement('a');
                    link.href = `/storage/${data.proof}`;
                    link.target = "_blank";
                    link.className = "old-file-link d-block mt-1 small text-primary";
                    link.innerHTML = '<i class="bi bi-file-earmark-pdf"></i> বর্তমান ফাইল দেখুন';
                    container.appendChild(link);
                }

                // UI পরিবর্তন
                document.getElementById('form-title').innerText = "উচ্চতর স্কেল তথ্য আপডেট করুন";
                document.getElementById('submit-btn').innerText = "আপডেট করুন";
                document.getElementById('add-row-btn').classList.add('d-none');
                document.getElementById('cancel-edit').classList.remove('d-none');
                document.getElementById('form-card').classList.add('border-success');

                document.getElementById('form-card').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });

        function resetForm() {
            document.getElementById('higher-scale-form').reset();
            document.getElementById('edit_id').value = '';

            const oldLink = document.querySelector('.old-file-link');
            if (oldLink) oldLink.remove();

            const tableBody = document.querySelector('#higherScaleTable tbody');
            while (tableBody.rows.length > 1) {
                tableBody.deleteRow(1);
            }

            document.getElementById('form-title').innerText = "উচ্চতর স্কেল তথ্য";
            document.getElementById('submit-btn').innerText = "সংরক্ষণ করুন";
            document.getElementById('add-row-btn').classList.remove('d-none');
            document.getElementById('cancel-edit').classList.add('d-none');
            document.getElementById('form-card').classList.remove('border-success');
        }

        const gradeOptions =
            `<option value="">গ্রেড নির্বাচন করুন</option>@foreach ($payScales as $scale)<option value="{{ $scale->id }}">{{ $scale->grade }}তম গ্রেড</option>@endforeach`;
        const scaleOptions =
            `<option value="">স্কেল নির্বাচন করুন</option>@foreach ($payScales as $scale)<option value="{{ $scale->id }}">{{ $scale->start_salary }} - {{ $scale->end_salary }}</option>@endforeach`;

        function addRow(tableId) {
            const table = document.getElementById(tableId).getElementsByTagName('tbody')[0];
            const rowCount = table.rows.length;
            const newRow = table.insertRow(rowCount);

            newRow.innerHTML = `
                <td class="text-center serial-no">${getBnNum(rowCount + 1)}.</td>
                <td><input type="date" name="higher_scales[${rowCount}][receive_date]" class="form-control" required></td>
                <td><select name="higher_scales[${rowCount}][pay_grade_id]" class="form-select" required>${gradeOptions}</select></td>
                <td><select name="higher_scales[${rowCount}][pay_scale_id]" class="form-select" required>${scaleOptions}</select></td>
                <td><input type="file" name="higher_scales[${rowCount}][proof]" class="form-control"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeRow(this, '${tableId}')">
                        <i class="bi bi-trash"></i>
                    </button>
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
                row.querySelectorAll('input, select').forEach(el => {
                    const name = el.getAttribute('name');
                    if (name) el.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
                });
            });
        }
    </script>
@endsection
