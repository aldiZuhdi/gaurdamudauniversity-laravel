@extends('layout.error')

@section('title', 'Page Not Found | Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-full-transparent.png') }}" type="image/x-icon">
@endsection

@section('content')
    <div class="container-fluid d-flex justify-content-center align-items-center" style="height: 100vh; width:100dvw;overflow:hidden">
        <div class="d-flex justify-content-center flex-column" height="100%">
            <div class="w-100 d-flex justify-content-center">
                <img class="img-head" src="{{ asset('assets/images/404-img.png') }}" alt="404" >
            </div>
            <div class="w-100 d-flex flex-column align-items-center">
                <div class="fs-2 fw-semibold text-accent">Page Not Found</div>
                <div class="fs-6 text-accent fw-light text-center">Sorry guys, but the page you're looking for doesn't exist.</div>
            </div>
            <div class="w-100 d-flex justify-content-center mt-5">
                <a href="javascript:history.back()" class="btn btn-primary rounded-2 px-5 py-2">Back</a>
            </div>
        </div>
    </div>
@endsection