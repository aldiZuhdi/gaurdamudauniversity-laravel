@extends('layout.m-smart')

@section('title', 'Subtitute Lecture | M-Smart Garuda Muda University')

@section('content')
<main class="content">
  <div class="mb-4">
    <h2>Subtitute Class Schedule</h2>
    <p>Check out your replacement class schedule!</p>
    
    @if(session('status') === 'reset')
      <script>
        Swal.fire({ title: 'Success', text: 'All absence data has been reset', icon:'success', confirmButtonText: 'OKE' });
      </script>
    @endif

    <form method="post" action="{{ route('m-smart-kuliah-pengganti.reset') }}">
      @csrf
      <button type="submit" name="reset_absen" class="btn d-none btn-warning mb-3">
        <i class="fas fa-rotate-left me-2"></i>Reset Absen
      </button>
    </form>

    <div class="mb-3">
      <input type="text" id="search" class="form-control" placeholder="🔍 Cari mata kuliah atau dosen...">
    </div>
  </div>

  @php
    $grouped = collect($jadwal)->groupBy('hari');
  @endphp

  @foreach($grouped as $hari => $listMatkul)
    <div class="day-card {{ $hari == $hariIni ? 'today' : '' }}">
      <h5><i class="fas fa-calendar-day me-2"></i> {{ $hari }}</h5>
      <div class="d-flex flex-wrap">
        @foreach($listMatkul as $item)
          @php
            $status = $absen_status[$hari][$item['mata_kuliah']] ?? 'belum';
            $btnClass = $status === 'selesai' ? 'btn-secondary' : 'btn-success';
            $label = $status === 'selesai' ? 'Has been absence' : 'Absence here';
            $disabled = $status === 'selesai' ? 'disabled' : '';
            $url = route('m-smart-kuliah-pengganti.absen', ['hari' => $hari, 'matkul' => $item['mata_kuliah']]);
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
    document.querySelector('.toggle-submenu')?.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector('.submenu')?.classList.toggle('show');
    });
  </script>
@endsection
