@extends('layout.m-smart')

@section('title', 'Materi')

@section('content')
<main class="content">
  <div class="mb-4">
    <h2><i class="fas fa-folder-open me-2"></i>Material List</h2>
    <p class="text-muted">View and download the latest course materials here!</p>
  </div>

  <div class="row">
    @foreach ($materi as $item)
      <div class="col-md-4 mb-4">
        <div class="card card-materi h-100">
          <div class="card-body">
            <h5 class="card-title mb-2"><i class="fas fa-file-alt me-2"></i>{{ $item['judul'] }}</h5>
            <p class="mb-1"><i class="fas fa-book-open me-2"></i><strong>{{ $item['mata_kuliah'] }}</strong></p>
            <p class="mb-1"><i class="fas fa-user me-2"></i>{{ $item['dosen'] }}</p>
            <span class="badge bg-secondary">{{ $item['status'] }}</span><br>

            @if($item['status'] === 'Available')
              <a href="{{ asset('materi/' . $item['link']) }}" download="{{ $item['mata_kuliah'] }}.pdf" class="btn btn-sm btn-success mt-2">
                <i class="fa-solid fa-download pe-2"></i>Download File
              </a>
            @else
              <button class="btn btn-sm btn-secondary mt-2" disabled>
                <i class="fas fa-ban me-2"></i>Not available
              </button>
            @endif

          </div>
        </div>
      </div>
    @endforeach
  </div>
</main>
@endsection

@section('js')
  <script>
    const toggleSubmenus = document.querySelectorAll('.toggle-submenu');
    toggleSubmenus.forEach(item => {
      item.addEventListener('click', function () {
        this.classList.toggle('collapsed');
        const submenu = this.nextElementSibling;
        submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
      });
    });
  </script>
@endsection