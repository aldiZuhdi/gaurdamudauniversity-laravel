@extends('layout.m-smart')

@section('title', 'Profil - M-Smart Dashboard')

@section('content')
<main class="content">
  <div class="container">
    <div class="profile-card">
      <div class="d-flex align-items-center mb-4">
        <img src="{{ session('foto_profil') ? asset('assets/images/' . session('foto_profil')) : asset('assets/images/default.jpg') }}" alt="Avatar" class="profile-avatar me-3" style="width:120px;height:120px;object-fit:cover;border-radius:50%;" />
        <div class="profile-info">
          <h4>{{ session('nama', 'Muhammad Nadhif') }}</h4>
          <p>NPM: {{ session('npm', '1234567890') }}</p>
          <p>Sistem Informasi, Semester 2</p>
        </div>
      </div>
      <hr />
      <h5 class="mb-3">Informasi Pribadi</h5>
      <ul class="list-group list-group-flush">
        <li class="list-group-item"><strong>Email:</strong> {{ session('email', 'nadhifmuhammad@example.com') }}</li>
        <li class="list-group-item"><strong>Program Studi:</strong> Sistem Informasi</li>
        <li class="list-group-item"><strong>Fakultas:</strong> Teknik dan Informatika</li>
        <li class="list-group-item"><strong>Alamat:</strong> {{ session('alamat', 'Jl. Reynanda Gilang 45, Jakarta') }}</li>
      </ul>
      <div class="mt-4">
        <button class="btn button-profile btn-primary disabled"><i class="fas fa-edit me-2"></i>Edit Profile</button>
      </div>
    </div>
  </div>
</main>

<!-- Modal Edit Profile -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editProfileForm" method="post" action="{{ route('m-smart-profil.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Edit Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control mb-3" name="editNama" value="{{ session('nama') }}" required placeholder="Nama Lengkap">
          <input type="text" class="form-control mb-3" name="editNPM" value="{{ session('npm') }}" required placeholder="NPM">
          <input type="email" class="form-control mb-3" name="editEmail" value="{{ session('email') }}" required placeholder="Email">
          <textarea name="editAlamat" class="form-control mb-3" rows="2" required>{{ session('alamat') }}</textarea>
          <label for="foto_profil" class="form-label">Foto Profil:</label>
          <input type="file" class="form-control" id="foto_profil" accept="image/*" />
          <img id="preview_crop" style="max-width: 100%; max-height: 300px; display:none;" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
    document.querySelector('.button-profile').addEventListener('click', () => modal.show());

    const fotoInput = document.getElementById('foto_profil');
    const preview = document.getElementById('preview_crop');
    let cropper;

    fotoInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          if (cropper) cropper.destroy();
          cropper = new Cropper(preview, { aspectRatio: 1, viewMode: 1 });
        };
        reader.readAsDataURL(file);
      }
    });

    document.querySelector('.toggle-submenu')?.addEventListener('click', function (e) {
          e.preventDefault();
          document.querySelector('.submenu')?.classList.toggle('show');
    });

    const form = document.getElementById('editProfileForm');
    form.addEventListener('submit', function (e) {
      if (cropper) {
        e.preventDefault();
        cropper.getCroppedCanvas().toBlob(function (blob) {
          const formData = new FormData(form);
          formData.append('foto_profil_cropped', blob, 'avatar.jpg');
          fetch(form.action, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
          }).then(res => location.reload());
        });
      }
    });
  });
  </script>
@endsection
<!-- @if(session('profil_berhasil'))
  <script>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Profil berhasil diperbarui.',
      confirmButtonText: 'Oke'
    });
  </script>
@endif -->