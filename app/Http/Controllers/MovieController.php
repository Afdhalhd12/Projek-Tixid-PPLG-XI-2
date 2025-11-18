<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\MovieExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function home()
    {
        //format pencarian data : where('column/attribut', 'operator` 'value')
        //jika operator ==/= operator bisa tidak ditulis
        //operator yang digunakan : < kurang dari | > lebih dari | <> tidak sama dengan | <= kurang dari sama dengan | >= lebih dari sama dengan
        //format mengurutkan data : orderBy('column', 'ASC/DESC')->DESC z-a/9-0, ASC a-z/0-9
        //get() : mengambil seluruh data hssil filter
        //first() : mengambil 1 data dari hasil filter
        //lmit(n) : membatasi data yang diambil, n = jumlah data yang diambil
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        //ambil data dari input name ="search_movie"
        $title = $request->search_movie;
        //Kalau search_movie ngga kosong, cari data
        if ($title != "") {
            //operator like : mencari data yang mirip/mengandung kata tertentu
            // % digunakan untuk mengaktifkan like
            // %kata : mencari kata belakang
            // kata% : mencari kata depan
            // %kata% : mencari kata depan, tengah, belakang
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {

            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index', compact('movies'));
    }

    public function movieSchedules($movie_id, request $request)
    {
        //request $request : Mengambil data dari form atau href=?
        //pake [] dikarenakan pake nya - jadi harus pake []
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            //karena mau mengambil berdasarkan price yang ada di scheduole, maka sorting (orderBy) disimpan di relasi with schedule
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($sortPrice) {
                //$q : mewakilkan model schedule
                // 'schedule' : function ($q) {....} : melakukan filter/menjalankan eloquent didalam relasi
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        } else {
            //mengambil relasi dalam relasi
            //relasi cinema ada di schedule -> schedules.cinema (.)
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }

        // $searchCinema = $request['search-cinema'];
        // // if($searchCinema){
        //     //whereHas('namarelasi) : mengambil data utama hanya jika memiliki relasi ini
        //     //whereHas('namaerelasi', function($q) {....})  : mengambil data utama hanya jika memiliki relasi ini dan data pada relasinya memiliki kriteria tertentu
        //     $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->whereHas('schedules', function($q) use($searchCinema){
        //         // Ambil data movie yang memiliki data schedules dan data schedules bagian cinema_id nya sesuai dengan $searchCinema
        //         //'cinema_id' yang dimkasud disini cinema_id yang dimiliki model Schedule, karena $q mewakili model Schedule
        //         $q->where('cinema_id', $searchCinema);
        //     })->first();
        // }

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC') {
            //ambil collection, collection : hasil dari get(), first, all
            //$movie->schedules mengacu ke data relasi schedules
            //sortBy : mengurutkan collection, orderBy : mengurutkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function ($schedule) {
                return $schedule->cinema->name; //mengurutkan berdasarkan name dari relasi cinema, data yang dikembalikan yang sudah diurutkan ASC dari name di cinema
            })->values();
        } elseif ($sortAlfabet == 'DESC') {
            //kalau sortAlfabet bukan ASC, berarti DESC, gunakan sortByDesc
            $movie->schedules = $movie->schedules->sortByDesc(function ($schedule) {
                return $schedule->cinema->name;
            })->values();
            // values() : ambil ulang data dari collection
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }


        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        //first() : Karena 1 data film, diambil satu
        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            //mimes=> jenis file yang boleh di upload
            'poster' => 'required|mimes:jpg,png,jpeg,webp,svg,',
            'description' => 'required|min:10'

        ], [
            'title.required' => 'Judul film harus diisi',
            'director.required' => 'Nama sutradara harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.required' => 'Poster film harus diisi',
            'poster.mimes' => 'Poster film harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter'
        ]);
        //$request->file('name_input') : ambil file yang diperlukan
        $gambar = $request->file('poster');
        //buat nama baru, nama acak untuk membedakan tiap file, akan menjadi : abcde-poster.jpg
        //getClientOriginalExtension() : ambil extensi file
        $namaGambar = Str::random(5) . "-Poster." . $gambar->getClientOriginalExtension();
        //StoreAs() => menyimpan file, format storeAs('namaFolder',' namafile', 'visibility)
        //hasil storeAs() berupa alamat file, visibility : public/private
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'director' => $request->director,
            'genre' => $request->genre,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'gagal menambahkan data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movies.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            //mimes=> jenis file yang boleh di upload
            'poster' => 'mimes:jpg,png,jpeg,webp,svg,',
            'description' => 'required|min:10'

        ], [
            'title.required' => 'Judul film harus diisi',
            'director.required' => 'Nama sutradara harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.mimes' => 'Poster film harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter'
        ]);
        //data sebellumnya
        $movie = Movie::find($id);
        // jika ada file poster baru
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            //file_exist() : cek apakah file nya ada di storage/app/public/poster/nama.jpg
            if (file_exists($fileSebelumnya)) {
                //unlink() : hapus
                unlink($fileSebelumnya);
            }
            //$request->file('name_input') : ambil file yang diperlukan
            $gambar = $request->file('poster');
            //buat nama baru, nama acak untuk membedakan tiap file, akan menjadi : abcde-poster.jpg
            //getClientOriginalExtensio n() : ambil extensi file
            $namaGambar = Str::random(5) . "-Poster." . $gambar->getClientOriginalExtension();
            //StoreAs() => menyimpan file, format storeAs('namaFolder',' namafile', 'visibility)
            //hasil storeAs() berupa alamat file, visibility : public/private
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'director' => $request->director,
            'genre' => $request->genre,
            'age_rating' => $request->age_rating,
            //?? ternary : (if, jika ada yang ambil) ?? (else, jika gaada amnil yang di else)
            // kalau $path ada file baru, ambil. kalau gaada ambil yang ada di data movie sebelumnya
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengupdate data');
        } else {
            return redirect()->back()->with('error', 'gagal menambahkan data');
        }
    }

    public function patch($id)
    {

        $movie = Movie::findOrFail($id);

        $movie->actived = $movie->actived == 1 ? 0 : 1;
        $movie->save();
        if ($movie->actived == 1) {
            return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil di aktifkan');
        } else {
            return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil di non-aktifkan');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);

        // Cek apakah film punya jadwal
        $scheduleExists = Schedule::where('movie_id', $movie->id)->exists();

        if ($scheduleExists) {
            return redirect()->back()->with('failed', 'Film masih memiliki jadwal, tidak bisa dihapus.');
        }

        $movie->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus , yang berada di deleted_at di phpmyadmin
        // nya ada isi tanggal, hanya filter tetep gunakan get() /first() untuk ambilnya
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movies.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        // restore() mengembalikan data
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Data berhasil dipulihkan');
    }
    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
        //file_exist() : cek apakah file nya ada di storage/app/public/poster/nama.jpg
        if (file_exists($fileSebelumnya)) {
            //unlink() : hapus
            unlink($fileSebelumnya);
        }
        // forceDelete() Menghapus selamanya
        $movie->forceDelete();
        return redirect()->route('admin.movies.trash')->with('success', 'Data berhasil dihapus selamanya');
    }

    public function export()
    {
        return Excel::download(new MovieExport, 'movies.xlsx');
    }

    public function dataForDatatables()
    {
        //siapkan query eloquent dari model movie
        $movie = Movie::query()->get();
        // DataTables::of($movies) : menyiapkan data untuk datatables, data diambil dari $movie
        return DataTables::of($movie)
            ->addIndexColumn() //memberikan nomor 1,2,3 di column table
            //addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
            ->addColumn('imgPoster', function ($data) {
                $urlImage = asset('storage') . "/" . $data['poster'];
                //Menambahkan data baru bernama imgPoster dengan hasil tag img yang link nya udah nyambung ke storage. "' untuk konten ke variable
                return '<img src="' . $urlImage . '" style="width:130px;">';
            })
            ->addColumn('activedBadge', function ($data) {
                //membuat data activedBadge yang akan mengembalikan badge warnaa sesuai Status
                if ($data->actived == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-secondary">Non-Aktif</span>';
                }
            })
            ->addColumn('buttons', function ($data) {
                $jsonData = e( json_encode($data));
                $btnDetail =  '<button class="btn btn-secondary ms-2" onclick="showModal(' . $jsonData . ')">Detail</button>';
                $btnEdit = '<a href="' . route('admin.movies.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
                $btnDelete = '<form action="' . route('admin.movies.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';
                $btnNonAktif = '';
                if($data->actived == 1){
                    $btnNonAktif = '<form action="' . route('admin.movies.patch', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('PATCH') .
                    '<button type="submit" class="btn btn-warning ms-2">Non-Aktif</button>
                        </form>';
                }
                return '<div class="d-flex justify-content-center flex-wrap gap-2">'. $btnDetail  . $btnEdit . $btnDelete . $btnNonAktif .'</div>';
            })
            //rawColumns([]) : Mendaftarkan coloumn yang dibuat di addColumn
            ->rawColumns(['imgPoster', 'activedBadge', 'buttons'])
            ->make(true); //Mengubah query menjadi JSON (fomat yang bisa di baca datatables)
    }

    public function dataChart(){
        $movieActive = Movie::where('actived',1)->count();
        $movieNonActive = Movie::where('actived',0)->count();

        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
