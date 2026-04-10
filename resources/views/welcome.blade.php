<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>মন্ত্রিপরিষদ বিভাগ | কর্মচারীদের তথ্য বাতায়ন</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* body {
            font-family: 'Nikosh', sans-serif;
        } */

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Nikosh', sans-serif;
            background-color: #f4f7f6;
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
        }

        .top-stripe {
            height: 5px;
            background: linear-gradient(90deg, #006a4e 50%, #f42a41 50%);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
        }

        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 80px 0;
            /* টপ স্ট্রাইপ ও ফুটোরের জন্য গ্যাপ */
        }

        /* Left Side Content */
        .info-section {
            padding-right: 50px;
        }

        .logo-img {
            width: 50px;
            margin-bottom: 20px;
        }

        .gov-title {
            color: #006a4e;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 5px;
        }

        /* Right Side Login Card */
        .login-card {
            background: #ffffff;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-custom {
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-login {
            background-color: #006a4e;
            color: white;
            border: none;
        }

        .btn-login:hover {
            background-color: #00523d;
            transform: translateY(-2px);
        }

        /* Footer Fixed */
        footer {
            background: #222;
            color: #eee;
            width: 100%;
            padding: 15px 0;
            border-top: 4px solid #f42a41;
            position: fixed;
            bottom: 0;
            z-index: 1000;
        }

        @media (max-width: 991px) {
            .info-section {
                padding-right: 0;
                text-align: center;
                margin-bottom: 40px;
            }

            .main-wrapper {
                padding: 40px 0 150px 0;
            }
        }
    </style>
</head>

<body>
    <div class="top-stripe"></div>

    <div class="main-wrapper">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7 info-section">
                    <img src="{{ asset('images/logo.png') }}" alt="Government Logo" class="logo-img">
                    <h4 class="text-muted fw-bold mb-4">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h4>
                    <h4 class="gov-title">মন্ত্রিপরিষদ বিভাগ</h4>
                    <h4 class="fw-bold mb-3" style="color: #333;">
                        ১০-২০তম গ্রেডের কর্মকর্তা-কর্মচারিদের তথ্য বাতায়ন
                    </h4>
                    <p class="text-muted" style="line-height: 1.8; font-size: 1.2rem;">
                        মন্ত্রিপরিষদ বিভাগে কর্মরত কর্মকর্তা-কর্মচারিদের তথ্য সুশৃঙ্খলভাবে সংরক্ষণ,<br> তৎক্ষণাৎ
                        হালনাগাদ
                        এবং উন্নত ব্যবস্থাপনার একটি সমন্বিত ডিজিটাল প্ল্যাটফর্ম। </p>

                    {{-- <div class="mt-4 d-none d-lg-block">
                        <span class="badge bg-success p-2 px-3 rounded-pill me-2">নিরাপদ</span>
                        <span class="badge bg-danger p-2 px-3 rounded-pill me-2">ডিজিটাল</span>
                        <span class="badge bg-primary p-2 px-3 rounded-pill">দ্রুত</span>
                    </div> --}}
                </div>

                <div class="col-lg-5">
                    <div class="login-card">
                        @auth
                            <div class="text-center">
                                <i class="fa-solid fa-circle-user fa-4x text-success mb-3"></i>
                                <h4 class="mb-4">আপনি লগইন অবস্থায় আছেন</h4>
                                <a href="{{ route('dashboardView') }}" class="btn btn-login btn-custom">
                                    <i class="fa fa-gauge-high me-2"></i> ড্যাশবোর্ড-এ যান
                                </a>
                            </div>
                        @else
                            <h3 class="fw-bold mb-4 text-center" style="color: #444;">লগইন করুন</h3>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">ইমেইল / আইডি</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fa fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="আপনার ইমেইল লিখুন" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">পাসওয়ার্ড</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fa fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control"
                                            placeholder="পাসওয়ার্ড লিখুন" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-login btn-custom shadow-sm mb-3">
                                    <i class="fa fa-sign-in-alt me-2"></i> প্রবেশ করুন
                                </button>

                                <div class="text-center">
                                    <p class="text-muted small">আপনার কি একাউন্ট নেই?
                                        <a href="{{ route('register') }}"
                                            class="text-danger fw-bold text-decoration-none">নতুন নিবন্ধন করুন</a>
                                    </p>
                                </div>
                            </form>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
    </div>



    <footer class="text-center shadow-lg">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start mb-2 mb-md-0">
                    <p class="mb-0 small"> <strong>মন্ত্রিপরিষদ
                            বিভাগ</strong> |
                        সর্বস্বত্ব
                        সংরক্ষিত</p>
                    <p class="mb-0 small opacity-75" style="font-size: 0.75rem;">
                        বাংলাদেশ সচিবালয়, ঢাকা-১০০০ | ফোন: +৮৮০-২-৯৫৫৫০০০
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 small" style="color: #bbb;">
                        ডেভেলপ করেছে: <span class="text-white fw-bold">আইসিটি সেল</span>, মন্ত্রিপরিষদ বিভাগ
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
