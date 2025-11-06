@extends('layout.app')

@section('title', 'About Lecturer | Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endsection

@section('content')
     <div style="height: 80px;"></div>
    <section id="heroSection" style="max-width: 100dvw; width:100%;height:350px">
        <div class="hero-section w-100 h-100">
            <div class="img-control position-relative w-100 h-100">
                <div class="img-wrapper img-filter d-flex align-items-start overflow-hidden position-absolute w-100 z-n1" style="height: 100%;">
                    <div class="img-university w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">Our Lecturer</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Garuda Muda University</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mt-5 mb-2">
        <div class="container d-flex flex-column gap-3">
            <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                <div class="img-wrapper overflow-hidden">
                    <div class="mnft dfbg h-100 rounded-4"></div>
                </div>
                <div class="w-100 p-3">
                    <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                        <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                        <div class="fs-3 fw-semibold">Muhammad Nadhif Fadhillah Toziri, M.Ked.</div>
                    </div>
                    <div>
                        @php
                            $mnft_course = ['Dental Histology','Materials Science Dentristry','Oral Surgery','Fundamentals of Health Education','Clinical Teaching Methodology','Pharmaceutical Chemistry','Pharmaceutics','Pharmacology and Toxicology']
                        @endphp
                        <div class="fs-5 mb-1">Teaching</div>
                        <div class="d-flex gap-2 w-100 flex-wrap">
                            @foreach ( $mnft_course as $course )
                                <div class="btn btn-sm rounded-pill pe-none bg-primary text-bg" style="text-wrap: nowrap;">{{ $course }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                <div class="img-wrapper overflow-hidden">
                    <div class="rpr dfbg h-100 rounded-4"></div>
                </div>
                <div class="w-100 p-3">
                    <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                        <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                        <div class="fs-3 fw-semibold">Reihan Pasha Ramadhan, M.H.</div>
                    </div>
                    <div>
                        @php
                            $rpr_course = ['Introduction to Criminal Law','General Criminal Law','Special Criminal Law','Introduction to Constitutional Law','Constitutional Theory and Democracy','Indonesian System of Government','Introduction to International Law','International Treaty Law','International Humanitarian Law',]
                        @endphp
                        <div class="fs-5 mb-1">Teaching</div>
                        <div class="d-flex gap-2 w-100 flex-wrap">
                            @foreach ( $rpr_course as $course )
                                <div class="btn btn-sm rounded-pill pe-none bg-primary text-bg" style="text-wrap: nowrap;">{{ $course }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                <div class="img-wrapper overflow-hidden">
                    <div class="ar dfbg h-100 rounded-4"></div>
                </div>
                <div class="w-100 p-3">
                    <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                        <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                        <div class="fs-3 fw-semibold">Muhammad Adita Ramadhani, M.I.Kom.</div>
                    </div>
                    <div>
                        @php
                            $ar_course = ['Introduction to Communication Science','Communication Theory','Introduction to Broadcasting','Television Program Production','Fundamentals of Visual Communication Design','Digital Graphic Design','Business Communication','Business English',]
                        @endphp
                        <div class="fs-5 mb-1">Teaching</div>
                        <div class="d-flex gap-2 w-100 flex-wrap">
                            @foreach ( $ar_course as $course )
                                <div class="btn btn-sm rounded-pill pe-none bg-primary text-bg" style="text-wrap: nowrap;">{{ $course }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                <div class="img-wrapper overflow-hidden">
                    <div class="fai dfbg h-100 rounded-4"></div>
                </div>
                <div class="w-100 p-3">
                    <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                        <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                        <div class="fs-3 fw-semibold">Fahri Akbar Indratama, M.Sos.</div>
                    </div>
                    <div>
                        @php
                            $fai_course = ['Introduction to Political Science','Classical & Modern Political Theory','Introduction to Sociology','Classical & Modern Sociological Theory','Sociology of the Family','Introduction to International Relations','International Relations Theory','Indonesian Foreign Policy',]
                        @endphp
                        <div class="fs-5 mb-1">Teaching</div>
                        <div class="d-flex gap-2 w-100 flex-wrap">
                            @foreach ( $fai_course as $course )
                                <div class="btn btn-sm rounded-pill pe-none bg-primary text-bg" style="text-wrap: nowrap;">{{ $course }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                <div class="img-wrapper overflow-hidden">
                    <div class="amz dfbg h-100 rounded-4"></div>
                </div>
                <div class="w-100 p-3">
                    <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                        <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                        <div class="fs-3 fw-semibold">Ahmad Maulana Zuhdi, M.Kom.</div>
                    </div>
                    <div>
                        @php
                            $amz_course = ['Introduction to Information Technology','Discrete Mathematics','Information Systems Fundamentals','IT Project Management','Information Technology Fundamentals','Computer Networking & Internet','Software Engineering Fundamentals','Software Requirement Engineering',]
                        @endphp
                        <div class="fs-5 mb-1">Teaching</div>
                        <div class="d-flex gap-2 w-100 flex-wrap">
                            @foreach ( $amz_course as $course )
                                <div class="btn btn-sm rounded-pill pe-none bg-primary text-bg" style="text-wrap: nowrap;">{{ $course }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>        
@endsection

@section('js')
@endsection
