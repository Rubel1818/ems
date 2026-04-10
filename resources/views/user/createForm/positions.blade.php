@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
            background-color: #f8f9fa;
        }

        /* ড্রপডাউন সাব-মেনু ডিজাইন */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .submenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            min-width: 220px;
            background: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            z-index: 1050;
            list-style: none;
            padding: 5px 0;
        }

        .dropdown-submenu:hover>.submenu {
            display: block;
        }

        .dropdown-item {
            cursor: pointer;
            padding: 8px 15px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: #0d6efd;
            color: white !important;
        }

        /* টেবিল রেসপন্সিভ ফিক্স */
        .table-responsive {
            overflow: visible !important;
        }

        .serial-no {
            font-weight: bold;
            width: 50px;
        }
    </style>

    <div class="container-fluid py-4">
        {{-- ১. সংরক্ষিত তালিকা --}}
        @if ($existingPositions->count() > 0)
            <div class="card shadow-sm mb-5">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">সংরক্ষিত পদায়নের তালিকা</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">পদবী</th>
                                    <th>শাখা/বিভাগ</th>
                                    <th>সময়কাল</th>
                                    <th>প্রমাণক</th>
                                    <th class="text-center">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($existingPositions as $item)
                                    <tr>
                                        <td class="ps-4">{{ $item->designation->designation_name_bn ?? 'N/A' }}</td>
                                        <td>{{ $item->section->section_name_bn ?? 'N/A' }}</td>
                                        <td>
                                            <small>
                                                {{ \Carbon\Carbon::parse($item->from_date)->format('d/m/Y') }} -
                                                {{ $item->to_date ? \Carbon\Carbon::parse($item->to_date)->format('d/m/Y') : 'চলমান' }}
                                            </small>
                                        </td>
                                        <td>
                                            @if ($item->proof_file)
                                                <a href="{{ asset('storage/' . $item->proof_file) }}" target="_blank"
                                                    class="btn btn-sm btn-light border"><i
                                                        class="bi bi-file-earmark-pdf text-danger"></i> দেখুন</a>
                                            @else
                                                <span class="text-muted small">ফাইল নেই</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{-- যদি স্ট্যাটাস ০ না হয়, তবেই এডিট এবং ডিলিট বাটন দেখাবে --}}
                                            @if ($item->status != 0)
                                                {{-- এডিট বাটন --}}
                                                <button class="btn btn-sm btn-outline-success edit-pos-btn"
                                                    data-info="{{ json_encode([
                                                        'id' => $item->id,
                                                        'designation_id' => $item->designation_id,
                                                        'section_id' => $item->section_id,
                                                        'from_date' => $item->from_date ? \Carbon\Carbon::parse($item->from_date)->format('Y-m-d') : '',
                                                        'to_date' => $item->to_date ? \Carbon\Carbon::parse($item->to_date)->format('Y-m-d') : '',
                                                    ]) }}"
                                                    data-section-name="{{ $item->section->section_name_bn ?? '' }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন --}}
                                                <form action="{{ route('employee.job.positions.destroy', $item->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('আপনি কি নিশ্চিতভাবে ডিলিট করতে চান?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- স্ট্যাটাস ০ হলে একটি লক আইকন বা মেসেজ দেখাতে পারেন (ঐচ্ছিক) --}}
                                                <span>অনুমোদিত</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">কোন তথ্য নেই।</td>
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

        {{-- ২. ইনপুট ফর্ম --}}
        <form action="{{ route('employee.job.positions.store', $user->id) }}" method="POST" enctype="multipart/form-data"
            id="position-form">
            @csrf
            <input type="hidden" name="id" id="edit_id">

            <div class="card shadow-sm" id="form-card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold" id="form-title">পদায়নের তথ্য যোগ করুন</h6>
                    <div>
                        <button type="button" id="cancel-edit" class="btn btn-secondary btn-sm d-none"
                            onclick="resetForm()">বাতিল</button>
                        <button type="button" id="add-row-btn" class="btn btn-primary btn-sm" onclick="addRow()"><i
                                class="bi bi-plus"></i> আরও যোগ করুন</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="job_positions_table">
                            <thead class="table-light">
                                <tr class="text-center small">
                                    <th>ক্রমিক</th>
                                    <th>পদবী</th>
                                    <th>শাখা</th>
                                    <th>শুরুর তারিখ</th>
                                    <th>শেষ তারিখ</th>
                                    <th>প্রমাণক</th>
                                    <th>#</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="row_0">
                                    <td class="text-center serial-no">১.</td>
                                    <td>
                                        <select name="positions[0][designation_id]" id="designation_id_0"
                                            class="form-select form-select-sm" required>
                                            <option value="">নির্বাচন করুন</option>
                                            @foreach ($existingDesignations as $d)
                                                <option value="{{ $d->id }}">{{ $d->designation_name_bn }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <input type="hidden" name="positions[0][section_id]" id="sectionId_0" required>
                                            <button
                                                class="btn btn-sm btn-light border w-100 text-start d-flex justify-content-between align-items-center"
                                                type="button" id="sectionDropdownBtn_0" data-bs-toggle="dropdown">
                                                <span id="selectedSectionText_0">শাখা নির্বাচন করুন</span>
                                                <i class="bi bi-chevron-down"></i>
                                            </button>
                                            <ul class="dropdown-menu shadow w-100">
                                                {!! renderSectionTree($sectionsTree, 0) !!}
                                            </ul>
                                        </div>
                                    </td>
                                    <td><input type="date" name="positions[0][from_date]" id="from_date_0"
                                            class="form-control form-control-sm" required></td>
                                    <td><input type="date" name="positions[0][to_date]" id="to_date_0"
                                            class="form-control form-control-sm"></td>
                                    <td><input type="file" name="positions[0][proof_file]"
                                            class="form-control form-control-sm"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm text-muted disabled"><i
                                                class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary px-3 shadow-sm" id="submit-btn">
                            সংরক্ষণ
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @php
        function renderSectionTree($nodes, $rowIndex)
        {
            $html = '';
            foreach ($nodes as $node) {
                $hasChildren = count($node->children) > 0;
                $html .= '<li class="' . ($hasChildren ? 'dropdown-submenu' : '') . '">';
                $html .=
                    '<a class="dropdown-item section-option" href="javascript:void(0)" 
                            data-row="PLACEHOLDER_ROW" 
                            data-id="' .
                    $node->id .
                    '" 
                            data-name="' .
                    $node->section_name_bn .
                    '">' .
                    $node->section_name_bn .
                    '</a>';
                if ($hasChildren) {
                    $html .= '<ul class="submenu shadow-sm">';
                    $html .= renderSectionTree($node->children, $rowIndex);
                    $html .= '</ul>';
                }
                $html .= '</li>';
            }
            // আমরা জেনারেট করার সময় সব জায়গায় PLACEHOLDER রাখছি যা পরে JS দিয়ে পরিবর্তন করা হবে
            return str_replace('PLACEHOLDER_ROW', $rowIndex, $html);
        }
    @endphp

    <script>
        const getBnNum = (n) => String(n).replace(/\d/g, d => "০১২৩৪৫৬৭৮৯" [d]);
        // শুরুতে সার্ভার থেকে ট্রি নিয়ে রাখা (PLACEHOLDER সহ)
        const sectionsTreeHtml = `{!! str_replace(["\r", "\n", "'"], ['', '', "\\'"], renderSectionTree($sectionsTree, 'TEMP_ID')) !!}`;

        // ১. শাখা সিলেকশন ইভেন্ট (Delegation)
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('section-option')) {
                e.preventDefault();
                const id = e.target.dataset.id;
                const name = e.target.dataset.name;
                const row = e.target.dataset.row;

                document.getElementById(`sectionId_${row}`).value = id;
                document.getElementById(`selectedSectionText_${row}`).textContent = name;

                // ড্রপডাউন বন্ধ করা
                const btn = document.getElementById(`sectionDropdownBtn_${row}`);
                const dropdown = bootstrap.Dropdown.getOrCreateInstance(btn);
                dropdown.hide();
            }
        });

        // ২. রো অ্যাড করা
        function addRow() {
            const tbody = document.querySelector('#job_positions_table tbody');
            const rowCount = tbody.rows.length;
            const newRow = tbody.insertRow();
            newRow.id = `row_${rowCount}`;

            const dOptions =
                `@foreach ($existingDesignations as $d)<option value="{{ $d->id }}">{{ $d->designation_name_bn }}</option>@endforeach`;
            const dynamicTree = sectionsTreeHtml.split('TEMP_ID').join(rowCount);

            newRow.innerHTML = `
                <td class="text-center serial-no">${getBnNum(rowCount + 1)}.</td>
                <td><select name="positions[${rowCount}][designation_id]" class="form-select form-select-sm" required><option value="">নির্বাচন করুন</option>${dOptions}</select></td>
                <td>
                    <div class="dropdown">
                        <input type="hidden" name="positions[${rowCount}][section_id]" id="sectionId_${rowCount}" required>
                        <button class="btn btn-sm btn-light border w-100 text-start d-flex justify-content-between align-items-center" type="button" id="sectionDropdownBtn_${rowCount}" data-bs-toggle="dropdown">
                            <span id="selectedSectionText_${rowCount}">শাখা নির্বাচন করুন</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <ul class="dropdown-menu shadow w-100">${dynamicTree}</ul>
                    </div>
                </td>
                <td><input type="date" name="positions[${rowCount}][from_date]" class="form-control form-control-sm" required></td>
                <td><input type="date" name="positions[${rowCount}][to_date]" class="form-control form-control-sm"></td>
                <td><input type="file" name="positions[${rowCount}][proof_file]" class="form-control form-control-sm"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
            `;
        }

        function removeRow(btn) {
            btn.closest('tr').remove();
            updateSerials();
        }

        function updateSerials() {
            document.querySelectorAll('#job_positions_table tbody tr').forEach((tr, i) => {
                tr.querySelector('.serial-no').innerText = getBnNum(i + 1) + '.';
            });
        }

        // ৩. এডিট লজিক
        // ৩. এডিট লজিক (আপডেট করা কোড)
        // ৩. এডিট লজিক
        document.querySelectorAll('.edit-pos-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const data = JSON.parse(this.dataset.info);
                resetForm();

                document.getElementById('edit_id').value = data.id;
                document.getElementById('designation_id_0').value = data.designation_id;
                document.getElementById('sectionId_0').value = data.section_id;
                document.getElementById('selectedSectionText_0').textContent = this.dataset.sectionName;

                // তারিখ সেট করা (সরাসরি ভ্যালু বসিয়ে দিন)
                if (data.from_date) {
                    document.getElementById('from_date_0').value = data.from_date;
                }

                if (data.to_date) {
                    document.getElementById('to_date_0').value = data.to_date;
                }

                // UI পরিবর্তন
                document.getElementById('form-title').innerText = "তথ্য আপডেট করুন";
                document.getElementById('submit-btn').innerText = "আপডেট করুন";
                document.getElementById('add-row-btn').classList.add('d-none');
                document.getElementById('cancel-edit').classList.remove('d-none');

                window.scrollTo({
                    top: document.getElementById('form-card').offsetTop - 20,
                    behavior: 'smooth'
                });
            });
        });

        function resetForm() {
            document.getElementById('position-form').reset();
            document.getElementById('edit_id').value = '';
            document.getElementById('selectedSectionText_0').textContent = 'শাখা নির্বাচন করুন';

            const tbody = document.querySelector('#job_positions_table tbody');
            while (tbody.rows.length > 1) tbody.deleteRow(1);

            document.getElementById('form-title').innerText = "পদায়নের তথ্য যোগ করুন";
            document.getElementById('submit-btn').innerText = "সংরক্ষণ করুন";
            document.getElementById('add-row-btn').classList.remove('d-none');
            document.getElementById('cancel-edit').classList.add('d-none');
        }
    </script>
@endsection
