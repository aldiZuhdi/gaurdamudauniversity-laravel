@extends('layout.m-smart')

@section('title', 'Lecture Schedule | M-Smart Garuda Muda University')

@section('content')
  <main class="content">
    <div class="mb-4">
      <h2>Lecture Schedule</h2>
      <p>View your course schedule</p>
      <div class="mb-3">
        <input type="text" id="search" class="form-control" placeholder="🔍 Search for courses or lecturers...">
      </div>
    </div>
    @if(session('status') === 'reset')
      <script>
        Swal.fire({
          title: 'Berhasil', text: 'All data has been reset', icon:'success', confirmButtonText: 'OKAY',
        })
      </script>  
    @endif
    <form action="{{ route('m-smart-reset.absen') }}" method="post" class="d-flex flex-wrap align-items-center gap-2 mb-3">
      @csrf
      <button type="submit" name="reset_absen" class="btn d-none btn-primary">
        <i class="fas fa-rotate-left me-2"></i>Absence reset
      </button>
      <a href="{{ route('m-smart-riwayat.absen') }}" class="btn btn-outline-secondary">
        <i class="fas fa-history me-2"></i>Show absence history
      </a>
    </form>

    @php
      $grouped = collect($jadwal)->groupBy('hari');
    @endphp

    @foreach($grouped as $hari => $listMatkul)
        <div class="day-card {{ $hari === $hariIni ? 'today' : '' }}">
            <h5><i class="fas fa-calendar-day me-2"></i> {{ $hari }}</h5>
            <div class="d-flex flex-wrap">
                @foreach($listMatkul as $item)
                    @php
                        $status = $absen_status[$hari][$item['mata_kuliah']] ?? 'belum';
                        $btnClass = $status === 'selesai' ? 'btn-secondary' : 'btn-success';
                        $label = $status === 'selesai' ? 'Has been absence' : 'Absence here';
                        $disabled = $status === 'selesai' ? 'disabled' : '';
                        $url = route('m-smart-proses.absen', ['hari' => $hari, 'matkul' => $item['mata_kuliah']]);
                    @endphp
                    <div class="card m-2 p-2 w-100" style="min-width: 220px;">
                        <h6>{{ $item['mata_kuliah'] }}</h6>
                        <p><i class="fas fa-clock me-2"></i> {{ $item['jam'] }}</p>
                        <p><i class="fas fa-door-open me-2"></i> {{ $item['ruang'] }}</p>
                        <p><i class="fas fa-user me-2"></i> {{ $item['dosen'] }}</p>
                        <a href="{{ $url }}" class="btn {{ $btnClass }} mt-2" {{ $disabled }}>
                            <i class="fas fa-door-open me-2"></i>{{ $label }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
  </main>
@endsection

@section('js')
  <script>
    // Pencarian
    document.getElementById('search').addEventListener('keyup', function () {
      const filter = this.value.toLowerCase();
      document.querySelectorAll('.day-card').forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(filter) ? '' : 'none';
      });
    });

    // SweetAlert jika URL mengandung ?absen
    document.addEventListener('DOMContentLoaded', function () {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.has('absen')) {
        Swal.fire({
          title: "Absence Success",
          text: "Your absence has been recorded. Happy studying! 😊",
          icon: "success",
          confirmButtonText: "OKAY"
        }).then(() => {
          // Hapus parameter dari URL
          window.location.href = window.location.pathname;
        });
      }

      document.querySelector('.toggle-submenu')?.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector('.submenu')?.classList.toggle('show');
      });
    });
  </script>
@endsection