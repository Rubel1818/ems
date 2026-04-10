@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nikosh', sans-serif;
        }
    </style>
    {{-- সংরক্ষিত তালিকা --}}
    @if ($children->count() > 0)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-3">
                <h6 class="mb-0 fw-bold text-secondary">
                    <i class="bi bi-list-ul me-2"></i>সন্তানদের তালিকা
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">নাম (বাংলা ও ইংরেজি)</th>
                                <th>NID/জন্ম নিবন্ধন</th>
                                <th>জন্ম তারিখ</th>
                                <th>মন্তব্য</th>
                                <th class="text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($children as $child)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $child->name_bn }}</div>
                                        <div class="text-muted small">{{ $child->name_en }}</div>
                                    </td>
                                    <td>
                                        <span>
                                            {{ bn_num($child->nid_birth_reg ?: 'প্রদান করা হয়নি') }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <i class="bi bi-calendar3 me-1 text-secondary"></i>
                                        {{ bn_date(\Carbon\Carbon::parse($child->dob)->format('d/m/Y')) }}
                                    </td>
                                    <td class="small text-muted">
                                        {{ Str::limit($child->remarks ?: 'নেই', 30) }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if ($child->status != 0)
                                                {{-- এডিট বাটন: স্ট্যাটাস ০ না হলেই কেবল দেখা যাবে --}}
                                                <button type="button"
                                                    class="btn btn-outline-success btn-sm rounded-circle edit-child-btn"
                                                    title="এডিট" data-id="{{ $child->id }}"
                                                    data-name_bn="{{ $child->name_bn }}"
                                                    data-name_en="{{ $child->name_en }}" data-dob="{{ $child->dob }}"
                                                    data-nid="{{ $child->nid_birth_reg }}"
                                                    data-remarks="{{ $child->remarks }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- ডিলিট বাটন: স্ট্যাটাস ০ না হলেই কেবল দেখা যাবে --}}
                                                <form action="{{ route('employee.job.children-info.delete', $child->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-circle"
                                                        onclick="return confirm('আপনি কি এই তথ্যটি মুছে ফেলতে চান?')"
                                                        title="মুছে ফেলুন">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- স্ট্যাটাস ০ হলে একটি লক ব্যাজ দেখাবে --}}
                                                <span class="badge bg-light text-muted border px-2 py-1 small"
                                                    title="অনুমোদিত তথ্য পরিবর্তন করা যাবে না">
                                                    <i class="bi bi-lock-fill"></i> অনুমোদিত
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <div class="alert alert-info shadow-sm border-0 mb-4">
                                    <i class="bi bi-info-circle me-2"></i>কোনো তথ্য সংরক্ষিত নেই।
                                </div>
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


    <main class="col-md-12 content-wrapper">
        <div class="card main-card">
            <div class="card-body p-4">
                <form action="{{ route('employee.job.children-info.store') }}" method="POST" id="childForm">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="form-section-title mb-0">
                            <i class="bi bi-people-fill"></i> <span id="form-title">সন্তান সম্পর্কিত তথ্যাদি</span>
                        </h6>
                        <button type="button" id="add-row-btn" class="btn btn-sm btn-primary" onclick="addRow()">
                            <i class="bi bi-plus-circle me-1"></i>যোগ করুন
                        </button>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-hover border" id="childTable">
                            <thead>
                                <tr class="table-light">
                                    <th class="text-center" style="width: 50px;">ক্রমিক</th>
                                    <th>নাম (বাংলা)</th>
                                    <th>নাম (ইংরেজি)</th>
                                    <th>জন্ম তারিখ</th>
                                    <th>NID/জন্ম নিবন্ধন</th>
                                    <th>মন্তব্য</th>
                                    <th class="text-center">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- যদি আগের কোনো ইনপুট থাকে (ভ্যালিডেশন এরর হওয়ার পর) --}}
                                @if (old('child'))
                                    @foreach (old('child') as $index => $item)
                                        <tr>
                                            <td class="text-center row-index">{{ $index + 1 }}</td>
                                            <input type="hidden" name="child[{{ $index }}][id]"
                                                value="{{ $item['id'] ?? '' }}">
                                            <td>
                                                <input type="text" name="child[{{ $index }}][name_bn]"
                                                    class="form-control form-control-sm @error("child.$index.name_bn") is-invalid @enderror"
                                                    value="{{ $item['name_bn'] }}">
                                                @error("child.$index.name_bn")
                                                    <div class="invalid-feedback d-block" style="font-size: 11px;">
                                                        {{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="child[{{ $index }}][name_en]"
                                                    value="{{ $item['name_en'] }}">
                                            </td>
                                            <td>
                                                <input type="date" name="child[{{ $index }}][dob]"
                                                    class="form-control form-control-sm @error("child.$index.dob") is-invalid @enderror"
                                                    value="{{ $item['dob'] }}">
                                                @error("child.$index.dob")
                                                    <div class="invalid-feedback d-block" style="font-size: 11px;">
                                                        {{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <input type="number" name="child[{{ $index }}][nid_birth_reg]"
                                                    class="form-control form-control-sm @error("child.$index.nid_birth_reg") is-invalid @enderror"
                                                    value="{{ $item['nid_birth_reg'] }}">
                                                @error("child.$index.nid_birth_reg")
                                                    <div class="invalid-feedback d-block" style="font-size: 11px;">
                                                        {{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td><input type="text" class="form-control form-control-sm"
                                                    name="child[{{ $index }}][remarks]"
                                                    value="{{ $item['remarks'] }}"></td>
                                            <td class="text-center">
                                                @if ($index > 0)
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="removeRow(this)">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger disabled"><i
                                                            class="bi bi-trash"></i></button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    {{-- একদম প্রথমবার যখন পেজ লোড হবে --}}
                                    <tr>
                                        <td class="text-center row-index">1</td>
                                        <input type="hidden" name="child[0][id]">
                                        <td>
                                            <input type="text" name="child[0][name_bn]"
                                                class="form-control form-control-sm">
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm"
                                                name="child[0][name_en]"></td>
                                        <td><input type="date" name="child[0][dob]"
                                                class="form-control form-control-sm"></td>
                                        <td><input type="number" name="child[0][nid_birth_reg]"
                                                class="form-control form-control-sm"></td>
                                        <td><input type="text" class="form-control form-control-sm"
                                                name="child[0][remarks]"></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-danger disabled"><i
                                                    class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="button" id="cancel-edit" class="btn btn-secondary d-none"
                            onclick="resetForm()">বাতিল</button>
                        <button type="submit" class="btn btn-primary px-3 shadow-sm" id="submit-btn">
                            সংরক্ষণ
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let rowIndex = 1;

        function addRow() {
            const tableBody = document.querySelector('#childTable tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td class="text-center row-index">${rowIndex + 1}</td>
                <input type="hidden" name="child[${rowIndex}][id]" class="child-id">
                <td><input type="text" class="form-control form-control-sm" name="child[${rowIndex}][name_bn]"></td>
                <td><input type="text" class="form-control form-control-sm" name="child[${rowIndex}][name_en]"></td>
                <td><input type="date" class="form-control form-control-sm" name="child[${rowIndex}][dob]"></td>
                <td><input type="number" class="form-control form-control-sm" name="child[${rowIndex}][nid_birth_reg]"></td>
                <td><input type="text" class="form-control form-control-sm" name="child[${rowIndex}][remarks]"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tableBody.appendChild(newRow);
            rowIndex++;
            updateSerialNumbers();
        }

        function removeRow(btn) {
            btn.closest('tr').remove();
            updateSerialNumbers();
        }

        function updateSerialNumbers() {
            const rows = document.querySelectorAll('#childTable tbody tr');
            rows.forEach((row, index) => {
                row.querySelector('.row-index').innerText = index + 1;
                row.querySelectorAll('input').forEach(input => {
                    let name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
                    }
                });
            });
            rowIndex = rows.length;
        }

        // এডিট ফাংশনালিটি
        document.querySelectorAll('.edit-child-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                resetForm(); // ফরম ক্লিয়ার করে নেয়া
                const data = this.dataset;

                // প্রথম রো-তে ডাটা বসানো
                const firstRow = document.querySelector('#childTable tbody tr');
                firstRow.querySelector('.child-id').value = data.id;
                firstRow.querySelector('input[name="child[0][name_bn]"]').value = data.name_bn;
                firstRow.querySelector('input[name="child[0][name_en]"]').value = data.name_en;
                firstRow.querySelector('input[name="child[0][dob]"]').value = data.dob;
                firstRow.querySelector('input[name="child[0][nid_birth_reg]"]').value = data.nid;
                firstRow.querySelector('input[name="child[0][remarks]"]').value = data.remarks;

                // UI পরিবর্তন
                document.getElementById('form-title').innerText = "সন্তান সম্পর্কিত তথ্য আপডেট করুন";
                document.getElementById('add-row-btn').classList.add('d-none');
                document.getElementById('cancel-edit').classList.remove('d-none');

                // --- এই অংশটি ফর্মকে স্ক্রিনের ওপরে নিয়ে আসবে ---
                const mainCard = document.querySelector('.main-card'); // আপনার মেইন কার্ডের ক্লাস
                mainCard.scrollIntoView({
                    behavior: 'smooth', // ধীরে ধীরে স্ক্রল হবে
                    block: 'start' // কার্ডের শুরুটা স্ক্রিনের ওপরে থাকবে
                });
            });
        });

        function resetForm() {
            const tableBody = document.querySelector('#childTable tbody');
            tableBody.innerHTML = `
                <tr>
                    <td class="text-center row-index">1</td>
                    <input type="hidden" name="child[0][id]" class="child-id">
                    <td><input type="text" class="form-control form-control-sm" name="child[0][name_bn]"></td>
                    <td><input type="text" class="form-control form-control-sm" name="child[0][name_en]"></td>
                    <td><input type="date" class="form-control form-control-sm" name="child[0][dob]"></td>
                    <td><input type="number" class="form-control form-control-sm" name="child[0][nid_birth_reg]"></td>
                    <td><input type="text" class="form-control form-control-sm" name="child[0][remarks]"></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger disabled">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            rowIndex = 1;
            document.getElementById('form-title').innerText = "সন্তান সম্পর্কিত তথ্যাদি";
            document.getElementById('add-row-btn').classList.remove('d-none');
            document.getElementById('cancel-edit').classList.add('d-none');
        }
    </script>
@endsection
