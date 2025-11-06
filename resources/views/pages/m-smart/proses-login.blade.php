@php
    session_start();

    // Ganti dengan data user kamu
    $valid_user = 'admin';
    $valid_pass = '123456';

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_user && $password === $valid_pass) {
        $_SESSION['username'] = $username;
        header("{{ route('m-smart-dashboard') }}");
        exit();
    } else {
        header("Location: login.php?error=Username atau password salah");
        exit();
    }

@endphp