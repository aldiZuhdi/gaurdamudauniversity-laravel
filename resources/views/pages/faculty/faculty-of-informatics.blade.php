@extends('layout.app')

@section('title', 'Faculty of Informatics and Engineering | Garuda Muda University')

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
                    <div class="img-informatic w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">Informatics Egineering</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Bachelor of Computer Science (S1)</div>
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
                        <p class="lh-1 card-text">Sarjana Komputer (S.Kom.),</p>
                        <p class="lh-1 card-text">Bachelor of Computer Science(B.C.S.)</p>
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
                            <p class="text-justify h-100">At Garuda Muda University Faculty of Informatics, we are dedicated to nurturing future technology leaders who are not only technically skilled but also innovative, adaptive, and solution-oriented. Our curriculum is thoughtfully designed to integrate in-depth theoretical learning with practical applications in areas such as software development, data science, artificial intelligence, and cybersecurity. This combination equips students with a strong academic foundation and the ability to solve real-world problems using technology.
                            <br><br>
                            Beyond the classroom, students benefit from access to modern laboratories, collaborative project spaces, and various extracurricular activities that foster creativity and teamwork. Through a supportive academic environment and opportunities to engage in research, competitions, and community-based tech projects, we prepare our graduates to become professionals who are ready to lead and innovate in an ever-evolving digital landscape.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-overview-informatic"></div>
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
                                <li>Informatics Engineering</li>
                                <li>Information Systems</li>
                                <li>Information Technology</li>
                                <li>Software Engineering</li>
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
                                <li class="fs-5">Technology Workshops and Bootcamps
                                    <p class="ps-4 fs-6 text-justify">Intensive training sessions on topics like programming, UI/UX design, cybersecurity, data science, and emerging technologies such as blockchain or IoT, held regularly each semester.</p>
                                </li>
                                <li class="fs-5">Tech Talks & Guest Lectures
                                    <p class="ps-4 fs-6 text-justify">TSeminars featuring industry professionals, successful alumni, and IT experts to broaden students’ insights and expand their professional networks.</p>
                                </li>
                                <li class="fs-5">Hackathons & Coding Competitions
                                    <p class="ps-4 fs-6 text-justify">Competitive events where students challenge themselves to build innovative solutions under time pressure—often serving as a gateway to tech careers or startup ventures.</p>
                                </li>
                                <li class="fs-5">Research & Scientific Publications
                                    <p class="ps-4 fs-6 text-justify">Opportunities for students to conduct research independently or collaboratively with faculty and publish their findings in national or international journals and conferences.</p>
                                </li>
                                <li class="fs-5">Clubs & Tech Communities
                                    <p class="ps-4 fs-6 text-justify">Active student-run communities such as the Competitive Programming Club, Data Science Community, and Cybersecurity Team that support interest-based learning and peer collaboration.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="right overflow-hidden d-flex">
                        <div class="img-act-informatic w-100 h-100"></div>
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
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="6" aria-label="Slide 7"></button>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="7" aria-label="Slide 8"></button>
                </div>
                <div class="carousel-inner text-center w-100">
                    <div class="carousel-item active" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/telkom.svg') }}" class="img-partner" alt="telkom indonesia">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/indonet.png') }}" class="img-partner" alt="indonet">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/4202105_microsoft_logo_social_social media_icon.png') }}" class="img-partner" alt="microsoft">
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
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/pertamina.png') }}" class="img-partner" alt="pertamina">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/indofarma.png') }}" class="img-partner" alt="indofarma">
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
                        <div class="amz dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Quotes From Dean of Faculty of Informatics Engineering</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">“At Garuda Muda University Faculty of Informatics Engineering, we believe that technology is more than just tools and systems, it is a powerful catalyst for innovation and positive change. Our commitment is to nurture not only skilled and knowledgeable technologists but also ethical leaders who are curious, adaptable, and dedicated to solving real-world problems. Together, we create an environment where students are empowered to push boundaries, embrace challenges, and transform ideas into impactful digital solutions that will shape the future of society.”</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Ahmad Maulana Zuhdi, M.Kom.</div>
                    </div>
                </div>
                <div class="lecturer-bio gap-3 bg-grey rounded-4 overflow-hidden">
                    <div class="img-wrapper overflow-hidden">
                        <div class="ar dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Head of Study Program</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"At Garuda Muda University, we strive to create an academic environment that fosters innovation, critical thinking, and practical skills in the field of informatics. I am Muhammad Adita Ramadhani, the Head of the Informatics Study Program, and under my leadership, we focus on delivering a curriculum that balances strong theoretical knowledge with hands-on experience. By combining technical expertise with ethical values and creativity, we prepare our students to become influential leaders in the rapidly evolving digital landscape."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Muhammad Adita Ramadhani, M.Kom.</div>
                    </div>
                </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/faculty.js') }}"></script>
@endsection                                                                                                                     