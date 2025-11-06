@extends('layout.m-smart')

@section('title', 'Kuis | M-Smart')

@section('content')
<main class="content">
  <div class="mb-4">
    <h2>Quiz List</h2>
    <p>View the list of available quizzes, take the quiz online and track the results here!</p>
  </div>

  <div class="row">
    @foreach($kuis as $item)
      @php
        $statusBadge = $item['status'] === 'Sedang Berlangsung' ? 'bg-success' : 'bg-secondary';
      @endphp
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">
              <i class="fas fa-clipboard-question me-2"></i>{{ $item['judul'] }}
            </h5>
            <p class="mb-1"><i class="fas fa-book-open me-2"></i>{{ $item['mata_kuliah'] }}</p>
            <p class="mb-1"><i class="fas fa-user me-2"></i>{{ $item['dosen'] }}</p>
            <p class="mb-1"><i class="fas fa-calendar-day me-2"></i>{{ $item['tanggal'] }}</p>
            <span class="badge {{ $statusBadge }}">{{ $item['status'] }}</span><br>
            @if($item['status'] === 'Ongoing')
              <button 
                class="btn btn-success btn-sm mt-2 kerjakan-kuis-btn"
                data-judul="{{ $item['judul'] }}"
                data-link="{{ $item['link'] }}">
                <i class="fas fa-play me-2"></i>Work now!
              </button>
            @else
              <button class="btn btn-secondary btn-sm mt-2" disabled>
                <i class="fas fa-check-circle me-2"></i>Completed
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
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.kerjakan-kuis-btn').forEach(button => {
      button.addEventListener('click', function () {
        const judul = this.dataset.judul;
        const link = this.dataset.link;

        Swal.fire({
          title: `Mulai Kuis`,
          text: `Anda akan diarahkan untuk mengerjakan kuis: ${judul}`,
          icon: 'info',
          showCancelButton: true,
          confirmButtonText: 'Mulai Sekarang',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            window.open(link, '_blank');
          }
        });
      });
    });

    // Toggle submenu (optional, jika belum ada di layout)
    document.querySelector('.toggle-submenu')?.addEventListener('click', function(e) {
      e.preventDefault();
      document.querySelector('.submenu')?.classList.toggle('show');
    });
  });
</script>
@endsection
