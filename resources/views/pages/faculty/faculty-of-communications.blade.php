@extends('layout.app')

@section('title', 'Faculty of Communication Science | Garuda Muda University')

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
                    <div class="img-communications w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">Communication Science</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Bachelor of Journalism (S1)</div>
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
                        <p class="lh-1 card-text">Sarjana Ilmu Komunikasi (S.I.Kom.),</p>
                        <p class="lh-1 card-text">Bachelor of Journalism (B.J.)</p>
                    </div>
                </div>
            </div>
            <div class="w-100 dda card shadow-md border-0 border-primary bg-grey rounded-4" style="width: 18rem;">
                <div class="card-body d-flex justify-content-center align-items-center flex-column">
                    <h5 class="card-title text-secondary">Acreditation</h5>
                    <p class="card-text">Baik</p>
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
                            <p class="text-justify h-100">At Garuda Muda University Faculty of Communication Science, we are committed to shaping future communication professionals who are not only knowledgeable but also creative, analytical, and adaptable in an ever-changing media landscape. Our program offers a dynamic combination of rigorous academic coursework and hands-on practical experiences, ensuring that students develop a deep understanding of communication theories while acquiring the skills necessary for effective media strategy, public relations, and digital content creation. With modern facilities and a collaborative learning environment, we prepare our graduates to excel in the evolving world of communication.
                            <br><br>
                            In addition to strong theoretical foundations, the Faculty of Communication Science at Garuda Muda University emphasizes media research, strategic communication, and digital innovation. Students are encouraged to participate in journalism projects, public relations campaigns, media production workshops, and digital marketing initiatives to broaden their perspectives and contribute to advancements in communication knowledge.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-overview-communications"></div>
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
                                <li>Communication Science</li>
                                <li>Broadcasting</li>
                                <li>Digital Media and Visual Communication</li>
                                <li>Business Communication</li>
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
                                <li class="fs-5">Journalism and Media Production Club
                                    <p class="ps-4 fs-6 text-justify">Students can participate in the production of news, podcasts, and documentary videos to practice journalistic skills and information delivery.</p>
                                </li>
                                <li class="fs-5">Broadcasting and Content Creator Club
                                    <p class="ps-4 fs-6 text-justify">Students can learn radio, television, and digital content production such as vlogs and podcasts to hone their broadcasting skills.</p>
                                </li>
                                <li class="fs-5">Digital Marketing and Branding Workshop
                                    <p class="ps-4 fs-6 text-justify">Training on digital marketing strategies, social media management, and branding to understand business communication trends.</p>
                                </li>
                                <li class="fs-5">Social Media and Influencer Strategy Lab
                                    <p class="ps-4 fs-6 text-justify">Students can explore digital communication strategies, social media trend analysis, and audience building techniques.</p>
                                </li>
                                <li class="fs-5">Documentary and Storytelling Project
                                    <p class="ps-4 fs-6 text-justify">Students can create a documentary film or storytelling project to convey social issues with a creative approach.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="right overflow-hidden d-flex">
                        <div class="img-act-communications w-100 h-100"></div>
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
                            <img src="{{ asset('assets/logo/logo-trans7.png') }}" class="img-partner" alt="trans7">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/mnc-new-2015-tagline.png&zc=3&w=141&h=73') }}" class="img-partner" alt="mnc">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/transtv-white.png') }}" class="img-partner bg-accent p-2 rounded-1" alt="trans7" style="height: 45px;">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/7123025_logo_google_g_icon.png') }}" class="img-partner" alt="google">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/gojek.png') }}" class="img-partner bg-accent p-2 rounded-1" alt="gojek">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/bumn.png') }}" class="img-partner" alt="bumn">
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
                    <div class="img-wrapper overflow-hidden rounded-4">
                        <div class="ar dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Quotes From Dean of Faculty of Communication Science</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"As future communicators and storytellers, your academic journey is more than just mastering media theories—it is about fostering creativity, integrity, and the power of meaningful dialogue. Every challenge presents an opportunity to refine your ability to connect, influence, and inspire change. I encourage you to approach this journey with curiosity, adaptability, and a commitment to ethical communication that bridges divides and builds understanding. Remember, communication is not just about delivering messages—it is the foundation of relationships, movements, and transformation. Together, let us shape a future where truth, innovation, and responsibility drive the conversations that matter most."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Muhammad Adita Ramadhani, M.I.Kom.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="mnft dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Head of Study Program</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"At Garuda Muda University Faculty of Communication Science, we believe that shaping a better society starts with effective communication, creativity, and meaningful engagement. Our faculty serves as a dynamic platform for future media professionals, public relations experts, digital strategists, and storytellers who are eager to connect, inform, and inspire. We foster an environment where students develop the skills to navigate the complexities of media landscapes, shape narratives that drive change, and bridge gaps through strategic communication.</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Muhammad Nafhif Fadilah Toziri, M.I.Kom.</div>
                    </div>
                </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/faculty.js') }}"></script>
@endsection