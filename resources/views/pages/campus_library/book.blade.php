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
            <div class="d-flex justify-content-center mb-3 flex-column">
                <div class="fs-2 fw-semibold text-center">Search Book</div>
                <div class="">
                    <form action="{{ route('library-book') }}" method="get">
                        <div class="form-group">
                            <input type="search" name="search" class="form-control" id="inputSearch" autocomplete="
                            off" value="{{ request('search') }}" placeholder="Enter book title">
                        </div>
                    </form>
                </div>
            </div>
            <div class="overflow-auto" style="max-height: 70dvh;">
                <table class="table-list w-100 rounded-4 overflow-hidden" id="bookTable" cellpadding='10'>
                    <thead class="w-100 h-auto position-sticky shadow-md top-0 z-1">
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Halaman</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody class="h-100">
                        @forelse($buku as $item)
                            <tr>
                                <td >{{ $item['kode'] }}</td>
                                <td class="book-title">{{ $item['judul'] }}</td>
                                <td>{{ $item['pengarang'] }}</td>
                                <td>{{ $item['penerbit'] }}</td>
                                <td>{{ $item['tahun terbit'] }}</td>
                                <td>{{ $item['jumlah halaman'] }}</td>
                                <td>{{ $item['kategori'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada buku ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script src="{{ asset('js/campus_library/script.js') }}"></script>
@endsection