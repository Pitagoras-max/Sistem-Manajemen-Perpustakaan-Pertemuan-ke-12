<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route Search harus didefinisikan SEBELUM resource route agar tidak konflik
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');

// Route Export CSV harus didefinisikan SEBELUM resource route agar tidak konflik
Route::get('/buku/export', [BukuController::class, 'export'])->name('buku.export');

// Route Bulk Delete
Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])->name('buku.bulk-delete');

// Resource route untuk Buku
Route::resource('buku', BukuController::class);

// Custom route untuk filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
    ->name('buku.kategori');

Route::resource('anggota', AnggotaController::class);


// // ========== TESTING BUKU ==========

// // List all buku
// Route::get('/buku', function () {
//     $bukus = Buku::all();

//     $html = '<h1>Daftar Buku</h1>';
//     $html .= '<a href="/buku/create">Tambah Buku</a><br /><br />';
//     $html .= '<table border="1" cellpadding="10">';
//     $html .= '<tr>
//                 <th>ID</th>
//                 <th>Kode</th>
//                 <th>Judul</th>
//                 <th>Kategori</th>
//                 <th>Harga</th>
//                 <th>Stok</th>
//                 <th>Aksi</th>
//               </tr>';

//     foreach ($bukus as $buku) {
//         $html .= '<tr>';
//         $html .= '<td>' . $buku->id . '</td>';
//         $html .= '<td>' . $buku->kode_buku . '</td>';
//         $html .= '<td>' . $buku->judul . '</td>';
//         $html .= '<td>' . $buku->kategori . '</td>';
//         $html .= '<td>' . $buku->harga_format . '</td>';
//         $html .= '<td>' . $buku->stok . '</td>';
//         $html .= '<td>
//                     <a href="/buku/' . $buku->id . '">Detail</a> | 
//                     <a href="/buku/' . $buku->id . '/edit">Edit</a>
//                   </td>';
//         $html .= '</tr>';
//     }

//     $html .= '</table>';

//     return $html;
// });

// // Show single buku
// Route::get('/buku/{id}', function ($id) {
//     $buku = Buku::findOrFail($id);

//     $html = '<h1>Detail Buku</h1>';
//     $html .= '<a href="/buku">Kembali</a><br /><br />';
//     $html .= '<table border="1" cellpadding="10">';
//     $html .= '<tr><th>Field</th><th>Value</th></tr>';
//     $html .= '<tr><td>ID</td><td>' . $buku->id . '</td></tr>';
//     $html .= '<tr><td>Kode Buku</td><td>' . $buku->kode_buku . '</td></tr>';
//     $html .= '<tr><td>Judul</td><td>' . $buku->judul . '</td></tr>';
//     $html .= '<tr><td>Kategori</td><td>' . $buku->kategori . '</td></tr>';
//     $html .= '<tr><td>Pengarang</td><td>' . $buku->pengarang . '</td></tr>';
//     $html .= '<tr><td>Penerbit</td><td>' . $buku->penerbit . '</td></tr>';
//     $html .= '<tr><td>Tahun</td><td>' . $buku->tahun_terbit . '</td></tr>';
//     $html .= '<tr><td>ISBN</td><td>' . $buku->isbn . '</td></tr>';
//     $html .= '<tr><td>Harga</td><td>' . $buku->harga_format . '</td></tr>';
//     $html .= '<tr><td>Stok</td><td>' . $buku->stok . '</td></tr>';
//     $html .= '<tr><td>Tersedia?</td><td>' . ($buku->tersedia ? 'Ya' : 'Tidak') . '</td></tr>';
//     $html .= '<tr><td>Created</td><td>' . $buku->created_at . '</td></tr>';
//     $html .= '<tr><td>Updated</td><td>' . $buku->updated_at . '</td></tr>';
//     $html .= '</table>';

//     return $html;
// });

// // ========== TESTING ANGGOTA ==========

// // List all anggota
// Route::get('/anggota', function () {
//     $anggotas = Anggota::all();

//     $html = '<h1>Daftar Anggota</h1>';
//     $html .= '<table border="1" cellpadding="10">';
//     $html .= '<tr>
//                 <th>ID</th>
//                 <th>Kode</th>
//                 <th>Nama</th>
//                 <th>Email</th>
//                 <th>Umur</th>
//                 <th>Status</th>
//                 <th>Aksi</th>
//               </tr>';

