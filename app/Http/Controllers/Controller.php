<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Session as FacadesSession;

class Controller extends BaseController
{
    public function index() {
        return view('landing');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $valid_user = 'admin';
        $valid_pass = '123456';

        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === $valid_user && $password === $valid_pass) {
            session(['username' => $username]);
            return redirect()->route('m-smart-dashboard');
        } else {
            return redirect()->route('m-smart-login')->withErrors([
                'login' => 'Username atau password salah.'
            ]);
        }
    }

    public function dashboardMSmart() {
        $jadwal = [
            ['hari' => 'Senin', 'mata_kuliah' => 'Pemrograman Web'],
            ['hari' => 'Rabu', 'mata_kuliah' => 'Basis Data'],
            ['hari' => 'Jumat', 'mata_kuliah' => 'Sistem Operasi'],
        ];

        $data_tugas = [
            ['judul' => 'Tugas 1', 'status' => 'Belum dikumpulkan'],
            ['judul' => 'Tugas 2', 'status' => 'Dikumpulkan'],
            ['judul' => 'Tugas 3', 'status' => 'Belum dikumpulkan'],
        ];

        $translateHari = [
            'Monday' => 'Senin', 
            'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu', 
            'Thursday' => 'Kamis', 
            'Friday' => 'Jumat', 
            'Saturday' => 'Sabtu', 
            'Sunday' => 'Minggu'
        ];
        $hariIni = $translateHari[date('l')];

        $jumlahJadwalHariIni = collect($jadwal)->where('hari', $hariIni)->count();

        $statusTugas = session('status_tugas', collect($data_tugas)->pluck('status'));

        $jumlahTugasBelum = collect($statusTugas)->filter(fn($s) => $s === 'Belum dikumpulkan')->count();

        return view('pages.m-smart.dashboard', [
            'jumlahJadwalHariIni' => $jumlahJadwalHariIni,
            'jumlahTugasBelum' => $jumlahTugasBelum,
        ]);
    }

    public function jadwal(Request $request)
    {
        $jadwal = [
            ['hari' => 'Monday', 'mata_kuliah' => 'Web Pemrograming', 'jam' => '08:00 - 10:00', 'ruang' => 'Class-401', 'dosen' => 'Mr Budi Santoso'],
            ['hari' => 'Monday', 'mata_kuliah' => 'Civic Education', 'jam' => '10:30 - 12:30', 'ruang' => 'Online', 'dosen' => 'Mrs Nuraini'],
            ['hari' => 'Tuesday', 'mata_kuliah' => 'Database Application', 'jam' => '10:00 - 12:00', 'ruang' => 'Class-403', 'dosen' => 'Mrs Sari Ayu'],
            ['hari' => 'Wednesday', 'mata_kuliah' => 'Data Science Algorithm', 'jam' => '09:00 - 11:00', 'ruang' => 'Class-404', 'dosen' => 'Mr Andi Wijaya'],
            ['hari' => 'Thursday', 'mata_kuliah' => 'Database Concept', 'jam' => '13:00 - 15:00', 'ruang' => 'Class-402', 'dosen' => 'Mrs Fitriani'],
            ['hari' => 'Friday', 'mata_kuliah' => 'UI/UX     Design', 'jam' => '08:00 - 10:00', 'ruang' => 'Class-301', 'dosen' => 'Mr Hendra'],
            ['hari' => 'Friday', 'mata_kuliah' => 'English', 'jam' => '11:00 - 12:30', 'ruang' => 'Online', 'dosen' => 'Mrs Nur Hidayah']
        ];

        $absen_status = session('absen_status', []);
        $hariIni = now()->translatedFormat('l');

        return view('pages.m-smart.jadwal-kuliah', compact('jadwal', 'absen_status', 'hariIni'));
    }

    public function prosesAbsen(Request $request)
    {
        $hari = $request->query('hari');
        $matkul = $request->query('matkul');

        if ($hari && $matkul) {
            $absen_status = session('absen_status', []);
            $absen_status[$hari][$matkul] = 'selesai';
            session(['absen_status' => $absen_status]);

            return redirect()->route('m-smart-jadwal')->with('absen', true);
        }

        return redirect()->route('m-smart-proses.absen');
    }

    public function resetAbsen(Request $request)
    {
        $request->session()->forget('absen_status');
        return back()->with('status', 'reset');
    }

    public function riwayat(Request $request)
    {
        $absenRiwayat = session('absen_status', []);
        return view('pages.m-smart.history-absen', compact('absenRiwayat'));
    }

    public function kuliahPengganti()
    {
        $jadwal = [
            ['hari' => 'Tuesday', 'mata_kuliah' => 'Web Programming', 'jam' => '07:30 - 10:00', 'ruang' => 'Class-403', 'dosen' => 'Mr Budi Santoso'],
            ['hari' => 'Thursday', 'mata_kuliah' => 'Database Application', 'jam' => '10:00 - 12:00', 'ruang' => 'Class-402', 'dosen' => 'Mrs Sari Ayu'],
        ];

        $translateHari = [
            'Monday'=>'Senin', 'Tuesday'=>'Selasa', 'Wednesday'=>'Rabu',
            'Thursday'=>'Kamis', 'Friday'=>'Jumat', 'Saturday'=>'Sabtu', 'Sunday'=>'Minggu'
        ];
        $hariIni = date('l');

        $absen_status = session('absen_status_pengganti', []);

        return view('pages.m-smart.kuliah-pengganti', compact('jadwal', 'hariIni', 'absen_status'));
    }

    public function prosesAbsenPengganti(Request $request)
    {
        $hari = $request->query('hari');
        $matkul = $request->query('matkul');

        if ($hari && $matkul) {
            $absen_status = session('absen_status_pengganti', []);
            $absen_status[$hari][$matkul] = 'selesai';
            session(['absen_status_pengganti' => $absen_status]);

            return redirect()->route('m-smart-kuliah-pengganti')->with('absen', true);
        }

        return redirect()->route('m-smart-kuliah-pengganti');
    }

    public function resetAbsenPengganti(Request $request)
    {
        $request->session()->forget('absen_status_pengganti');
        return back()->with('status', 'reset');
    }

    public function kuis()
    {   
        $kuis = [
            [
                'judul' => 'Web Programming Quiz',
                'mata_kuliah' => 'Web Pemrogram',
                'dosen' => 'Mr Budi Santoso',
                'status' => 'Ongoing',
                'tanggal' => '2025-06-05',
                'link' => 'https://wordwall.net/resource/52717051/quiz-pemrograman-web'
            ],
            [
                'judul' => 'Database Application Quiz',
                'mata_kuliah' => 'Database Application',
                'dosen' => 'Mrs Sari Ayu',
                'status' => 'Already completed',
                'tanggal' => '2025-05-29',
                'link' => 'https://quizizz.com/basis-data'
            ],
            [
                'judul' => 'Data Science Algorithm Quiz',
                'mata_kuliah' => 'Data Science Algorithm',
                'dosen' => 'Mr Andi Wijaya',
                'status' => 'Already completed',
                'tanggal' => '2025-06-07',
                'link' => 'https://quizizz.com/data-science'
            ],
            [
                'judul' => 'UI/UX Design Quiz',
                'mata_kuliah' => 'UI/UX Design',
                'dosen' => 'Mr Hendra',
                'status' => 'Ongoing',
                'tanggal' => '2025-05-28',
                'link' => 'https://wordwall.net/resource/59792728/ui-ux'
            ],
        ];

        return view('pages.m-smart.kuis', compact('kuis'));
    }

    public function tugas(Request $request)
    {
        $jadwal = [ 
            ['hari' => 'Monday', 'mata_kuliah' => 'Web Pemrograming Assignment', 'dosen' => 'Mr Budi Santoso'],
            ['hari' => 'Monday', 'mata_kuliah' => 'Civic Education Assignment', 'dosen' => 'Mrs Sari Ayu'],
            ['hari' => 'Tuesday', 'mata_kuliah' => 'Database Application Assignment', 'dosen' => 'Mrs Sari Ayu'],
            ['hari' => 'Wednesday', 'mata_kuliah' => 'Data Science Algorithm Assignment', 'dosen' => 'Mr Andi Wijaya'],
            ['hari' => 'Thursday', 'mata_kuliah' => 'Database Concept Assignment', 'dosen' => 'Mrs Fitriani'],
            ['hari' => 'Friday', 'mata_kuliah' => 'UI/UX Design Assignment', 'dosen' => 'Mr Hendra'],
            ['hari' => 'Friday', 'mata_kuliah' => 'English Assignment', 'dosen' => 'Mrs Nur Hidayah']
        ];

        // Generate data tugas
        $data_tugas = [];
        foreach ($jadwal as $item) {
            $data_tugas[] = [
                'mata_kuliah' => $item['mata_kuliah'],
                'judul' => '' . $item['mata_kuliah'],
                'deskripsi' => 'Kerjakan soal dari ' . $item['dosen'],
                'deadline' => now()->addDays(rand(1, 7))->format('d-m-Y')
            ];
        }

        // Ambil status dari session
        $status_tugas = session('status_tugas', []);
        $link_tugas = session('link_tugas', []);

        $tugas = [];
        foreach ($data_tugas as $index => $item) {
            $item['status'] = $status_tugas[$index] ?? 'Belum dikumpulkan';
            $item['link'] = $link_tugas[$index] ?? null;
            $tugas[] = $item;
        }

        return view('pages.m-smart.tugas', compact('tugas'));
    }

    public function resetTugas(Request $request)
    {
        $request->session()->forget(['status_tugas', 'link_tugas']);
        return redirect()->route('m-smart-tugas');
    }

    public function kumpulTugas(Request $request, $id)
    {
        $status = session('status_tugas', []);
        $link = session('link_tugas', []);

        $status[$id] = 'Sudah dikumpulkan';
        $link[$id] = 'https://example.com/tugas/' . $id;

        session(['status_tugas' => $status, 'link_tugas' => $link]);
        session()->flash('notif_kumpul', true);

        return redirect()->route('m-smart-tugas');
    }

    public function formKumpulTugas($id)
    {
        $jadwal = [
            ['mata_kuliah' => 'Web Pemrograman', 'dosen' => 'Pak Budi Santoso'],
            ['mata_kuliah' => 'Pendidikan Kewarganegaraan', 'dosen' => 'Bu Sari Ayu'],
            ['mata_kuliah' => 'Aplikasi Basis Data', 'dosen' => 'Bu Sari Ayu'],
            ['mata_kuliah' => 'Algoritma Data Science', 'dosen' => 'Pak Andi Wijaya'],
            ['mata_kuliah' => 'Konsep Basis Data', 'dosen' => 'Bu Fitriani'],
            ['mata_kuliah' => 'UI/UX Design', 'dosen' => 'Pak Hendra'],
            ['mata_kuliah' => 'Bahasa Inggris', 'dosen' => 'Bu Nur Hidayah']
        ];

        if (!isset($jadwal[$id])) {
            return redirect()->route('m-smart-tugas');
        }

        $tugas = [
            'judul' => 'Tugas ' . $jadwal[$id]['mata_kuliah'],
            'mata_kuliah' => $jadwal[$id]['mata_kuliah']
        ];

        return view('pages.m-smart.kumpul-tugas', compact('tugas', 'id'));
    }

    public function submitKumpulTugas(Request $request, $id)
    {
        $request->validate([
            'link' => 'required|url'
        ]);

        $status = session('status_tugas', []);
        $link = session('link_tugas', []);

        $status[$id] = 'Sudah dikumpulkan';
        $link[$id] = $request->link;

        session(['status_tugas' => $status, 'link_tugas' => $link]);
        session()->flash('notif_kumpul', true);

        return redirect()->route('m-smart-tugas');
    }

    public function materi()
    {
        $materi = [
            ['judul' => 'Basic PHP Material', 'mata_kuliah' => 'Web Pemrograming', 'dosen' => 'Mr Budi Santoso', 'status' => 'Available', 'link' => 'Web Pemrograman.pdf'],
            ['judul' => 'Basis Data Lanjut', 'mata_kuliah' => 'Aplikasi Basis Data', 'dosen' => 'Bu Sari Ayu', 'status' => 'Available', 'link' => 'Aplikasi Basis Data.pdf'],
            ['judul' => 'Data Science Material', 'mata_kuliah' => 'Data Science Algorithm', 'dosen' => 'Mr Andi Wijaya', 'status' => 'Available', 'link' => 'Algoritma Data Science.pdf'],
            ['judul' => 'Database Concept Material', 'mata_kuliah' => 'Datbaase Concept', 'dosen' => 'Mrs Fitriani', 'status' => 'Available', 'link' => 'Konsep Basis Data.pdf'],
            ['judul' => 'English Material', 'mata_kuliah' => 'English', 'dosen' => 'Mrs Nur Hidayah', 'status' => 'Available', 'link' => 'Bahasa Inggris.pdf'],
            ['judul' => 'UI/UX Design', 'mata_kuliah' => 'UI/UX Design', 'dosen' => 'Mr Hendra', 'status' => 'Available', 'link' => 'UI-UX Design.pdf']
        ];

        return view('pages.m-smart.materi', compact('materi'));
    }

    public function profil()
    {
        $data = [
            'nama'   => session('nama', 'Muhammad Nadhif'),
            'npm'    => session('npm', '1234567890'),
            'email'  => session('email', 'nadhifmuhammad@example.com'),
            'alamat' => session('alamat', 'Jl. Reynanda Gilang 45, Jakarta'),
            'foto'   => session('foto_profil') ? 'uploads/' . session('foto_profil') : 'assets/default.jpg',
        ];
        return view('pages.m-smart.profil', $data);
    }

    public function updateProfil(Request $request)
    {
        // Simpan data form
        Session::put('nama', $request->input('editNama'));
        Session::put('npm', $request->input('editNPM'));
        Session::put('email', $request->input('editEmail'));
        Session::put('alamat', $request->input('editAlamat'));

        // Simpan foto
        if ($request->hasFile('foto_profil_cropped')) {
            $file = $request->file('foto_profil_cropped');
            $filename = time() . '_cropped.jpg';
            $file->move(public_path('uploads'), $filename);
            Session::put('foto_profil', $filename);
        }

        Session::flash('profil_berhasil', true);
        return redirect()->route('m-smart-profil');
    }
    
    public function logout(Request $request)
    {
        // Hapus semua session
        $request->session()->flush();

        // Redirect ke halaman login atau landing
        return redirect()->route('m-smart-index');
    }
}
