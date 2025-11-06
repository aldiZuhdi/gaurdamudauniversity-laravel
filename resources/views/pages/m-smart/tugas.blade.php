@extends('layout.m-smart')

@section('title', 'Tugas | M-Smart')

@section('content')
<main class="content">
  <div class="container">
    <h2 class="mt-4 mb-3">📚 Exam List</h2>

    <a href="{{ route('m-smart-reset.tugas') }}" class="btn btn-danger btn-sm mb-3">
      <i class="fas fa-rotate-left me-1"></i> Reset Task
    </a>

    <div class="row g-4">
      @foreach($tugas as $index => $item)
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-2">{{ $item['judul'] }}</h5>
              <p class="text-muted mb-1"><i class="fas fa-book"></i> {{ $item['mata_kuliah'] }}</p>
              <p class="mb-2">{{ $item['deskripsi'] }}</p>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Deadline: {{ $item['deadline'] }}</span>
                <span class="badge {{ $item['status'] === 'Sudah dikumpulkan' ? 'bg-success' : 'bg-secondary' }}">{{ $item['status'] }}</span>
              </div>
              @if (!empty($item['link']))
                <p><i class="fas fa-link me-1"></i><a href="{{ $item['link'] }}" target="_blank">Lihat Tautan Tugas</a></p>
              @endif
            </div>
            <div class="card-footer bg-transparent border-0 text-end">
              @if($item['status'] === 'Belum dikumpulkan')
                <a href="{{ route('m-smart-kumpul.form', $index) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-upload me-1"></i> Collect
                </a>
              @else
                <button class="btn btn-sm btn-success" disabled>
                  <i class="fas fa-check-circle me-1"></i> Collected
                </button>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</main>
@endsection

@section('js')
  @if(session('notif_kumpul'))
    <script>
      const toggleSubmenus = document.querySelectorAll('.toggle-submenu');
      toggleSubmenus.forEach(item => {
        item.addEventListener('click', function () {
          this.classList.toggle('collapsed');
          const submenu = this.nextElementSibling;
          submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        });
      });
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Tugas berhasil dikumpulkan!',
        timer: 2000,
        showConfirmButton: false
      });
    </script>
  @endif
@endsection
