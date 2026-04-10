@extends('user.createForm.layout')

@section('content')
    <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background-color: #f0f2f5;
            background-image: radial-gradient(#d1d9e6 0.5px, transparent 0.5px);
            background-size: 20px 20px; /* Subtle grid background */
            font-family: 'Nikosh', sans-serif;
            min-height: 100vh;
        }

        /* --- Govt Grade Premium Card --- */
        .govt-card {
            border: none;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            position: relative;
        }

        .govt-card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 60px 20px;
            text-align: center;
            color: white;
            position: relative;
        }

        /* Decorative Pattern */
        .govt-card-header::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.1;
        }

        .main-icon-wrapper {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: pulse-border 2s infinite;
        }

        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }

        .welcome-h1 {
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: -25px;
            z-index: 10;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-portal {
            background: #1e3c72;
            color: white;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
            text-decoration: none;
        }

        .btn-portal:hover {
            background: #2a5298;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.3);
        }

        /* Mobile Optimization */
        @media (max-width: 768px) {
            .welcome-h1 { font-size: 1.8rem; }
            .govt-card-header { padding: 40px 15px; }
            .main-icon-wrapper { width: 80px; height: 80px; }
        }
    </style>

    @role('stuff')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 animate__animated animate__fadeIn">
                @if ($message)
                    <div class="govt-card">
                        <div class="govt-card-header">
                            <div class="main-icon-wrapper">
                                <i class="bi bi-person-badge text-white fs-1"></i>
                            </div>
                            <h1 class="welcome-h1">
                                {{ $message['title'] ?? 'স্বাগতম, Gems PDS ড্যাশবোর্ড' }}
                            </h1>
                            <p class="opacity-75 fs-5">মন্ত্রিপরিষদ বিভাগের ১০-২০তম গ্রেডের কর্মকর্তা-কর্মচারীর তথ্যের ডিজিটাল ডাটাবেজ সিস্টেম</p>
                        </div>

                        <div class="text-center">
                            @php $status = auth()->user()->status; @endphp
                            
                            @if ($status === 'approved')
                                <div class="status-pill bg-success text-white animate__animated animate__bounceIn">
                                    <i class="bi bi-patch-check-fill me-2"></i> প্রোফাইলটি অনুমোদিত
                                </div>
                            @elseif ($status === 'rejected')
                                <div class="status-pill bg-danger text-white">
                                    <i class="bi bi-exclamation-octagon-fill me-2"></i> প্রোফাইলটি বাতিল করা হয়েছে
                                </div>
                            @elseif ($status === 'draft')
                                <div class="status-pill bg-warning text-dark">
                                    <i class="bi bi-pencil-square me-2"></i> তথ্য প্রদান অসম্পূর্ণ (ড্রাফট)
                                </div>
                            @else
                                <div class="status-pill bg-info text-white">
                                    <i class="bi bi-clock-history me-2"></i> আপনার আবেদনটি যাচাইধীন রয়েছে
                                </div>
                            @endif
                        </div>

                        <div class="card-body p-4 p-md-5 text-center">
                            <div class="row g-4 justify-content-center mb-4">
                                <div class="col-md-10">
                                    <p class="text-muted fs-5 leading-relaxed">
                                        এই পোর্টালে আপনার ব্যক্তিগত এবং পেশাগত তথ্যের একটি আধুনিক, নিরাপদ এবং স্বচ্ছ ডিজিটাল সংরক্ষণাগার তৈরি করা হয়েছে। 
                                        যেকোনো প্রয়োজনে আপনার প্রোফাইল আপডেট রাখুন।
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-light p-3 text-center border-0">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i> কোনো সমস্যার সম্মুখীন হলে আপনার আইসিটি সেল (ICT Cell) এর সাথে যোগাযোগ করুন।
                            </small>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endrole
@endsection