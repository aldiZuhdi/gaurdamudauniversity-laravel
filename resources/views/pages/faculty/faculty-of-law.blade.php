@extends('layout.app')

@section('title', 'Faculty of Law | Garuda Muda University')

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
                    <div class="img-law w-100 h-100"></div>
                </div>
                <div class="overlay text-bg px-5 w-100 h-100 d-flex flex-column justify-content-evenly">
                    <div>
                        <div class="fs-1 text-primary fw-bold">LAW</div>
                        <div class="fs-6 fw-medium" style="letter-spacing: 2px;">Bahcelor of Laws (S1)</div>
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
                        <p class="lh-1 card-text">Sarjana Hukum (S.H.),</p>
                        <p class="lh-1 card-text">Bachelor of Laws (LL.B.)</p>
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
                            <p class="text-justify h-100">At Garuda Muda University Faculty of Law, we are committed to shaping future legal professionals who are not only knowledgeable but also ethical, analytical, and dedicated to upholding justice. Our program offers a dynamic combination of rigorous academic coursework and practical legal experiences, ensuring that students develop a deep understanding of legal principles alongside the skills necessary for effective legal practice. With modern facilities and a supportive learning environment, we prepare our graduates to excel in an ever-evolving legal landscape.
                            <br><br>
                            In addition to strong theoretical foundations, the Faculty of Law at Garuda Muda University emphasizes legal research, advocacy, and community engagement. Students are encouraged to participate in moot court competitions, legal aid clinics, and policy discussions to broaden their perspectives and contribute to advancements in legal knowledge.</p>
                        </div>
                    </div>
                    <div class="right w-100 h-100 bg-grey">
                        <div class="w-100 h-100 img-overview-law"></div>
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
                                <li>Criminal Law</li>
                                <li>Constitutional Law</li>
                                <li>International Law</li>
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
                                <li class="fs-5">Moot Court Competitions
                                    <p class="ps-4 fs-6 text-justify">A trial simulation where students play the role of lawyers and judges to resolve a hypothetical legal case.</p>
                                </li>
                                <li class="fs-5">Debating Societies
                                    <p class="ps-4 fs-6 text-justify">The debate club, which discusses legal and social issues, trains students to think critically, organize arguments, and defend their opinions with strong logic.</p>
                                </li>
                                <li class="fs-5">Model United Nation
                                    <p class="ps-4 fs-6 text-justify">A simulation of a UN session where students act as diplomats and discuss issues of international law. This enhances negotiation skills and understanding of global law.</p>
                                </li>
                                <li class="fs-5">Law Journal & Research Groups
                                    <p class="ps-4 fs-6 text-justify">Students can write and publish legal articles in academic journals or join legal research groups to explore current issues.</p>
                                </li>
                                <li class="fs-5">Court Visits & Internships
                                    <p class="ps-4 fs-6 text-justify">Visit a court to observe proceedings first-hand or intern at a law firm to gain practical experience in the legal world.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="right overflow-hidden d-flex">
                        <div class="img-act-law w-100 h-100"></div>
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
                </div>
                <div class="carousel-inner text-center w-100">
                    <div class="carousel-item active" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/hhp_logo.webp') }}" class="img-partner" alt="hhp">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center">
                            <img src="{{ asset('assets/logo/kkri.png') }}" class="img-partner" alt="kkri">
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="5000">
                        <div class="carousel-caption d-flex flex-column justify-content-center h-100 w-100">
                            <img src="{{ asset('assets/logo/bumn.png') }}" class="img-partner" alt="bumn">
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
                        <div class="rpr dfbg h-100 rounded-4"></div>
                    </div>
                    <div class="w-100 p-3">
                        <div class="d-flex align-items-center justify-content- gap-3 mb-2">
                            <i class="fa-solid fa-user-graduate fs-3 text-secondary"></i>
                            <div class="fs-3 fw-semibold">Quotes From Dean of Faculty of Law</div>
                        </div>
                        <div>
                            <p class="fw-regular text-justify">“As future leaders and defenders of justice, your academic journey is not just about understanding the law, but about building integrity, courage and sharp thinking. Every challenge is an opportunity to hone your principles and sharpen your sensitivity to justice. I encourage you to go through this process with an indomitable spirit, deep curiosity, and determination to bring positive change to society. Remember that laws are not just written rules, but the foundation for a just and dignified life. Together, let us create a future filled with wisdom, justice and responsibility.”</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Reihan Pasha Ramadhan, M.H.</div>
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
                            <p class="fw-regular text-justify">"My name is Adita Ramadhani, and I am honored to introduce myself as the Head of the Law Program at Garuda Muda University. It is a privilege to welcome you into our legal community, where we nurture future professionals who uphold justice, integrity, and the rule of law.
                            Together with our dedicated team of educators and staff, I am here to support you in every step of your academic journey, ensuring that you not only gain deep legal knowledge but also develop the critical thinking and ethical principles necessary to make a meaningful impact in society. <br> Let’s learn, grow, and thrive together as we shape the future of justice and legal excellence.</p>
                        </div>
                        <div class="fs-6 fw-medium text-primary">-Adita Ramadhani, M.H.</div>
                    </div>
                </div>
                </div>
            </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/faculty.js') }}"></script>
@endsection