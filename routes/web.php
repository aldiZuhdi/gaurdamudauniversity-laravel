<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Controller::class, 'index'])->name('index');

Route::get('/faculty-of-law', function() {
    return view('pages.faculty.faculty-of-law');
})->name('faculty-of-law');
Route::get('/faculty-of-medicine', function() {
    return view('pages.faculty.faculty-of-medicine');
})->name('faculty-of-medicine');
Route::get('/faculty-of-social-and-political-science', function() {
    return view('pages.faculty.faculty-of-pisip');
})->name('faculty-of-fisip');
Route::get('/faculty-of-informatic-and-engineering', function() {
    return view('pages.faculty.faculty-of-informatics');
})->name('faculty-of-informatic');
Route::get('/faculty-of-communication-science', function() {
    return view('pages.faculty.faculty-of-communications');
})->name('faculty-of-communication');


Route::get('/campus-facility', function() {
    return view('pages.campus-facility');
})->name('campus-facility');
Route::get('/dormitory', function() {
    return view('errors.404');
})->name('dormitory');

Route::get('/library', function() {
    return view('pages.campus_library.login');
})->name('login-lib');
Route::post('/library/dashboard', function () {
    return redirect()->route('library-dashboard');
});
Route::get('/library/dashboard', [BookController::class, 'borrowBook'])->name('library-dashboard');
Route::get('/library/history', [BookController::class, 'historyBook'])->name('library-history');
Route::get('/library/profile', function() {
    return view('pages.campus_library.profile');
})->name('library-profile');
Route::get('/library/book', [BookController::class, 'books'])->name('library-book');

Route::get('/m-smart', function() {
    return view('pages.m-smart.login');
})->name('m-smart-index');
Route::get('/login', function() {
    return view('pages.m-smart.login');
})->name('m-smart-login');
Route::post('/login', [Controller::class, 'processLogin']);
Route::get('/m-smart/dashboard', [Controller::class, 'dashboardMSmart'])->name('m-smart-dashboard');;
Route::get('/m-smart/jadwal', [Controller::class, 'jadwal'])->name('m-smart-jadwal');
Route::get('/m-smart/proses', [Controller::class, 'prosesAbsen'])->name('m-smart-proses.absen');
Route::post('/m-smart/jadwal', [Controller::class, 'resetAbsen'])->name('m-smart-reset.absen');
Route::get('/m-smart/riwayat-absen', [Controller::class, 'riwayat'])->name('m-smart-riwayat.absen');
Route::get('/m-smart/kuliah-pengganti', [Controller::class, 'kuliahPengganti'])->name('m-smart-kuliah-pengganti');
Route::get('/m-smart/kuliah-pengganti/absen', [Controller::class, 'prosesAbsenPengganti'])->name('m-smart-kuliah-pengganti.absen');
Route::post('/m-smart/kuliah-pengganti/reset', [Controller::class, 'resetAbsenPengganti'])->name('m-smart-kuliah-pengganti.reset');
Route::get('/m-smart/kuis', [Controller::class, 'kuis'])->name('m-smart-kuis');
Route::get('/m-smart/tugas', [Controller::class, 'tugas'])->name('m-smart-tugas');
Route::get('/m-smart/tugas/reset', [Controller::class, 'resetTugas'])->name('m-smart-reset.tugas');
Route::get('/m-smart/tugas/kumpulkan/{id}', [Controller::class, 'formKumpulTugas'])->name('m-smart-kumpul.form');
Route::post('/m-smart/tugas/kumpulkan/{id}', [Controller::class, 'submitKumpulTugas'])->name('m-smart-kumpul.submit');
Route::get('/m-smart/materi', [Controller::class, 'materi'])->name('m-smart-materi');
Route::get('/m-smart/profil', [Controller::class, 'profil'])->name('m-smart-profil');
Route::post('/m-smart/profil', [Controller::class, 'updateProfil'])->name('m-smart-profil.update');
Route::post('/logout', [Controller::class, 'logout'])->name('m-smart-logout');


Route::get('/about-university', function() {
    return view('pages.about.university');
})->name('about_university');
Route::get('/about-rector', function() {
    return view('pages.about.rektor');
})->name('about_rector');
Route::get('/about-lecturer', function() {
    return view('pages.about.lecturer');
})->name('about_lecturer');