<?php
// Pastikan session sudah aktif
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Data jadwal kuliah
$jadwal = [
      ['hari' => 'Senin', 'mata_kuliah' => 'Web Pemrograman', 'jam' => '08:00 - 10:00', 'ruang' => 'Kelas-401', 'dosen' => 'Pak Budi Santoso', 'status' => 'Aktif'],
      ['hari' => 'Senin', 'mata_kuliah' => 'Pendidikan Kewarganegaraan', 'jam' => '10:30 - 12:30', 'ruang' => 'Online', 'dosen' => 'Bu Sari Ayu', 'status' => 'Aktif'],
      ['hari' => 'Selasa', 'mata_kuliah' => 'Aplikasi Basis Data', 'jam' => '10:00 - 12:00', 'ruang' => 'Kelas-403', 'dosen' => 'Bu Sari Ayu', 'status' => 'Aktif'],
      ['hari' => 'Rabu', 'mata_kuliah' => 'Algoritma Data Science', 'jam' => '09:00 - 11:00', 'ruang' => 'Kelas-404', 'dosen' => 'Pak Andi Wijaya', 'status' => 'Aktif'],
      ['hari' => 'Kamis', 'mata_kuliah' => 'Konsep Basis Data', 'jam' => '13:00 - 15:00', 'ruang' => 'Kelas-402', 'dosen' => 'Bu Fitriani', 'status' => 'Aktif'],
      ['hari' => 'Jumat', 'mata_kuliah' => 'UI/UX Design', 'jam' => '08:00 - 10:00', 'ruang' => 'Kelas-301', 'dosen' => 'Pak Hendra', 'status' => 'Aktif'],
      ['hari' => 'Jumat', 'mata_kuliah' => 'Bahasa Inggris', 'jam' => '11:00 - 12:30', 'ruang' => 'Online', 'dosen' => 'Bu Nur Hidayah', 'status' => 'Aktif']
    ];

// Generate data tugas dari jadwal
$data_tugas = [];
foreach ($jadwal as $item) {
    $data_tugas[] = [
        'mata_kuliah' => $item['mata_kuliah'],
        'judul' => 'Tugas ' . $item['mata_kuliah'],
        'deskripsi' => 'Kerjakan soal yang diberikan oleh ' . $item['dosen'] . '. Pastikan sesuai dengan materi yang sudah dipelajari.',
        'deadline' => date('d-m-Y', strtotime('+' . rand(1,7) . ' days'))
    ];
}

// Inisialisasi status tugas di session (jika belum ada)
if (!isset($_SESSION['status_tugas'])) {
    $_SESSION['status_tugas'] = [];
    foreach ($data_tugas as $index => $tugas) {
        $_SESSION['status_tugas'][$index] = 'Belum dikumpulkan';
    }
}