//     foreach ($anggotas as $anggota) {
//         $html .= '<tr>';
//         $html .= '<td>' . $anggota->id . '</td>';
//         $html .= '<td>' . $anggota->kode_anggota . '</td>';
//         $html .= '<td>' . $anggota->nama . '</td>';
//         $html .= '<td>' . $anggota->email . '</td>';
//         $html .= '<td>' . $anggota->umur . ' tahun</td>';
//         $html .= '<td>' . $anggota->status . '</td>';
//         $html .= '<td><a href="/anggota/' . $anggota->id . '">Detail</a></td>';
//         $html .= '</tr>';
//     }

//     $html .= '</table>';

//     return $html;
// });

// // Show single anggota
// Route::get('/anggota/{id}', function ($id) {
//     $anggota = Anggota::findOrFail($id);

//     $html = '<h1>Detail Anggota</h1>';
//     $html .= '<a href="/anggota">Kembali</a><br /><br />';
//     $html .= '<table border="1" cellpadding="10">';
//     $html .= '<tr><th>Field</th><th>Value</th></tr>';
//     $html .= '<tr><td>Kode Anggota</td><td>' . $anggota->kode_anggota . '</td></tr>';
//     $html .= '<tr><td>Nama</td><td>' . $anggota->nama . '</td></tr>';
//     $html .= '<tr><td>Email</td><td>' . $anggota->email . '</td></tr>';
//     $html .= '<tr><td>Telepon</td><td>' . $anggota->telepon . '</td></tr>';
//     $html .= '<tr><td>Alamat</td><td>' . $anggota->alamat . '</td></tr>';
//     $html .= '<tr><td>Tanggal Lahir</td><td>' . $anggota->tanggal_lahir->format('d-m-Y') . '</td></tr>';
//     $html .= '<tr><td>Umur</td><td>' . $anggota->umur . ' tahun</td></tr>';
//     $html .= '<tr><td>Jenis Kelamin</td><td>' . $anggota->jenis_kelamin . '</td></tr>';
//     $html .= '<tr><td>Pekerjaan</td><td>' . $anggota->pekerjaan . '</td></tr>';
//     $html .= '<tr><td>Tanggal Daftar</td><td>' . $anggota->tanggal_daftar->format('d-m-Y') . '</td></tr>';
//     $html .= '<tr><td>Lama Anggota</td><td>' . $anggota->lama_anggota . ' hari</td></tr>';
//     $html .= '<tr><td>Status</td><td>' . $anggota->status . '</td></tr>';
//     $html .= '</table>';

//     return $html;
// });

// // Testing Scope & Query
// Route::get('/test-query', function () {
//     $html = '<h1>Testing Query Eloquent</h1>';

//     // Buku tersedia
//     $tersedia = Buku::tersedia()->get();
//     $html .= '<h3>Buku Tersedia (Stok > 0): ' . $tersedia->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($tersedia as $buku) {
//         $html .= '<li>' . $buku->judul . ' (Stok: ' . $buku->stok . ')</li>';
//     }
//     $html .= '</ul>';

//     // Buku Programming
//     $programming = Buku::kategori('Programming')->get();
//     $html .= '<h3>Buku Programming: ' . $programming->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($programming as $buku) {
//         $html .= '<li>' . $buku->judul . '</li>';
//     }
//     $html .= '</ul>';

//     // Anggota Aktif
//     $aktif = Anggota::aktif()->get();
//     $html .= '<h3>Anggota Aktif: ' . $aktif->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($aktif as $anggota) {
//         $html .= '<li>' . $anggota->nama . ' (' . $anggota->email . ')</li>';
//     }
//     $html .= '</ul>';

//     return $html;
// });

// // Testing Accessor & Scope
// Route::get('/test-accessor-scope', function () {
//     $bukus = App\Models\Buku::all();
//     $bukuTerbaru = App\Models\Buku::terbaru()->get();
//     $bukuMenipis = App\Models\Buku::stokMenipis()->get();
//     $anggotas = App\Models\Anggota::all();
//     $anggotaBaru = App\Models\Anggota::terdaftarBulanIni()->get();

