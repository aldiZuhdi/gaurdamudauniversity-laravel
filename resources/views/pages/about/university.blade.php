@extends('layout.app')

@section('title', 'About University | Garuda Muda University')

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
                        <div class="fs-1 text-primary fw-bold">About University</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Garuda Muda University</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mt-5">
        <div class="container">
                <div class="grid-program mb-5 gap-3 overflow-hidden rounded-4">
                    <div class="left p-3 overflow-hidden">
                        <div class="d-flex align-items-center justify-content-start gap-3 mb-3">
                            <i class="fa-solid fa-graduation-cap fs-3 text-secondary"></i>
                            <div class="fs-2 fw-semibold">Our University</div>
                        </div>
                        <div>
                            <p class="text-justify h-100">Established in 1978, UGM (University Garuda Muda) is a leading private university located in Cikarang, West Java, committed to delivering high-quality education, fostering innovation, and nurturing ethical future leaders. With over four decades of experience, UGM has built a reputation as a center of academic excellence in the heart of Indonesia’s industrial corridor. The university is grounded in strong values integrity, inclusivity, and global readiness making it a top choice for students seeking both academic and personal growth.
                            <br><br>
                           UGM offers a variety of undergraduate and postgraduate programs through its five core faculties: the Faculty of Law, Faculty of Medicine, Faculty of Social and Political Science, Faculty of Informatics and Engineering, and Faculty of Communication Sciences. Each faculty is supported by expert academic staff, modern facilities, and a curriculum designed to balance theory with real-world practice. UGM also encourages cross-disciplinary collaboration, student research, and internships to better prepare graduates for a competitive and evolving job market.
                            <br><br>
                            Strategically situated at Jl. Pendidikan No. 88, Lippo Cikarang, Cibatu, Bekasi, West Java 17530, UGM is easily accessible from Jakarta and surrounding areas. Its location in a major industrial and business district offers students unique access to real-world learning environments and career networking opportunities. University Garuda Muda continues to grow as a trusted educational institution in West Java, committed to producing graduates who lead with vision, knowledge, and purpose.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-maps"></div>
                    </div>
                </div>
        </div>
    </section>        
@endsection

@section('js')
@endsection
