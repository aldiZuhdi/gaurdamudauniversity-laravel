@extends('layout.library')

@section('title', 'Dashboard | Library Garuda Muda University')

@section('icon')
    <link rel="shortcut icon" href="{{ asset('assets/logo/logo-vector-transparent.png') }}" type="image/x-icon">
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/campus_library/style.css') }}">
@endsection

@section('content')
    <aside id="sidebar" class="h-100 bg-accent z-2">
        @include('components.campus_library.sidebar')
    </aside>
    <main class="w-100">
        <div class=" bg-success w-100 shadow-md">
            @include('components.campus_library.header')
        </div>
        <div class="container h-100 py-5">
            <div class="d-flex justify-content-center mb-3">
                <div class="fs-2 fw-semibold">History</div>
            </div>
            <div class="overflow-auto" style="max-height: 70dvh;">
                <table class="table-list w-100 rounded-4 overflow-hidden" cellpadding="10">
                    <thead class="w-100 h-auto position-sticky shadow-md top-0 z-1">
                        <tr>
                            <th>No.</th>
                            <th>Borrowing ID</th>
                            <th>Member ID</th>
                            <th>Book ID</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fines</th>
                        </tr>
                    </thead>
                    <tbody class="h-100">
                        @if (count($history) >=1)
                            @foreach ( $history as $peminjaman => $p )
                                <tr>
                                    <td class="fs-caption">{{ $peminjaman + 1 }}</td>
                                    <td class="fs-caption">{{ $p['id_peminjaman'] }}</td>
                                    <td class="fs-caption text-start">{{ $p['id_anggota'] }}</td>
                                    <td class="fs-caption text-start">{{ $p['id_buku'] }}</td>
                                    <td class="fs-caption text-start">{{ $p['judul_buku'] }}</td>
                                    <td class="fs-caption">{{ $p['tanggal_pinjam'] }}</td>
                                    <td class="fs-caption">{{ $p['tanggal_kembali'] }}</td>
                                    <td class="fs-caption text-start">{{ $p['status'] }}</td>
                                    <td class="fs-caption text-start">{{ $p['denda'] }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="fst-italic text-center text-secondary">No books borrowed</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script src="{{ asset('js/campus_library/script.js') }}"></script>
@endsection