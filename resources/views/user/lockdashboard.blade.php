@extends('user.createForm.layout')

@section('content')
    {{-- <link href="https://fonts.maateen.me/nikosh/font.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"> --}}

    {{-- <style>
        .status-container {
            font-family: 'Nikosh', sans-serif;
            max-width: 1000px;

            margin: 50px auto;
        }

        .status-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;

        }

        /* .status-card:hover {
                transform: translateY(-5px);
            } */

        .status-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .pulse-animation {
            animation: pulse-info 2s infinite;
        }

        @keyframes pulse-info {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }
    </style> --}}
    <style>
    </style>

    <div class="container status-container">
        <div class="row justify-content-center">
            <div class="col-md-10 text-center">

                {{-- আবেদন জমা হয়েছে (Submitted) --}}
                @if (auth()->user()->status === 'submitted')
                    <div class="bg-light">
                        <div class="card-body p-1">
                            <div class="status-icon text-info pulse-animation">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-3">আবেদন যাচাই প্রক্রিয়াধীন</h3>
                            <p class="text-muted fs-5">
                                আপনার সকল তথ্য সফলভাবে সংগৃহীত হয়েছে। বর্তমানে সংস্থাপন অধিশাখা তথ্যগুলো যাচাই করছে।
                                অনুগ্রহ করে পরবর্তী নির্দেশনার জন্য অপেক্ষা করুন।
                            </p>
                            <div class="mt-4">
                                <span class="badge rounded-pill bg-info px-4 py-2">ধৈর্য ধারণের জন্য ধন্যবাদ</span>
                            </div>
                        </div>
                    </div>

                    {{-- আবেদন অনুমোদিত (Approved) --}}
                @elseif(auth()->user()->status === 'approved')
                    <div class="card status-card shadow-lg border-start border-5 border-success bg-white">
                        <div class="card-body p-5">
                            <div class="status-icon text-success">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-3">অভিনন্দন! যাচাই সফল হয়েছে</h3>
                            <p class="text-muted fs-5">
                                আপনার প্রদানকৃত তথ্যগুলো সফলভাবে যাচাই ও অনুমোদিত হয়েছে।
                            </p>

                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
