@extends('user.createForm.layout')

@section('content')
    <div class="container py-1">
        {{-- সাকসেস মেসেজ --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ইনপুট কার্ড --}}
        <div class="card shadow-sm border-0 rounded-3 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">নতুন সেকশন/শাখা যোগ করুন</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('sections.store') }}" id="sectionForm">
                    @csrf
                    <input type="hidden" name="parent_id" id="parentId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">সেকশন নাম (বাংলা)</label>
                            <input type="text" name="section_name_bn" class="form-control bg-light border-0 py-2"
                                placeholder="উদা: প্রশাসন শাখা" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">সেকশন নাম (English)</label>
                            <input type="text" name="section_name_en" class="form-control bg-light border-0 py-2"
                                placeholder="Ex: Admin Section" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অনুবিভাগ</label>
                            <select name="sub_division" id="subDivision" class="form-select bg-light border-0 py-2">
                                <option value="">নির্বাচন করুন</option>
                                @foreach ($sectionsTree as $sec)
                                    <option value="{{ $sec->id }}">{{ $sec->section_name_bn }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অধিশাখা</label>
                            <select name="sub_branch" id="subBranch" class="form-select bg-light border-0 py-2" disabled>
                                <option value="">প্রথমে অনুবিভাগ নির্বাচন করুন</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">শাখা</label>
                            <select name="branch" id="branch" class="form-select bg-light border-0 py-2" disabled>
                                <option value="">প্রথমে অধিশাখা নির্বাচন করুন</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" id="saveBtn" class="btn btn-primary py-2 shadow-sm rounded-pill"
                                disabled>
                                <i class="bi bi-plus-lg me-1"></i> যোগ করুন
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- সেকশন তালিকা টেবিল --}}
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">সেকশন তালিকা</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="py-3">সেকশন নাম (বাংলা)</th>
                                <th class="py-3">সেকশন নাম (EN)</th>
                                <th class="py-3">প্যারেন্ট</th>
                                <th class="px-4 py-3 text-center">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $counter = 0;
                                function displaySection($section, &$counter, $depth = 0)
                                {
                                    $counter++;
                                    $csrf = csrf_field();
                                    $method = method_field('DELETE');
                                    $editUrl = route('sections.edit', $section->id);
                                    $deleteUrl = route('sections.destroy', $section->id);
                                    $parentName = $section->parent ? $section->parent->section_name_bn : 'রুট লেভেল';
                                    echo "<tr>
                                        <td class=\"px-4 py-3 text-muted\">{$counter}</td>
                                        <td class=\"py-3 fw-bold\" style=\"padding-left: " .
                                        ($depth * 20 + 16) .
                                        "px;\">{$section->section_name_bn}</td>
                                        <td class=\"py-3 text-muted\">{$section->section_name_en}</td>
                                        <td class=\"py-3 text-muted\">{$parentName}</td>
                                        <td class=\"px-4 py-3 text-center\">
                                            <div class=\"d-flex justify-content-center gap-2\">
                                                <a href=\"{$editUrl}\" class=\"btn btn-sm btn-outline-primary rounded-pill px-3\"><i class=\"bi bi-pencil-square\"></i> এডিট</a>
                                                <form action=\"{$deleteUrl}\" method=\"POST\" onsubmit=\"return confirm('আপনি কি নিশ্চিতভাবে এই সেকশনটি মুছে ফেলতে চান?')\" style=\"display:inline;\">
                                                    {$csrf}
                                                    {$method}
                                                    <button type=\"submit\" class=\"btn btn-sm btn-outline-danger rounded-pill px-3\"><i class=\"bi bi-trash\"></i> ডিলিট</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>";
                                    if (isset($section->children)) {
                                        foreach ($section->children as $child) {
                                            displaySection($child, $counter, $depth + 1);
                                        }
                                    }
                                }
                            @endphp
                            @foreach ($sectionsTree as $section)
                                @php displaySection($section, $counter) @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .container {
            font-family: 'Nikosh', sans-serif;
        }

        .form-control:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
            border: 1px solid #0d6efd !important;
            font-family: 'Nikosh', sans-serif;
        }
    </style>

    <script>
        const sections = @json($sections);
        const sectionsTree = @json($sectionsTree);

        document.getElementById('subDivision').addEventListener('change', function() {
            const subDivisionId = this.value;
            const subBranchSelect = document.getElementById('subBranch');
            const branchSelect = document.getElementById('branch');
            const saveBtn = document.getElementById('saveBtn');

            subBranchSelect.innerHTML = '<option value="">নির্বাচন করুন</option>';
            branchSelect.innerHTML = '<option value="">প্রথমে অধিশাখা নির্বাচন করুন</option>';
            branchSelect.disabled = true;
            saveBtn.disabled = true;

            if (subDivisionId) {
                const subDivision = sections.find(s => s.id == subDivisionId);
                if (subDivision && subDivision.children) {
                    subDivision.children.forEach(child => {
                        const option = document.createElement('option');
                        option.value = child.id;
                        option.textContent = child.section_name_bn;
                        subBranchSelect.appendChild(option);
                    });
                    subBranchSelect.disabled = false;
                }
            } else {
                subBranchSelect.disabled = true;
            }
        });

        document.getElementById('subBranch').addEventListener('change', function() {
            const subBranchId = this.value;
            const branchSelect = document.getElementById('branch');
            const saveBtn = document.getElementById('saveBtn');

            branchSelect.innerHTML = '<option value="">নির্বাচন করুন</option>';
            saveBtn.disabled = true;

            if (subBranchId) {
                const subBranch = sections.find(s => s.id == subBranchId);
                if (subBranch && subBranch.children) {
                    subBranch.children.forEach(child => {
                        const option = document.createElement('option');
                        option.value = child.id;
                        option.textContent = child.section_name_bn;
                        branchSelect.appendChild(option);
                    });
                    branchSelect.disabled = false;
                }
            } else {
                branchSelect.disabled = true;
            }
        });

        document.getElementById('branch').addEventListener('change', function() {
            const branchId = this.value;
            const saveBtn = document.getElementById('saveBtn');
            const parentIdInput = document.getElementById('parentId');

            if (branchId) {
                parentIdInput.value = branchId;
                saveBtn.disabled = false;
            } else {
                parentIdInput.value = '';
                saveBtn.disabled = true;
            }
        });
    </script>
@endsection
