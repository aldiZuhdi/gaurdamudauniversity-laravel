@extends('layout.app')

@section('title', 'About Rector | Garuda Muda University')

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
                        <div class="fs-1 text-primary fw-bold">Our Rector</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Garuda Muda University</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="lecturer mb-5">
            <div class="container my-3 d-flex flex-column gap-4 ">
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="mnft dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-4 fw-semibold">Rector</div>
                        </div>
                        <div class="fs-2 fw-semibold text-accent">-Muhammad Nadhif Fadhilah Toziri, S.H., Ph.D.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="amz dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-4 fw-semibold">Vice-Rector for Academic Affairs, Research, and Innovation</div>
                        </div>
                        <div class="fs-2 fw-semibold text-accent">-Ahmad Maulana Zuhdi, S.T., MBA.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="ar dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-4 fw-semibold">Vice-Rector for Resources</div>
                        </div>
                        <div class="fs-2 fw-semibold text-accent">-Muhammad Adita Ramadhani, S.Th., MSi.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="fai dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-4 fw-semibold">Vice-Rector for Partnership</div>
                        </div>
                        <div class="fs-2 fw-semibold text-accent">-Fahri Akbar Indratama, S.E., M.M.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="rpr dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-4 fw-semibold">International Chancellor</div>
                        </div>
                        <div class="fs-2 fw-semibold text-accent">-Reihan Pasha Ramadhan , M.Kom.</div>
                    </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
@endsection
