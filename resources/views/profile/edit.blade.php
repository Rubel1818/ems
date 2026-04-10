@extends('user.createForm.layout') {{-- layout ফাইলটি যদি সেকশন সাপোর্ট করে তবে @extends ব্যবহার করুন --}}

@section('content')
<style>
    .profile-card {
        transition: transform 0.2s;
    }
    .profile-card:hover {
        transform: translateY(-5px);
    }
    .avatar-circle-lg {
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border: 3px solid #fff;
    }
    body {
        font-family: 'nikosh', sans-serif;
    }
</style>

<div class="container-fluid">
    <div class="row">
        {{-- সাইডবার ইনক্লুড করার সঠিক জায়গা --}}
        

        <main class="col-xl-12 col-md-9 ms-sm-auto col-lg-10 " style="background: #f8f9fa; min-height: 100vh;">
            
            <!-- হেডার অংশ -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark m-0"><i class="bi bi-person-circle me-2 text-primary"></i>প্রোফাইল সেটিংস</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboardView') }}" class="text-decoration-none">ড্যাশবোর্ড</a></li>
                        <li class="breadcrumb-item active">প্রোফাইল</li>
                    </ol>
                </nav>
            </div>

            <!-- সাকসেস মেসেজ -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- বাম পাশ: ব্যক্তিগত তথ্য -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-3 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>ব্যক্তিগত তথ্য আপডেট করুন</h6>
                        </div>
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('profile.update') }}">
                                @csrf
                                @method('patch')

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-muted small">নাম (English)</label>
                                        <input type="text" name="name_eng"
                                            class="form-control @error('name_eng') is-invalid @enderror"
                                            value="{{ old('name_eng', $user->name_eng) }}" required>
                                        @error('name_eng')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-muted small">নাম (বাংলা)</label>
                                        <input type="text" name="name_ban"
                                            class="form-control @error('name_ban') is-invalid @enderror"
                                            value="{{ old('name_ban', $user->name_ban) }}" required>
                                        @error('name_ban')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted small">ইমেল ঠিকানা (Email)</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                    <i class="bi bi-save me-2"></i>সংরক্ষণ করুন
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- পাসওয়ার্ড সেকশন -->
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-key me-2"></i>পাসওয়ার্ড পরিবর্তন করুন</h6>
                        </div>
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('password.update') }}">
                                @csrf
                                @method('put')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small">বর্তমান পাসওয়ার্ড</label>
                                    <input type="password" name="current_password"
                                        class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                                    @error('current_password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-muted small">নতুন পাসওয়ার্ড</label>
                                        <input type="password" name="password"
                                            class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                                        @error('password', 'updatePassword')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold text-muted small">পাসওয়ার্ড নিশ্চিত করুন</label>
                                        <input type="password" name="password_confirmation"
                                            class="form-control">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-dark px-4">পাসওয়ার্ড আপডেট করুন</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- ডান পাশ: ইউজার প্রোফাইল কার্ড -->
                <div class="col-lg-4">
                    <div class="card profile-card shadow-sm border-0 rounded-3 border-top border-4 border-success text-center py-4">
                        <div class="card-body">
                            <div class="avatar-circle-lg mx-auto mb-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                                style="width: 90px; height: 90px; border-radius: 50%;">
                                <i class="bi bi-person-badge fs-1"></i>
                            </div>
                            <h5 class="fw-bold mb-1 text-dark">{{ Auth::user()->name_eng }}</h5>
                            <p class="text-muted small mb-3"><i class="bi bi-envelope me-1"></i>{{ Auth::user()->email }}</p>

                            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                                @foreach (Auth::user()->getRoleNames() as $role)
                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm text-capitalize">
                                        <i class="bi bi-shield-check me-1"></i>{{ $role }}
                                    </span>
                                @endforeach
                            </div>

                            <hr class="my-4 opacity-50">
                            
                           
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- ডিলিট কনফার্মেশন মোডাল -->

@endsection