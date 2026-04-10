@extends('user.createForm.layout')

@section('content')
@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                 <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>নতুন স্টাফ যোগ করুন</h5>
            <a href="{{ route('staff.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i>  স্টাফ তালিকা দেখুন
            </a>
        </div>




                <div class="card-body p-4">
                    <form action="{{ route('staff.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- নাম বাংলা ও ইংরেজি -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">নাম (বাংলা)</label>
                                <input type="text" name="name_ban" class="form-control @error('name_ban') is-invalid @enderror" value="{{ old('name_ban') }}" required>
                                @error('name_ban') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Name (English)</label>
                                <input type="text" name="name_eng" class="form-control @error('name_eng') is-invalid @enderror" value="{{ old('name_eng') }}" required>
                                @error('name_eng') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- মোবাইল ও ইমেইল -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">মোবাইল নম্বর</label>
                                <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile') }}" required>
                                @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">ইমেইল ঠিকানা</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- NID নম্বর -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold small">জাতীয় পরিচয়পত্র (NID) নম্বর</label>
                                <input type="text" name="nid" class="form-control @error('nid') is-invalid @enderror" value="{{ old('nid') }}" required>
                                @error('nid') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- পাসওয়ার্ড -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">পাসওয়ার্ড</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">পাসওয়ার্ড নিশ্চিত করুন</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="reset" class="btn btn-light px-4 me-2">বাতিল</button>
                            <button type="submit" class="btn btn-primary px-5">ইউজার তৈরি করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection