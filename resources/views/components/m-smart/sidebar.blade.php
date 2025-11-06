<div class="sidebar bg-primary z-3">
    <div class="d-flex flex-column align-items-center">
      <i class="fas fa-graduation-cap fa-2x"></i>
      <h4 class="fw-bold text-center mb-4">M-Smart</h4> 
    </div>
    <a href="{{ route('m-smart-dashboard') }}" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="#" class="toggle-submenu"><i class="fas fa-book me-2"></i> Schedule</a>
    <div class="submenu">
      <a href="{{ route('m-smart-jadwal') }}"><i class="fas fa-calendar-alt"></i> Lecture Schedule</a>
      <a href="{{ route('m-smart-kuliah-pengganti') }}"><i class="fas fa-sync-alt"></i> Subtitute Lecture</a>
      <a href="{{ route('m-smart-kuis') }}"><i class="fas fa-clipboard-question"></i> Quiz</a>
    </div>
    <a href="{{ route('m-smart-materi') }}"><i class="fas fa-folder-open me-2"></i> Material</a>
    <a href="{{ route('m-smart-reset.tugas') }}"><i class="fas fa-tasks me-2"></i> Exam</a>
    <a href="{{ route('m-smart-profil') }}"><i class="fas fa-user me-2"></i> Profile</a>
    <a href="{{ route('m-smart-login') }}"><i class="fas fa-arrow-right-from-bracket me-2"></i> Logout</a>
  </div>