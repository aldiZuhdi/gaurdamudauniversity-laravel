<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private $loan = [
        ['id_peminjaman' => 'PM01010001',
        'id_anggota' => '19240099',
        'id_buku' => 'F070001',
        'judul_buku' => 'Negeri 5 Menara',
        'tanggal_pinjam' => '11-01-2025',
        'tanggal_kembali' => '18-01-2025',
        'status' => 'Borrow',
        'denda' => 0],
        ['id_peminjaman' => 'PM01010002',
        'id_anggota' => '19240099',
        'id_buku' => 'S110001',
        'judul_buku' => 'Sapiens: Riwayat Singkat Umat Manusia',
        'tanggal_pinjam' => '24-01-2025',
        'tanggal_kembali' => '31-01-2025',
        'status' => 'Borrow',
        'denda' => 0],
        ['id_peminjaman' => 'PM01010001',
        'id_anggota' => '19240099',
        'id_buku' => 'F070001',
        'judul_buku' => 'Negeri 5 Menara',
        'tanggal_pinjam' => '11-01-2025',
        'tanggal_kembali' => '18-01-2025',
        'status' => 'Return',
        'denda' => 0],
        ['id_peminjaman' => 'PM01010002',
        'id_anggota' => '19240099',
        'id_buku' => 'S110001',
        'judul_buku' => 'Sapiens: Riwayat Singkat Umat Manusia',
        'tanggal_pinjam' => '24-01-2025',
        'tanggal_kembali' => '31-01-2025',
        'status' => 'Return',
        'denda' => 0],
    ];
    
    public function borrowBook() {
        $borrow = array_filter($this->loan, fn($item) => $item['status'] === 'Borrow');
        return view('pages.campus_library.dashboard', compact('borrow'));
    }

    public function historyBook() {
        $history = array_filter($this->loan, fn($item) => $item['status'] === 'Return');
        return view('pages.campus_library.history', compact('history'));
    }

    public function books(Request $request) {
        $buku = [
            ['kode' => 'F020001',
            'judul' => 'Laskar Pelangi', 
            'pengarang' => 'Andrea Hirata', 
            'penerbit' => 'Bintang Pustaka', 
            'tahun terbit' => 2005, 
            'jumlah halaman' => 529, 
            'kategori' => 'Fiction/Inspirational'],
            
            ['kode' => 'P070001',
            'judul' => 'Atomic Habits', 
            'pengarang' => 'James Clear', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2021, 
            'jumlah halaman' => 352, 
            'kategori' => 'Psychology/Self-development'],
            
            ['kode' => 'F110001',
            'judul' => 'Filosofi Teras', 
            'pengarang' => 'Henry Manampiring', 
            'penerbit' => 'Kompas Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 344, 
            'kategori' => 'Philosophy/Psychology'],
            
            ['kode' => 'S110001',
            'judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 
            'pengarang' => 'Yuval Noah Harari', 
            'penerbit' => 'Kepustakaan Populer Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 522, 
            'kategori' => 'History/Non-fiction'],
            
            ['kode' => 'F070001',
            'judul' => 'Negeri 5 Menara', 
            'pengarang' => 'Ahmad Fuadi', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2009, 
            'jumlah halaman' => 423, 
            'kategori' => 'Fiction/Motivation/Education'],
            
            ['kode' => 'F020001',
            'judul' => 'Laskar Pelangi', 
            'pengarang' => 'Andrea Hirata', 
            'penerbit' => 'Bintang Pustaka', 
            'tahun terbit' => 2005, 
            'jumlah halaman' => 529, 
            'kategori' => 'Fiction/Inspirational'],
            
            ['kode' => 'P070001',
            'judul' => 'Atomic Habits', 
            'pengarang' => 'James Clear', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2021, 
            'jumlah halaman' => 352, 
            'kategori' => 'Psychology/Self-development'],
            
            ['kode' => 'F110001',
            'judul' => 'Filosofi Teras', 
            'pengarang' => 'Henry Manampiring', 
            'penerbit' => 'Kompas Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 344, 
            'kategori' => 'Philosophy/Psychology'],
            
            ['kode' => 'S110001',
            'judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 
            'pengarang' => 'Yuval Noah Harari', 
            'penerbit' => 'Kepustakaan Populer Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 522, 
            'kategori' => 'History/Non-fiction'],
            
            ['kode' => 'F070001',
            'judul' => 'Negeri 5 Menara', 
            'pengarang' => 'Ahmad Fuadi', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2009, 
            'jumlah halaman' => 423, 
            'kategori' => 'Fiction/Motivation/Education'],
            
            ['kode' => 'F020001',
            'judul' => 'Laskar Pelangi', 
            'pengarang' => 'Andrea Hirata', 
            'penerbit' => 'Bintang Pustaka', 
            'tahun terbit' => 2005, 
            'jumlah halaman' => 529, 
            'kategori' => 'Fiction/Inspirational'],
            
            ['kode' => 'P070001',
            'judul' => 'Atomic Habits', 
            'pengarang' => 'James Clear', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2021, 
            'jumlah halaman' => 352, 
            'kategori' => 'Psychology/Self-development'],
            
            ['kode' => 'F110001',
            'judul' => 'Filosofi Teras', 
            'pengarang' => 'Henry Manampiring', 
            'penerbit' => 'Kompas Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 344, 
            'kategori' => 'Philosophy/Psychology'],
            
            ['kode' => 'S110001',
            'judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 
            'pengarang' => 'Yuval Noah Harari', 
            'penerbit' => 'Kepustakaan Populer Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 522, 
            'kategori' => 'History/Non-fiction'],
            
            ['kode' => 'F070001',
            'judul' => 'Negeri 5 Menara', 
            'pengarang' => 'Ahmad Fuadi', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2009, 
            'jumlah halaman' => 423, 
            'kategori' => 'Fiction/Motivation/Education'],
            
            ['kode' => 'F020001',
            'judul' => 'Laskar Pelangi', 
            'pengarang' => 'Andrea Hirata', 
            'penerbit' => 'Bintang Pustaka', 
            'tahun terbit' => 2005, 
            'jumlah halaman' => 529, 
            'kategori' => 'Fiction/Inspirational'],
            
            ['kode' => 'P070001',
            'judul' => 'Atomic Habits', 
            'pengarang' => 'James Clear', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2021, 
            'jumlah halaman' => 352, 
            'kategori' => 'Psychology/Self-development'],
            
            ['kode' => 'F110001',
            'judul' => 'Filosofi Teras', 
            'pengarang' => 'Henry Manampiring', 
            'penerbit' => 'Kompas Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 344, 
            'kategori' => 'Philosophy/Psychology'],
            
            ['kode' => 'S110001',
            'judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 
            'pengarang' => 'Yuval Noah Harari', 
            'penerbit' => 'Kepustakaan Populer Gramedia', 
            'tahun terbit' => 2018, 
            'jumlah halaman' => 522, 
            'kategori' => 'History/Non-fiction'],
            
            ['kode' => 'F070001',
            'judul' => 'Negeri 5 Menara', 
            'pengarang' => 'Ahmad Fuadi', 
            'penerbit' => 'Gramedia Pustaka Utama', 
            'tahun terbit' => 2009, 
            'jumlah halaman' => 423, 
            'kategori' => 'Fiction/Motivation/Education'],
        ];
        
        $keyword = strtolower($request->input('search'));

        if (!empty($keyword)) {
            $buku = array_filter($buku, function ($item) use ($keyword) {
            return stripos($item['judul'], $keyword) !== false
                || stripos($item['pengarang'], $keyword) !== false
                || stripos($item['kategori'], $keyword) !== false;
            });
        }

        return view('pages.campus_library.book', compact('buku'));
    }
}
