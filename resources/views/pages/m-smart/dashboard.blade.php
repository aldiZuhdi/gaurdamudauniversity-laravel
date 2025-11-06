@extends('layout.m-smart')

@section('title', 'Dashboard | M-Smart Garuda Muda University')

@section('content')
  <main class="content bg-text">
    <div class="welcome-text mb-4">
        <h2>Welcome, Muhammad Nadhif!</h2>
        <p>Learning becomes easier, faster and more modern with M-Smart.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3"><i class="fas fa-laptop"></i></div>
                        <div>
                            <h5 class="mb-1">Lecture Schedule</h5>
                            <p class="mb-0 d-none">{{ $jumlahJadwalHariIni }} course in progress today</p>
                        </div>
                    </div>
                <a href="{{ route('m-smart-jadwal') }}" class="btn btn-primary mt-3">See Schedule</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3"><i class="fas fa-tasks"></i></div>
                    <div>
                        <h5 class="mb-1">Tasks</h5>
                      <p class="mb-0 d-none ">{{ $jumlahTugasBelum }} waiting task</p>
                    </div>
                </div>
                <a href="{{ route('m-smart-jadwal') }}" class="btn btn-primary mt-3">See Task</a>
            </div>
        </div>
    </div>
    <section class="mt-5">
        <h4 class="mb-3"><i class="fas fa-bullhorn text-secondary"></i> Latest Announcement</h4>
        <div class="announcement-list">
            <div class="announcement-item">
                <i class="fas fa-bullhorn me-2 text-secondary"></i>
                The exam schedule is available on the respective course pages.
            </div>
            <div class="announcement-item">
                <i class="fas fa-chalkboard-teacher me-2 text-secondary"></i>
                "Digital Skill 2025” Webinar - June 15, 2025.
            </div>
            <div class="announcement-item">
                <i class="fas fa-tools me-2 text-secondary"></i>
                System maintenance June 10 - access will be temporarily restricted.
            </div>
        </div>
    </section>
    <section class="mt-5">
        <h4 class="mb-3"><i class="fas fa-calendar text-secondary"></i> Academic Calendar</h4>
        <hr>
        <div id="calendar" style="max-width: 100%; margin: auto;"></div>
    </section>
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

    document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 500,
      events: [
        {
          title: '📌 Exam Schedule',
          start: '2025-06-20',
          color: '#d8b800'
        },
        {
          title: '🎓 Digital Webinar 2025',
          start: '2025-06-15',
          color: '#007bff'
        },
        {
          title: '🔧 System Maintenance',
          start: '2025-06-10',
          end: '2025-06-11',
          color: '#dc3545'
        },
        {
          title: '🧷 Online Try Out',
          start: '2025-06-13',
          end: '2025-06-13',
          color: '#dc3545'
        },
        {
          title: '📌 Exam Schedule',
          start: '2025-07-07',
          end: '2025-07-11',
          color: '#d8b800'
        }
      ],
      dayCellDidMount: function(info) {
        const date = info.date;
        if (date.getDay() === 0) {
          info.el.style.backgroundColor = '#ffe5e5';
          info.el.style.color = '#c40000';
        }
      }
    });
    calendar.render();
  });
  </script>
@endsection