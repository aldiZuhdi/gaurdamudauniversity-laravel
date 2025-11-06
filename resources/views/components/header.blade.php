<header class="navbar navbar-expand-lg bg-accent position-fixed py-0 w-100 top-0 z-3" style="min-height: 70px;">
    <div class="container-fluid gap-2">
        <a class="navbar-brand" href="{{ route('index') }}">
            <img src="{{ asset('assets/logo/logo-vector-transparent.png') }}" alt="Garuda Muda University" width="70">
            <img src="{{ asset('assets/logo/logo-text-transparent.png') }}" alt="Garuda Muda University" width="120">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav class="collapse navbar-collapse gap-5" id="navbarNav">
            <ul class="navbar-nav mx-auto w-100 justify-content-end">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Faculty
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="programsDropdown">
                        <li><a class="dropdown-item" href="{{ route('faculty-of-law') }}">Faculty of Law</a></li>
                        <li><a class="dropdown-item" href="{{ route('faculty-of-medicine') }}">Faculty of Medicine</a></li>
                        <li><a class="dropdown-item" href="{{ route('faculty-of-fisip') }}">Faculty of Social and Political Science </a></li>
                        <li><a class="dropdown-item" href="{{ route('faculty-of-informatic') }}">Faculty of Informatics and Engineering</a></li>
                        <li><a class="dropdown-item" href="{{ route('faculty-of-communication') }}">Faculty of Communication Sciences</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        For Student
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="programsDropdown">
                        <li><a class="dropdown-item" href="{{ route('campus-facility') }}">Facilites</a></li>
                        <li><a class="dropdown-item d-none disabled text-secondary-emphasis" href="{{ route('dormitory') }}">Dormitory</a></li>
                        <li><a class="dropdown-item" href="{{ route('login-lib') }}">Library</a></li>
                        <li><a class="dropdown-item" href="{{ route('m-smart-index') }}">M-Smart</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        About
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="programsDropdown">
                        <li><a class="dropdown-item" href="{{ route('about_university') }}">University</a></li>
                        <li><a class="dropdown-item" href="{{ route('about_rector') }}">Rector</a></li>
                        <li><a class="dropdown-item" href="{{ route('about_lecturer') }}">Lecturer</a></li>
                    </ul>
                </li>
            </ul>
            <div class="py-2"><a href="#" class="btn btn-lg rounded-pill ps-4 pe-4 d-none btn-primary">Apply Now</a></div>
        </nav>
    </div>
</header>