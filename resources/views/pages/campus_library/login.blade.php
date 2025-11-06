<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Library Garuda Muda University</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/campus_library/login.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body height="100vh" class="text-accent">
    <div class="container-fluid d-flex justify-content-center align-items-center">
        <div class="content-control rounded-5 shadow-md w-100 h-auto p-3">
            <div class="d-flex flex-column align-items-center mb-3">
                <img src="{{ asset('assets/logo/logo-vector-transparent.png') }}" alt="logo ugm" width="100px">
                <div class="fs-3 fw-bold">LOGIN UGM LIBRARY</div>
            </div>
            <form action="{{ route('library-dashboard') }}" method="post" class="d-flex flex-column gap-2">
                @csrf
                <div class="form-group">
                    <label for="sin">Enter SIN Number</label>
                    <div class="d-flex gap-2 align-items-center">
                        <i class="fa-solid fa-user fs-5 text-secondary"></i>
                        <input type="number" name="sin" id="sinInput" class="form-control" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Enter Password</label>
                    <div class="d-flex gap-2 align-items-center">
                        <i class="fa-solid fa-key fs-5 text-secondary"></i>
                        <input type="password" name="password" id="passwordInput" class="form-control" required autocomplete="off">
                        <div class="d-flex align-items-center justify-content-center position-relative" id="togglePassword" width="24px" height="24px">
                            <i class="fa-solid fa-eye fs-5 text-secondary" id="toggleEye"></i>
                            <i class="fa-solid fa-eye-slash fs-5 text-secondary position-absolute" id="toggleEyeSlash"></i>
                        </div>
                    </div>
                </div>
                <div class="form-group mt-2 mb-5 d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary px-4 rounded-pill" id="submitButton">Login</button>
                </div>
                <div class="form-group mt-5 pt-5 d-flex justify-content-center">
                    <div class="fs-caption">Forgot password? <a href="call.html" class="text-decoration-none text-secondary">Call UGM service</a></div>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/campus_library/login.js') }}"></script>
    <script src="https://kit.fontawesome.com/51db0def59.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>