@extends('layout.app')

@section('title', 'Faculty of Medicine | Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/faculty.css') }}">
@endsection

@section('content')
    <div style="height: 80px;"></div>
    <section id="heroSection" style="max-width: 100dvw; width:100%;height:350px">
        <div class="hero-section w-100 h-100">
            <div class="img-control position-relative w-100 h-100">
                <div class="img-wrapper img-filter d-flex align-items-start overflow-hidden position-absolute w-100 z-n1" style="height: 100%;">
                    <div class="img-medicine w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">MEDICINE</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Bahcelor of medicine (S1)</div>
                    </div>
                    <div class="fs-caption text-secondary-light">- Garuda Muda University</div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5">
        <div class="card-wrap container d-flex gap-5 justify-content-center">
            <div class="w-100 dda card shadow-md border-0 border-primary bg-grey rounded-4" style="width: 18rem;">
                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                    <h5 class="card-title text-secondary">Duration</h5>
                    <p class="card-text">4 years</p>
                </div>
            </div>
            <div class="w-100 dda card shadow-md border-0 border-primary bg-grey rounded-4" style="width: 18rem;">
                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                    <h5 class="card-title text-secondary">Degree</h5>
                    <div class="d-flex flex-column align-items-center">
                        <p class="lh-1 card-text">Sarjana Kedokteran (S.Ked.),</p>
                        <p class="lh-1 card-text">Bachelor of Medicine (M.D.)</p>
                    </div>
                </div>
            </div>
            <div class="w-100 dda card shadow-md border-0 border-primary bg-grey rounded-4" style="width: 18rem;">
                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                    <h5 class="card-title text-secondary">Acreditation</h5>
                    <p class="card-text">Unggul</p>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
                <div class="grid-program mb-5 gap-3 overflow-hidden rounded-4">
                    <div class="left p-3 overflow-hidden">
                        <div class="d-flex align-items-center justify-content-start gap-3 mb-3">
                            <i class="fa-solid fa-rocket fs-3 text-secondary"></i>
                            <div class="fs-2 fw-semibold">Programs Overview</div>
                        </div>
                        <div>
                            <p class="text-justify h-100">At Garuda Muda University Faculty of Medicine, we are dedicated to nurturing future healthcare professionals who are not only skilled but also compassionate and committed to serving their communities. Our program offers a dynamic blend of rigorous academic coursework and immersive clinical experiences, ensuring that students acquire a deep understanding of medical science as well as the practical skills necessary for high-quality patient care. With state-of-the-art facilities and a supportive learning environment, we prepare our graduates to excel in a rapidly evolving healthcare landscape.
                            <br><br>
                            In addition to strong clinical training, the Faculty of Medicine at Garuda Muda University emphasizes research, innovation, and community engagement. Students are encouraged to participate in medical research projects, community health initiatives, and global health programs to broaden their perspectives and contribute to advancements in medical knowledge. Our mission is to produce competent, ethical, and visionary medical professionals who will become leaders in healthcare and make a positive impact both locally and globally.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-overview-medicine"></div>
                    </div>
                </div>
                <div class="grid-program mb-5 gap-3 overflow-hidden rounded-4">
                    <div class="left p-3">
                        <div class="d-flex align-items-center justify-content-start gap-3 mb-3">
                            <i class="fa-solid fa-rocket fs-3 text-secondary"></i>
                            <div class="fs-2 fw-semibold">Programs Studies</div>
                        </div>
                        <div>
                            <p class="text-justify">
                            <ul>
                                <li>Dentist</li>
                                <li>Medical Education</li>
                                <li>Pharmacy</li>
                                <li>Obstetrics</li>
                            </ul>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-ps-medicine"></div>
                    </div>
                </div>
                <div class="grid-program mb-5 gap-3 rounded-4 overflow-hidden">
                    <div class="left p-3">
                        <div class="d-flex align-items-center justify-content-start gap-3 mb-3">
                            <i class="fa-solid fa-rocket fs-3 text-secondary"></i>
                            <div class="fs-2 fw-semibold">Student Activities</div>
                        </div>
                        <div class="">
                            <ul class="program-list">
                                <li class="fs-5">Medical Research Club
                                    <p class="ps-4 fs-6 text-justify">A platform for students to develop research skills and participate in scientific projects focused on health and medicine.</p>
                                </li>
                                <li class="fs-5">Community Health Outreach Program
                                    <p class="ps-4 fs-6 text-justify">Activities that involve students in health education, free medical check-ups, and disease prevention campaigns in underserved communities.</p>
                                </li>
                                <li class="fs-5">Arts and Culture Society
                                    <p class="ps-4 fs-6 text-justify">A space for students interested in art, music, dance, and culture to express their creativity and develop their talents.</p>
                                </li>
                                <li class="fs-5">Entrepreneurship Group
                                    <p class="ps-4 fs-6 text-justify">Equipping students with knowledge and skills in entrepreneurship, especially in health-related innovations and business ventures.</p>
                                </li>
                                <li class="fs-5">Scientific Conferences and Competitions
                                    <p class="ps-4 fs-6 text-justify">Scientific Conferences and Competitions</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="right overflow-hidden d-flex">
                        <div class="img-act-medicine w-100 h-100"></div>
                    </div>
                </div>
            </div>
    </section>
        <section class="mb-5">
        <div class="container d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-3">
                <i class="lh-1 fa-solid fa-handshake fs-3 text-secondary"></i>
                <div class="lh-1 fs-2 fw-semibold">Faculty Partner</div>
            </div>
            <div id="carouselExampleDark" class="carousel slide carousel-dark h-100 container" data-bs-ride="carousel" style="max-height: 400px;">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="4" aria-label="Slide 5"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="5" aria-label="Slide 6"></button>
                </div>
                <div class="carousel-inner text-center w-100">
                    <div class="carousel-item active" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/bpjs-kesehatan.svg') }}" class="img-partner" alt="bpjs kesehatan">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/siloam.png') }}" class="img-partner" alt="siloam">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/kkri.png') }}" class="img-partner" alt="kkri">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/kimia farma.png') }}" class="img-partner" alt="kimia farma">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/indofarma.png') }}" class="img-partner" alt="indofarma">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/untitled-design-6-4590-340_thumb.png') }}" class="img-partner" alt="bio farma">
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <section class="lecturer mb-5">
            <div class="container d-flex flex-column gap-3">
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="mnft dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Quotes From Dean of Faculty of Medicine</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"As your Dean, I want to remind you that education is not merely a process of acquiring knowledge, but a journey that shapes your character and unlocks your potential to make a difference in the world. Every challenge you face is an opportunity to learn and grow stronger. I encourage you to embrace these opportunities with resilience, curiosity, and determination. Remember that success comes to those who persevere and believe in their dreams. Together, let us continue to build a future full of promise and purpose."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-dr. Muhammad Nadhif Fadhillah Toziri, M.Ked.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="fai dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Head of Study Program</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"Warm greetings to everyone, My name is Fahri Akbar Indratama, and I am delighted to introduce myself as the Head of the Medical Program at Garuda Muda University. It is a privilege for me to welcome you into the medical family. Along with our team of dedicated educators and staff, I am here to support you in every step of your academic journey, helping you to grow into doctors who are not only skilled but also empathetic and committed to making a difference in people’s lives. Let’s learn, grow, and thrive together as we shape the future of healthcare."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-dr. Fahri Akbar Indratama, M.Ked.</div>
                    </div>
                </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/faculty.js') }}"></script>
@endsection