//     $html = '<!DOCTYPE html>
// <html lang="id">
// <head>
//     <meta charset="UTF-8">
//     <meta name="viewport" content="width=device-width, initial-scale=1.0">
//     <title>Testing Accessor & Scope</title>
//     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
// </head>
// <body class="bg-light p-4">
//     <div class="container">
//         <h2 class="text-primary fw-bold mb-4">Testing Accessor & Scope</h2>

//         <!-- Accessor Buku -->
//         <div class="card mb-4 shadow-sm border-primary">
//             <div class="card-header bg-primary text-white fw-bold">
//                 Accessor Buku
//             </div>
//             <div class="card-body p-0">
//                 <table class="table table-striped table-hover mb-0">
//                     <thead class="table-primary">
//                         <tr>
//                             <th>Judul</th>
//                             <th>Stok</th>
//                             <th>Status Stok</th>
//                             <th>Tahun</th>
//                         </tr>
//                     </thead>
//                     <tbody>';
//     foreach ($bukus as $buku) {
//         $html .= "<tr>
//                     <td>{$buku->judul}</td>
//                     <td>{$buku->stok}</td>
//                     <td>{$buku->status_stok_badge}</td>
//                     <td>{$buku->tahun_label}</td>
//                   </tr>";
//     }
//     $html .= '      </tbody>
//                 </table>
//             </div>
//         </div>

//         <!-- Buku Terbaru (Scope) -->
//         <div class="card mb-4 shadow-sm border-success">
//             <div class="card-header bg-success text-white fw-bold">
//                 Buku Terbaru
//             </div>
//             <div class="card-body p-0">
//                 <ul class="list-group list-group-flush">';
//     foreach ($bukuTerbaru as $buku) {
//         $html .= "<li class='list-group-item d-flex justify-content-between align-items-center'>
//                     {$buku->judul}
//                     <span class='badge bg-success'>{$buku->tahun_terbit}</span>
//                   </li>";
//     }
//     $html .= '      </ul>
//             </div>
//         </div>

//         <!-- Buku Stok Menipis (Scope) -->
//         <div class="card mb-4 shadow-sm border-warning">
//             <div class="card-header bg-warning text-dark fw-bold">
//                 Buku Stok Menipis
//             </div>
//             <div class="card-body p-0">
//                 <ul class="list-group list-group-flush">';
//     foreach ($bukuMenipis as $buku) {
//         $html .= "<li class='list-group-item d-flex justify-content-between align-items-center'>
//                     {$buku->judul}
//                     <span class='badge bg-warning text-dark'>Stok: {$buku->stok}</span>
//                   </li>";
//     }
//     $html .= '      </ul>
//             </div>
//         </div>

//         <!-- Accessor Anggota -->
//         <div class="card mb-4 shadow-sm border-info">
//             <div class="card-header bg-info text-white fw-bold">
//                 Accessor Anggota
//             </div>
//             <div class="card-body p-0">
//                 <table class="table table-striped table-hover mb-0">
//                     <thead class="table-info">
//                         <tr>
//                             <th>Nama</th>
//                             <th>Status</th>
//                             <th>Kategori Usia</th>
//                         </tr>
//                     </thead>
//                     <tbody>';
//     foreach ($anggotas as $anggota) {
//         $html .= "<tr>
//                     <td>{$anggota->nama}</td>
//                     <td>{$anggota->status_badge}</td>
//                     <td>{$anggota->kategori_usia}</td>
//                   </tr>";
//     }
//     $html .= '      </tbody>
//                 </table>
//             </div>
//         </div>

//         <!-- Anggota Terdaftar Bulan Ini (Scope) -->
//         <div class="card mb-4 shadow-sm border-secondary">
//             <div class="card-header bg-secondary text-white fw-bold">
//                 Anggota Terdaftar Bulan Ini
//             </div>
//             <div class="card-body p-0">
//                 <ul class="list-group list-group-flush">';
//     foreach ($anggotaBaru as $anggota) {
//         $html .= "<li class='list-group-item d-flex justify-content-between align-items-center'>
//                     {$anggota->nama}
//                     <span class='badge bg-primary'>{$anggota->tanggal_daftar->format('d M Y')}</span>
//                   </li>";
//     }
//     $html .= '      </ul>
//             </div>
//         </div>

//     </div>
// </body>
// </html>';

//     return $html;
// });
;