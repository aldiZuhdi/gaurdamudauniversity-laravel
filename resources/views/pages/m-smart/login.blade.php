<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - M-Smart</title>
  <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/m-smart/style.css')   }}">
</head>
<body class="login-page">

  <div class="login-card">
    <div class="brand d-flex flex-column align-items-center mb-4">
      <i class="fas fa-graduation-cap fa-2x mb-2 logo-icon"></i>
      <span class="brand-text">M-Smart</span>
    </div>

    <?php if (isset($_GET['error'])): ?>
      <div class="error-msg">Username atau password salah!</div>
    <?php endif; ?>

    <form action="{{ route('m-smart-login') }}" method="POST">
      @csrf

      @if ($errors->has('login'))
        <div class="alert alert-danger">{{ $errors->first('login') }}</div>
      @endif
      
      <div class="mb-3 text-start">
        <label for="username" class="form-label">👤 Username</label>
        <input type="text" class="form-control" id="username" name="username" required autofocus>
      </div>
      <div class="mb-3 text-start">
        <label for="password" class="form-label">🔒 Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-login w-100">Sign In</button>
    </form>

    <div class="footer-text mt-4">© 2025 M-Smart. Semua Hak Dilindungi.</div>
  </div>

</body>
</html>
