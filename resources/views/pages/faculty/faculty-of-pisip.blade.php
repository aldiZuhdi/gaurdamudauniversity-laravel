@extends('layout.app')

@section('title', 'Faculty of Social and Political Science | Garuda Muda University')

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
                    <div class="img-fisip w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">Social Political Science</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Bachelor of Social Science (S1)</div>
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
                        <p class="lh-1 card-text">Sarjana Sosial (S.Sos.),</p>
                        <p class="lh-1 card-text">Bachelor of Social Science (B.S.S.)</p>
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
                            <p class="text-justify h-100">At Garuda Muda University Faculty of Social and Political Sciences, we are committed to shaping future leaders who are not only knowledgeable but also critical, innovative, and dedicated to addressing societal challenges. Our program offers a dynamic combination of rigorous academic coursework and practical experiences, ensuring that students develop a deep understanding of social structures, political systems, and governance while acquiring the skills necessary for impactful policymaking and community engagement. With modern facilities and a collaborative learning environment, we prepare our graduates to excel in an ever-evolving global landscape.
                            <br><br>
                            In addition to strong theoretical foundations, the Faculty of Social and Political Sciences at Garuda Muda University emphasizes research, diplomacy, and civic engagement. Students are encouraged to participate in policy debates, leadership forums, community development projects, and international relations programs to broaden their perspectives and contribute to advancements in social and political knowledge.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-overview-politic"></div>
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
                                <li>Political Science</li>
                                <li>Sociology</li>
                                <li>International Relation</li>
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
                                <li class="fs-5">Policy Debate & Public Speaking Club
                                    <p class="ps-4 fs-6 text-justify">Students can participate in public policy debates and practice public speaking to improve their argumentation skills and analysis of socio-political issues.</p>
                                </li>
                                <li class="fs-5">Model United Nations
                                    <p class="ps-4 fs-6 text-justify">Simulated UN sessions where students act as diplomats and discuss global issues, improving negotiation skills and understanding of international relations.</p>
                                </li>
                                <li class="fs-5">Social Research & Community Engagement
                                    <p class="ps-4 fs-6 text-justify">Students can conduct social research and engage in community service projects to understand social dynamics and provide policy-based solutions.</p>
                                </li>
                                <li class="fs-5">Political Simulations & Mock Elections
                                    <p class="ps-4 fs-6 text-justify">Election and government simulation where students can play the role of candidates, voters, or political analysts to understand the democratic system and campaign strategies.</p>
                                </li>
                                <li class="fs-5">Journalism & Media Club
                                    <p class="ps-4 fs-6 text-justify">Students can develop journalistic skills by writing articles, creating podcasts, or managing campus media that discusses social and political issues.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="right overflow-hidden d-flex">
                        <div class="img-act-fisip w-100 h-100"></div>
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
                            <img src="{{ asset('assets/logo/kkri.png') }}" class="img-partner" alt="kemenkes">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/bumn.png') }}" class="img-partner" alt="bumn">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/logo-trans7.png') }}" class="img-partner" alt="trans7">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/mnc-new-2015-tagline.png&zc=3&w=141&h=73') }}" class="img-partner" alt="mnc">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/hhp_logo.webp') }}" class="img-partner" alt="hhp">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/pertamina.png') }}" class="img-partner" alt="pertamina">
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
                        <div class="fai dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Quotes From Dean of Faculty of Social and Political Science</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">"As future leaders and changemakers in society, your academic journey is not just about studying social and political theories, but about cultivating integrity, vision, and critical thinking. Every challenge is an opportunity to strengthen your principles and deepen your understanding of governance, diplomacy, and public service. I encourage you to embrace this process with unwavering determination, intellectual curiosity, and a commitment to shaping a more just and equitable world. Remember that policies are not merely frameworks, but the foundation for a society built on dignity, inclusivity, and progress. Together, let us create a future where wisdom, leadership, and responsibility pave the way for meaningful change."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Fahri Akbar Indratama, M.Sos.</div>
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
                            <p class="fw-regular text-justify">"Here, we believe that shaping a better society starts with knowledge, critical thinking, and active engagement. Our faculty is a thriving hub for future leaders, policy analysts, diplomats, and changemakers who are eager to understand and navigate the complexities of social and political landscapes."</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Muhammad Nafhif Fadilah Toziri, M.Sos.</div>
                    </div>
                </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/faculty.js') }}"></script>
@endsection