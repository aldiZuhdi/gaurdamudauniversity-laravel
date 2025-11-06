@extends('layout.app')

@section('title', 'Campus Facilites | Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/faciltiy.css') }}">

@section('content')
    <div style="height: 80px;"></div>
    <section class="w-100 overflow-hidden" style="padding-bottom: 200px;">
        <div class="container my-5 w-100">
            <div class="w-100 mb-5 d-flex flex-column align-items-center">
                <!-- <div class="fs-1 text-secondary fw-bold w-auto text-decoration-underline">CAMPUS FACILITIES</div> -->
            </div>
            <div class="fac-wrap gap-2" style="max-width: 100dvw;">
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/class.jpg') }}" class="card-img-top" alt="classroom">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Smart Classroom</div>
                        <div class="fw-regular fs-caption">Smart Classrooms are modern classrooms equipped with advanced technology to enhance the learning experience. Some of the key features of a Smart Classroom include:
                            <li>Interactive whiteboards that allow lecturers and students to collaborate digitally.</li>
                            <li>High-quality audio-visual systems for more effective presentations and discussions.</li>
                            <li>Access to digital learning platforms that allow students to access course materials at any time.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Smart Classroom</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 2fr;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/laboratory.jpg') }}" class="card-img-top" alt="laboratory">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Laboratory</div>
                        <div class="fw-regular fs-caption">Laboratories at Garuda Muda University are usually designed to support research and practical learning. Some common types of laboratories include:
                            <li>Computer Laboratories - Have the latest hardware and software for programming, data analysis, and artificial intelligence.</li>
                            <li>Medical Laboratory - Used for pharmaceutical research, biotechnology, and medical simulation.</li>
                            <li>Creative Laboratory - Supports graphic design, animation, and multimedia production.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Laboratory</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/lib.jpg') }}" class="card-img-top" alt="campus library">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Library</div>
                        <div class="fw-regular fs-caption">Libraries at Garuda Muda University are usually designed to support learning and research with well-equipped facilities. Some of the key features that are usually available include:
                            <li>Book and journal collections - Provides access to thousands of books, scholarly journals, and academic publications.</li>
                            <li>Digital databases - Allows students to access e-books, international journals, and the latest research online.</li>
                            <li>Comfortable reading rooms - Equipped with discussion areas, individual study rooms, and quiet zones for maximum focus.</li>
                            <li>Lending and reference services - Students can borrow books or get help in finding resources.</li>
                            <li>Information literacy program - Workshops and training to assist students in academic research and writing.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Campus Library</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/research-center.jpg') }}" class="card-img-top" alt="research center">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Research Center</div>
                        <div class="fw-regular fs-caption">Research centers at Garuda Muda University serve as centers of innovation and scientific development. Some of the key aspects that are usually present in a research center include:
                            <li>State-of-the-art laboratory facilities for experiments and multidisciplinary research.</li>
                            <li>Collaboration with industry to develop technology-based solutions.</li>
                            <li>Student research programs that allow students to participate in research projects.</li>
                            <li>Artificial intelligence and data science technologies for analysis and innovation.</li>
                            <li>Scientific publications that support academic contributions at a global level.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Research Center</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 ovreflow-hidden">
                        <img src="{{ asset('assets/images/health-center.jpg') }}" class="card-img-top" alt="health center">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Health Center</div>
                        <div class="fw-regular fs-caption">Health Centers at Garuda Muda University serve as a hub for health services for students, faculty, and staff. Some of the main facilities that are usually available include:
                            <li>General clinic - Provides health check-ups, medical consultations, and basic medication services.</li>
                            <li>Mental health services - Psychological counseling and support for students experiencing stress or emotional problems.</li>
                            <li>Emergency medical facilities - First treatment for minor injuries or urgent medical conditions.</li>
                            <li>Campus pharmacy - Provides basic medicines and health supplements.</li>
                            <li>Fitness and rehabilitation center - Sports facilities and physical therapy for injury recovery.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Health Center</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/dorm.jpg') }}" class="card-img-top" alt="dormitory">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Dormitory</div>
                        <div class="fw-regular fs-caption">Student dormitories at Garuda Muda University are designed to provide a comfortable and supportive environment for academic life. Some of the main facilities that are usually available include:
                            <li>Comfortable bedrooms - Equipped with beds, study desks, wardrobes, and internet access.</li>
                            <li>Shared study rooms - Dedicated areas for group discussions and self-study.</li>
                            <li>Laundry and cleaning - Regular laundry and room cleaning services.</li>
                            <li>Community programs - Social and academic activities to build relationships between students.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Dormitory</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/canteen.jpg') }}" class="card-img-top" alt="canteen">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Canteen</div>
                        <div class="fw-regular fs-caption">The canteen at Garuda Muda University is designed to provide students, faculty, and staff with a comfortable and convenient dining experience. It offers a variety of food options, ensuring that everyone can find meals that suit their dietary preferences and nutritional needs.
                            <li>Diverse Menu – A selection of local and international cuisine, including vegetarian and halal options.</li>
                            <li>Healthy Choices – Fresh ingredients and balanced meals to support student well-being.</li>
                            <li>Affordable Prices – Budget-friendly meals for students.</li>
                            <li>Spacious Dining Area – Comfortable seating with a modern and clean environment.</li>
                            <li>Cashless Payment – Digital payment options for convenience.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Canteen</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/fast-internet.jpg') }}" class="card-img-top" alt="5g">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">5G Internet</div>
                        <div class="fw-regular fs-caption">Garuda Muda University is committed to providing high-speed internet access through 5G technology, ensuring seamless connectivity for students, faculty, and researchers. With ultra-fast speeds and low latency, 5G enhances digital learning, research collaboration, and campus-wide communication.
                            <li>High-Speed Connectivity – Download speeds reaching up to 10-20 Gbps, enabling fast access to online resources.</li>
                            <li>Low Latency – Near-instant response times, improving real-time interactions in virtual classrooms and research simulations.</li>
                            <li>Smart Campus Integration – Supports IoT devices, smart security systems, and automated campus services.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Fast Internet</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/security.jpg') }}" class="card-img-top" alt="security">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Security 24/7</div>
                        <div class="fw-regular fs-caption">Garuda Muda University is committed to providing a safe and secure environment for students, faculty, and staff. With round-the-clock security, the university ensures that everyone on campus feels protected at all times.
                            <li>24/7 Surveillance – CCTV cameras strategically placed across campus for continuous monitoring.</li>
                            <li>Access Control Systems – Secure entry points with ID verification for students and staff.</li>
                            <li>Emergency Response Team – Quick assistance for medical emergencies or security incidents.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Security</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/sport-center.jpg') }}" class="card-img-top" alt="sport-center">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Sport Center</div>
                        <div class="fw-regular fs-caption">The Sport Center at Garuda Muda University is designed to promote a healthy and active lifestyle among students, faculty, and staff. Equipped with state-of-the-art facilities, it serves as a hub for recreational activities, professional training, and competitive sports.
                            <li>Multi-Sport Courts – Basketball, volleyball, badminton, and futsal courts for both casual and competitive play.</li>
                            <li>Fitness Center – A fully equipped gym with modern exercise machines and personal training services.</li>
                            <li>Swimming Pool – Olympic-sized pool for training, competitions, and leisure swimming.</li>
                            <li>Outdoor Running Track – A dedicated space for jogging and sprint training.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Sport Center</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/transportation.jpg') }}" class="card-img-top" alt="transportation">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Shuttle</div>
                        <div class="fw-regular fs-caption">Garuda Muda University is committed to providing efficient and sustainable transportation options to ensure smooth mobility across campus. The university offers various modes of transportation to accommodate students, faculty, and staff.
                            <li>Shuttle Bus Service – Regularly scheduled buses connecting key campus locations for easy access.</li>
                            <li>Parking Facilities – Secure parking areas for students and faculty with designated zones for cars and motorcycles.</li>
                            <li>Public Transport Integration – Easy access to nearby bus and train stations for off-campus travel.</li>
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Transportation</p>
                    </div>
                </div>
                <div class="card cf position-relative" style="width: 100%;">
                    <div class="card-img-facility bg-primary rounded-4 overflow-hidden">
                        <img src="{{ asset('assets/images/auditorium.jpg') }}" class="card-img-top" alt="auditorium">
                    </div>
                    <div class="popup bg-grey text-justify p-4 rounded-4 shadow-md">
                        <div class="fw-semibold fs-5 text-secondary">Auditorium</div>
                        <div class="fw-regular fs-caption">The auditorium at Garuda Muda University serves as a multifunctional space designed to accommodate academic, cultural, and professional events. Equipped with state-of-the-art technology, it provides an immersive experience for audiences attending lectures, seminars, and performances.
                        </div>
                    </div>
                    <div class="card-body position-absolute w-100 bottom-0">
                        <p class="card-text text-center fs-6 fw-bold text-primary">Auditorium</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('js/facility.js') }}"></script>
@endsection