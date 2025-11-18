<?php

use App\Http\Controllers\PromoController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

route::get('/', [MovieController::class, 'home'])->name('home');
route::get('/movies/all', [MovieController::class, 'homeAllMovie'])->name('home.movies.all');
//tidak memerlukan data
Route::get('/schedules/{movie_id}',  [MovieController::class, 'movieSchedules'])->name('schedules.detail');

//daftar bioskop
route::get('/cinemas/list', [CinemaController::class, 'listCinema'])->name('cinemas.list');
route::get('cinemas/{cinema_id}/schedules', [CinemaController::class, 'cinemaSchedules'])->name('cinemas.schedules');

route::middleware('isUser')->group(function(){
    route::get('/schedules/{scheduleId}/hours/{hourId}/show-seats',[TicketController::class, 'showSeats'])->name('schedules.show-seats');
     route::prefix('/tickets')->name('tickets.')->group(function () {
        route::get('/', [TicketController::class, 'index'])->name('index');
        route::post('/', [TicketController::class, 'store'])->name('store');
        route::get('/{ticketId}/order', [TicketController::class, 'ticketOrder'])->name('order');
        route::post('/{ticketId}/barcode', [TicketController::class, 'createBarcode'])->name('barcode');
        route::get('/{ticketId}/payment', [TicketController::class, 'paymentPage'])->name('payment');
        route::patch('/{ticketId}/payment/proof', [TicketController::class, 'proofPayment'])->name('payment.proof');
        route::get('/{ticketId}', [TicketController::class, 'show'])->name('show');
        route::get('/{ticketId}/export/pdf', [TicketController::class,'exportPdf'])->name('export.pdf');
     });
});
//halaman pilih kursi


Route::get('/signup', function () {
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('isGuest');


//http method
//1. get : menampilkan halaman/mengambil data
//2. post : menambahkan data
//3. put : mengubah data
//4. delete : menghapus data

route::post('/signup', [UserController::class, 'store'])->name('signup.store')->middleware('isGuest');
route::post('/login', [UserController::class, 'login'])->name('login.auth')->middleware('isGuest');
route::get('/logout', [UserController::class, 'logout'])->name('logout');

//prefix : Awalam, semua route yang ada di group prefix tersebut akan diawali dengan /admin untuk url nya dan pemanggilan href nya akan diawali dengan (admin.) sesuai name
//prefix digunakan ketika path akan digunakan berkali-kali (dibeberapa route) untuk mempersingkat penulisannya pake prefix
//tanpa prefix
//route::get('/admin/dashboard'....)->name('admin.dashboard')
//route::get('/admin/cinemas'....)->name('admin.cinemas')
//dengan prefix
//route::prefix('/admin')->name('admin.')->group(function(){
//route::get('/dashboard'.....)->name('dashboard')
//route::get('/cinemas'.....)->name('cinemas')


route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    route::get('/tickets/chart', [TicketController::class, 'chartData'])->name('tickets.chart');
    route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    //cinemas
    route::prefix('/cinemas')->name('cinemas.')->group(function () {
        route::get('/', [CinemaController::class, 'index'])->name('index');
        route::get('/create', [CinemaController::class, 'create'])->name('create');
        route::post('/store', [CinemaController::class, 'store'])->name('store');
        //{id} : parameter placeholder, digunakan untuk mengirim data ke Controller
        //digunakan untuk mencari spesifikasi data
        //{id} : id, karena bagian uniknya (PK) ada di id
        route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
        route::get('/export', [CinemaController::class, 'export'])->name('export');
        route::get('/datatables', [CinemaController::class, 'dataForDatatables'])->name('datatables');


        route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        //mengubah jadi dikembalikan ke belum terhapus (bukan sampah)
        route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        //menghapus permanen dari db
        route::delete('/delete-permanent/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
    });

    //staff
    route::prefix('/staff')->name('staff.')->group(function () {
        route::get('/', [UserController::class, 'index'])->name('index');
        route::get('/create', [UserController::class, 'create'])->name('create');
        route::post('/store', [UserController::class, 'storeStaff'])->name('store');

        route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        route::get('/export', [UserController::class, 'export'])->name('export');
        route::get('/datatables', [UserController::class, 'dataForDatatables'])->name('datatables');
        route::get('/trash', [UserController::class, 'trash'])->name('trash');
        //mengubah jadi dikembalikan ke belum terhapus (bukan sampah)
        route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        //menghapus permanen dari db
        route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });
    route::prefix('/movies')->name('movies.')->group(function () {
        route::get('/chart', [MovieController::class, 'dataChart'])->name('chart');
        route::get('/', [MovieController::class, 'index'])->name('index');
        route::get('/create', [MovieController::class, 'create'])->name('create');
        route::post('/store', [MovieController::class, 'store'])->name('store');
        route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        route::patch('/patch/{id}', [MovieController::class, 'patch'])->name('patch');
        route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('delete');
        route::get('/export', [MovieController::class, 'export'])->name('export');
        route::get('/datatables', [MovieController::class, 'dataForDatatables'])->name('datatables');


        route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        //mengubah jadi dikembalikan ke belum terhapus (bukan sampah)
        route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        //menghapus permanen dari db
        route::delete('/delete-permanent/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');
    });
});

route::middleware('isStaff')->prefix('/petugas')->name('petugas.')->group(function () {
    route::prefix('/promos')->name('promos.')->group(function () {
        route::get('/', [PromoController::class, 'index'])->name('index');
        route::get('/create', [PromoController::class, 'create'])->name('create');
        route::post('/store', [PromoController::class, 'store'])->name('store');
        route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        route::patch('/patch/{id}', [PromoController::class, 'patch'])->name('patch');
        route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        route::get('/export', [PromoController::class, 'export'])->name('export');
        route::get('/datatables', [PromoController::class, 'dataForDatatables'])->name('datatables');
          route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        //mengubah jadi dikembalikan ke belum terhapus (bukan sampah)
        route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        //menghapus permanen dari db
        route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');
        //jadwal tayang
    });
    route::prefix('/schedules')->name('schedules.')->group(function () {
        route::get('/', [ScheduleController::class, 'index'])->name('index');
        route::post('/store', [ScheduleController::class, 'store'])->name('store');
        route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        //put = memungkin kan perubahan semua data, kalau patch hanya beberapa data\
        route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');

        //recyle bin
        //memunculkan data sampah
        route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        //mengubah jadi dikembalikan ke belum terhapus (bukan sampah)
        route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        //menghapus permanen dari db
        route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        route::get('/export', [ScheduleController::class, 'export'])->name('export');
        route::get('/datatables', [ScheduleController::class, 'dataForDatatables'])->name('datatables');

    });
});
