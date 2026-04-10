@extends('user.createForm.layout')
@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    @if ($leaveInfos->count() > 0)
        <div class="mt-0 mb-5">
            <h6 class="fw-bold mb-4 text-dark">
                <i class="bi bi-list-ul me-2 text-primary"></i> সংরক্ষিত ছুটির তালিকা (ছুটি সংক্রান্ত)
            </h6>

            <div class="card shadow-sm border-1 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th class="ps-4 py-3">ছুটির তারিখ</th>
                                <th class="py-3">ছুটি ধরন</th>
                                <th class="py-3">আদেশের বিবরণ ও স্মারক</th>
                                <th class="py-3">প্রমাণক</th>
                                <th class="text-center py-3">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveInfos as $info)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar-event-fill me-2 text-primary"></i>
                                            <span class="fw-bold text-dark">
                                                {{ bn_date($info->leave_date ? bn_date($info->leave_date->format('d/m/Y')) : 'N/A') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-dark">{{ bn_num($info->leave_type ?? 'N/A') }}</span>
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            <i class="bi bi-file-earmark-text me-1"></i>
                                            {{ bn_num($info->order_details ?? 'N/A') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($info->proof_file)
                                            <a href="{{ asset('storage/' . $info->proof_file) }}" target="_blank"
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
                                            @if ($info->status != 0)
                                                {{-- Edit Button --}}
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle shadow-sm edit-leave-btn"
                                                    data-info="{{ json_encode($info) }}" style="width: 35px; height: 35px;"
                                                    title="এডিট করুন">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- Delete Button --}}
                                                <form action="{{ route('employee.job.leave.destroy', $info->id) }}"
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
                                    <td colspan="5" class="text-center py-5 bg-light text-muted">কোনো সংরক্ষিত তথ্য
                                        পাওয়া
                                        যায়নি।</td>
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

    <hr class="my-0">

    {{-- Input Form --}}
    <form action="{{ route('employee.job.leave.store') }}" method="POST" enctype="multipart/form-data" id="leave-form">
        @csrf
        <input type="hidden" name="id" id="edit_id">

        <div class="card mb-4 shadow-sm" id="form-card">
            <div class="card-header d-flex justify-content-between align-items-center fw-bold bg-white">
                <span id="form-title">ছুটির তথ্য যোগ করুন</span>
                <div class="d-flex gap-2">
                    <button type="button" id="cancel-edit" class="btn btn-secondary btn-sm d-none"
                        onclick="resetForm()">বাতিল</button>
                    <button type="button" id="add-row-btn" class="btn btn-success btn-sm" onclick="addRow('leaveTable')">
                        <i class="bi bi-plus-circle"></i> নতুন রো যোগ করুন
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="leaveTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">ক্রমিক</th>
                                <th style="width: 20%">ছুটি ভোগের তারিখ</th>
                                <th style="width: 20%">ছুটি ধরন</th>
                                <th style="width: 20%">আদেশের তারিখ ও স্মারক নম্বর</th>
                                <th style="width: 20%">প্রমাণক (ফাইল)</th>
                                <th style="width: 10%">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center serial-no">১.</td>
                                <td>
                                    <input type="date" name="leaves[0][leave_date]" id="leave_date" class="form-control"
                                        required>
                                </td>
                                <td>
                                    <select name="leaves[0][leave_type]" class="form-control" required>
                                        <option value="">নির্বাচন করুন</option>
                                        <option value="শ্রান্তি বিনোদন">শ্রান্তি বিনোদন</option>
                                        <option value="মাতৃত্বকালীন">মাতৃত্বকালীন</option>
                                        <option value="বর্হিবাংলাদেশ">বর্হিবাংলাদেশ</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="leaves[0][order_details]" id="order_details"
                                        class="form-control" placeholder="আদেশের বিবরণ" required>
                                </td>
                                <td>
                                    <input type="file" name="leaves[0][proof_file]" class="form-control">
                                    <small class="text-muted d-none" id="file-help">নতুন ফাইল না দিলে আগেরটিই থাকবে।</small>
                                </td>
                                <td class="text-center">
                                    <span class="text-muted"><i class="bi bi-trash"></i></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary px-4" id="submit-btn">সংরক্ষণ করুন</button>
                </div>
            </div>
        </div>
    </form>

    <script>
        const getBnNum = (n) => String(n).replace(/\d/g, d => "০১২৩৪৫৬৭৮৯" [d]);

        // এডিট মোড হ্যান্ডলার
        document.querySelectorAll('.edit-leave-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const data = JSON.parse(this.dataset.info);
                resetForm(); // ফর্ম রিসেট করে শুরু করা

                // তথ্য সেট করা
                document.getElementById('edit_id').value = data.id;
                document.getElementById('order_details').value = data.order_details;
                document.querySelector('select[name="leaves[0][leave_type]"]').value = data.leave_type ||
                    '';

                if (data.leave_date) {
                    document.getElementById('leave_date').value = data.leave_date.substring(0, 10);
                }

                // UI আপডেট
                document.getElementById('form-title').innerText = "ছুটির তথ্য আপডেট করুন";
                document.getElementById('submit-btn').innerText = "আপডেট করুন";
                document.getElementById('add-row-btn').classList.add('d-none');
                document.getElementById('cancel-edit').classList.remove('d-none');
                document.getElementById('file-help').classList.remove('d-none');
                document.getElementById('form-card').classList.add('border-success');

                // স্ক্রল করে ফর্মে নিয়ে যাওয়া
                document.getElementById('form-card').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        function resetForm() {
            document.getElementById('leave-form').reset();
            document.getElementById('edit_id').value = '';

            // ডাইনামিক রো গুলো রিমুভ করে শুধু প্রথমটি রাখা
            const tableBody = document.querySelector('#leaveTable tbody');
            while (tableBody.rows.length > 1) {
                tableBody.deleteRow(1);
            }

            // UI আগের অবস্থায় আনা
            document.getElementById('form-title').innerText = "ছুটির তথ্য যোগ করুন";
            document.getElementById('submit-btn').innerText = "সংরক্ষণ করুন";
            document.getElementById('add-row-btn').classList.remove('d-none');
            document.getElementById('cancel-edit').classList.add('d-none');
            document.getElementById('file-help').classList.add('d-none');
            document.getElementById('form-card').classList.remove('border-success');
        }

        function addRow(tableId) {
            const table = document.getElementById(tableId).getElementsByTagName('tbody')[0];
            const rowCount = table.rows.length;
            const newRow = table.insertRow(rowCount);

            newRow.innerHTML = `
                <td class="text-center serial-no">${getBnNum(rowCount + 1)}.</td>
                <td><input type="date" name="leaves[${rowCount}][leave_date]" class="form-control" required></td>
                <td>
                    <select name="leaves[${rowCount}][leave_type]" class="form-control" required>
                        <option value="">নির্বাচন করুন</option>
                        <option value="শ্রান্তি বিনোদন">শ্রান্তি বিনোদন</option>
                        <option value="মাতৃত্বকালীন">মাতৃত্বকালীন</option>
                        <option value="বর্হিবাংলাদেশ">বর্হিবাংলাদেশ</option>
                    </select>
                </td>
                <td><input type="text" name="leaves[${rowCount}][order_details]" class="form-control" placeholder="আদেশের বিবরণ" required></td>
                <td><input type="file" name="leaves[${rowCount}][proof_file]" class="form-control"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeRow(this, '${tableId}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>`;
        }

        function removeRow(btn, tableId) {
            if (confirm('আপনি কি এই রোটি মুছে ফেলতে চান?')) {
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
