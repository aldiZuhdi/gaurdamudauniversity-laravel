@extends('layout.m-smart')

@section('title', 'Riwayat Absen | M-Smart Garuda Muda University')

@section('content')
  <main class="content">
    <div class="d-flex justify-content-start align-items-center gap-3 align-items-center mb-3">
      <a href="{{ route('m-smart-jadwal') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left me-1"></i> Back
      </a>
      <div class="fs-4 fw-semibold"><i class="fas fa-history me-2 text-primary"></i>Absence History</div>
    </div>

    @if (!empty($absenRiwayat))
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle shadow-sm">
        <thead class="table-warning text-center">
          <tr>
            <th>Today</th>
            <th>Course content</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($absenRiwayat as $hari => $dataMatkul)
            @foreach ($dataMatkul as $matkul => $status)
              <tr>
                <td>{{ $hari }}</td>
                <td>{{ $matkul }}</td>
                <td class="text-center">
                  @if ($status === 'selesai')
                    <span class="badge bg-success">
                      <i class="fas fa-check-circle me-1"></i>Has been absence
                    </span>
                  @else
                    <span class="badge bg-danger">
                      <i class="fas fa-times-circle me-1"></i>Not absence
                    </span>
                  @endif
                </td>
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="alert alert-info">
      <i class="fas fa-info-circle me-2"></i>Belum ada data absen yang tercatat.
    </div>
    @endif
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