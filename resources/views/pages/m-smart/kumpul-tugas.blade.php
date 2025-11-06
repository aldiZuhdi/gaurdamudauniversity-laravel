@extends('layout.m-smart')

@section('title', 'Kumpulkan Tugas')

@section('content')
<main class="content">
  <div class="container py-5">
    <h2 class="mb-4">📤 Kumpulkan Tugas</h2>
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>{{ $tugas['judul'] }} ({{ $tugas['mata_kuliah'] }})</h5>
        <form method="POST" action="{{ route('m-smart-kumpul.submit', $id) }}">

          @csrf
          <div class="mb-3">
            <label for="link" class="form-label">Link Google Drive atau lainnya</label>
            <input type="url" class="form-control" id="link" name="link" required placeholder="https://drive.google.com/..." />
          </div>
          <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane me-1"></i> Kumpulkan</button>
          <a href="{{ route('m-smart-tugas') }}" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</main>
@endsection