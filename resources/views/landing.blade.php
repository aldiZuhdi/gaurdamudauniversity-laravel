@extends('layout.app')

@section('title', 'Landing Page | Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endsection

@section('content')
    <section id="hero" class="hero d-flex flex-column gap-0 w-100 mb-5 overflow-hidden" style="padding-top: 70px;">
        <div class="container-fluid px-0 w-100">
            <img class="w-100" src="{{ asset('assets/images/banner-1.jpg') }}" alt="admission of new student">
        </div>
        <div class=" three-card-layout container py-2 d-flex gap-2 justify-content-center w-100">
            <div class="card-container d-flex flex-column gap-0 w-100 border border-2 rounded-4 overflow-hidden" style="min-width: 18rem;" data-aos="zoom-in-right">
                <div class="card p-2 m-0 d-flex align-items-center flex-row gap-2 rounded-0 border-0 bg-primary-highlight">
                    <i class="fa-solid fa-school-flag fs-3 d-flex align-items-center text-bg"></i>
                    <div class="fw-bold fs-4 text-bg">University</div>
                </div>
                <div class="card h-100 w-100 border-0 rounded-top-0">
                    <img src="{{ asset('assets/images/main-building.jpg') }}" class="card-img-top rounded-0" alt="Main building">
                    <div class="card-body">
                        <p class="card-text">Garuda Muda University is a leading education and research center that continues to innovate in the development of science and technology. As an academic institution oriented towards global excellence, Garuda University is committed to producing graduates who are competitive, broad-minded, and ready to face world challenges.</p>
                        <a href="" class="text-decoration-none link-to d-flex align-items-center gap-2">More
                            <i class="fa-solid fa-arrow-right icon-caption mt-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-container d-flex flex-column gap-0 w-100 border border-2 rounded-4 overflow-hidden" style="min-width: 18rem;" data-aos="zoom-in-up">
                <div class="card p-2 m-0 d-flex align-items-center flex-row gap-2 rounded-0 border-0 bg-primary">
                    <i class="fa-solid fa-book fs-3 d-flex align-items-center text-bg"></i>
                    <div class="fw-bold fs-4 text-bg">M-Smart</div>
                </div>
                <div class="card h-100 w-auto border-0 rounded-top-0">
                    <img src="{{ asset('assets/images/faculty.jpg') }}" class="card-img-top rounded-0" alt="Main building">
                    <div class="card-body">
                        <p class="card-text">With integrated advanced technology, M-Smart presents digital education solutions that boost productivity, ease academic administration, and create a more modern and interactive learning ecosystem. </p>
                        <a href="" class="text-decoration-none link-to d-flex align-items-center gap-2">More
                            <i class="fa-solid fa-arrow-right icon-caption mt-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-container d-flex flex-column gap-0 w-100 border border-2 rounded-4 overflow-hidden" style="min-width: 18rem;" data-aos="zoom-in-left">
                <div class="card p-2 m-0 d-flex align-items-center flex-row gap-2 border-0 rounded-0 bg-primary-shadow">
                    <i class="fa-solid fa-graduation-cap fs-3 d-flex align-items-center text-bg"></i>
                    <div class="fw-bold fs-4 text-bg">Student Forum</div>
                </div>
                <div class="card h-100 w-100 border-0 rounded-top-0">
                    <img src="{{ asset('assets/images/learn.jpg') }}" class="card-img-top rounded-0" alt="Main building">
                    <div class="card-body">
                        <p class="card-text">The forum serves as a platform for student innovation and aspirations, allowing them to actively participate in academic development, organizations, and various campus activities. With a structured system and easy access, the Student Forum helps create a more dynamic and inclusive learning ecosystem. </p>
                        <a href="" class="text-decoration-none link-to d-flex align-items-center gap-2">More
                            <i class="fa-solid fa-arrow-right icon-caption mt-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mb-5">
        <div class="container">
            <div class="narative">
                <div class="d-flex align-items-center gap-3">
                    <div class="h-auto">
                        <i class="fa-solid fa-circle-question text-secondary fs-1 animate__animated animate__flash animate__infinite animate__slow"></i>
                    </div>
                    <div class="h-100 d-flex align-items-center">
                        <div class="text-accent fs-2 fw-semibold">Why Garuda Muda University</div>
                    </div>
                </div>
                <div class="w-100 pt-3">
                    <p class="fs-6 text-justify">We are committed to providing a learning experience that is not only in the classroom, but also enriches students' insights and skills for the future. Discover the various academic and professional opportunities available on our campus. <br><br>
                    Garuda Muda University is dedicated to excellence in education, research, and the development of students who are ready to become innovative leaders in various fields. Strategically located in the center of education and industry, this university is a place for thousands of students from various backgrounds to develop and contribute on a national and global scale. With modern facilities and industry-based curriculum, Garuda Muda University is the main choice for those who want to achieve academic and professional success.</p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="accordion" id="accordionExample">
                <div class="accordion-item rounded-top-4 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Learning Language</button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            The <strong>English Learning Program</strong> at Garuda Muda University is designed to help students develop comprehensive English skills, from everyday communication to academic and professional use. With interactive learning methods, students can improve their speaking, writing, reading and listening skills effectively. <br> <br>
                            The program offers a supportive environment with discussion-based classes, access to digital materials, and hands-on practice through activities such as debates, presentations, and conversation simulations. With a modern and practice-based approach, Garuda Muda University ensures that students have English language skills that are ready to compete on a global level.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Internship Program</button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            The <strong>3-time internship program</strong> at Mtira company organized by Garuda Muda University provides an opportunity for students to experience the industry firsthand. With a phased internship approach, students will gain in-depth insights into the world of work, hone professional skills, and build connections with experts in their fields. <br><br>
                            Each stage of the internship is designed to enhance academic understanding with real-life experience, from observation, practical training, to hands-on project implementation at Mtira companies. With guidance from experienced mentors, students can develop competencies that are relevant to industry needs and increase their competitiveness in the professional world.
                        </div>
                    </div>
                </div>
                <div class="accordion-item rounded-bottom-4 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Campus Area</button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Garuda Muda University offers a <strong>green, beautiful, and comfortable campus atmosphere</strong>, creating an inspiring learning environment for students. With spacious gardens, shady trees, and cool open areas, the campus is an ideal place to study, discuss, and relax. <br><br>
                            Shaded pedestrian paths and green open spaces allow students to enjoy fresh air while developing innovative ideas. This green ecosystem concept not only supports comfort, but also reflects Garuda Muda University's commitment to environmental sustainability and the well-being of the academic community. 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container pt-5">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <i class="fa-solid fa-trophy fs-1 text-secondary"></i>
                </div>
                <div>
                    <div class="fs-2 fw-semibold">Our Achievement</div>
                </div>
            </div>
            <div class="w-100 d-flex achievement counter-section justify-content-between align-items-start bg-grey gap-2 py-5 px-3 rounded-4 mt-3">
                <div class="w-100 text-accent d-flex flex-column justify-content-center p-3 rounded-2" style="min-width:12rem;">
                    <div class="d-flex align-items-start justify-content-center">
                        <div class="fs-3 fw-semibold counter">1</div>
                        <div class="fs-6 fw-semibold">st</div>
                    </div>
                    <div class="">
                        <div class="fs-6 fw-medium text-center">Ranking of students with the best future</div>
                    </div>
                </div>
                <div class="w-100 text-accent d-flex flex-column justify-content-center p-3 rounded-2" style="min-width:12rem;">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="fs-3 fw-semibold">></div>
                        <div class="fs-3 fw-semibold counter">32</div>
                    </div>
                    <div class="">
                        <div class="fs-6 fw-medium text-center">Students from different countries</div>
                    </div>
                </div>
                <div class="w-100 text-accent d-flex flex-column justify-content-center p-3 rounded-2" style="min-width:12rem;">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="fs-3 fw-semibold counter">87</div>
                        <div class="fs-3 fw-semibold">%</div>
                    </div>
                    <div class="">
                        <div class="fs-6 fw-medium text-center">Student assessment of learning on campus</div>
                    </div>
                </div>
                <div class="w-100 text-accent d-flex flex-column justify-content-center p-3 rounded-2" style="min-width:12rem;">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="fs-3 fw-semibold counter">5.000</div>
                        <div class="fs-3 fw-semibold">+</div>
                    </div>
                    <div class="">
                        <div class="fs-6 fw-medium text-center">Active Student</div>
                    </div>
                </div>
            </div>
            <div class="w-auto record bg-grey gap-5 py-5 px-3 mt-2 rounded-4 d-flex align-items-start justify-content-center prestation">
                <div class="" style="width: 14rem;">
                    <div class="w-100 d-flex justify-content-center" style="height: 100px;">
                        <img src="{{ asset('assets/images/QS-WUR-2025-Badge.png') }}" alt="WUR 2025" style="height: 100%">
                    </div>
                    <div class="text-center">
                        <div class="fs-3 fw-semibold counter">640</div>
                        <div class="fs-6">Garuda Muda University has been ranked 640th in the QS World University Rankings 2025</div>
                    </div>
                </div>
                <div class="" style="width: 14rem;">
                    <div class="w-100 d-flex justify-content-center align-items-center" style="height: 100px;">
                        <img src="{{ asset('assets/images/THE-WUR-2025_CMYK_COL-scaled.jpg') }}" alt="WUR 2025" style="height: 50px;">
                    </div>
                    <div class="text-center">
                        <div class="fs-3 fw-semibold counter">874</div>
                        <div class="fs-6">Garuda Muda University has been ranked as the 874th best campus in the world, and the best campus in Indonesia.</div>
                    </div>
                </div>
            </div>
            <div class="mt-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="h-100 d-flex align-items-center">
                        <i class="h-100 d-flex align-items-center fa-solid fa-handshake fs-1 text-secondary"></i>
                    </div>
                    <div class="lh-1 d-flex align-items-center">
                        <div class="fs-1 fw-semibold">Our Partner</div>
                    </div>
                </div>
                <hr class="border border-primary border-3 opacity-100">
                <div class="w-100 py-2 rounded-3 gap-5 d-flex flex-wrap container-partner justify-content-between">
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/7123025_logo_google_g_icon.png') }}" alt="Google" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/4202105_microsoft_logo_social_social media_icon.png') }}" alt="Microsoft" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/bpjs-kesehatan.svg') }}" alt="BPJS" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/bumn.png') }}" alt="BUMN" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div class="bg-accent p-2 rounded-2">
                            <img src="{{ asset('assets/logo/gojek.png') }}" alt="Gojek" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/hhp_logo.webp') }}" alt="HHP" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/indofarma.png') }}" alt="Indo Farma" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/indonet.png') }}" alt="Indonet" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/kimia farma.png') }}" alt="Kimia Farma" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div class="bg-grey">
                            <img src="{{ asset('assets/logo/kkri.png') }}" alt="KKRI" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/logo-trans7.png') }}" alt="Trans7" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/mnc-new-2015-tagline.png&zc=3&w=141&h=73') }}" alt="MNC" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/pertamina.png') }}" alt="Pertamina" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/siloam.png') }}" alt="Siloam" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/telkom.svg') }}" alt="Telkom" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div class="bg-accent p-2 rounded-2">
                            <img src="{{ asset('assets/logo/transtv-white.png') }}" alt="TransTV" class="img-partner">
                        </div>
                    </div>
                    <div>
                        <div>
                            <img src="{{ asset('assets/logo/untitled-design-6-4590-340_thumb.png') }}" alt="Bio Farma" class="img-partner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="w-100 d-none">
        <div class="container">
            <div>
                <i class="fa-solid fa-newspaper fs-1 text-secondary"></i>
                <div>Hot News</div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/landing.js') }}"></script>
@endsection