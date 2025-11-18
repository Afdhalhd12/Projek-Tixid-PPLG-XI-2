<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        //with() : mengambil data tidak hanya idnya saja
        //isi nama with diambil dari nama fungsi relasi model dari belongsTo
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('petugas.schedules.index', compact('cinemas', 'movies', 'schedules'));
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            //validasi item array (.) validasi index ke berapapun (*)
            //kalau bintang nya diganti 0 dia bakal nge validasi yang 1 doang gitu dhall
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'bioskop harus dipilih',
            'movie_id.required' => 'film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        //Pengecekan data berdasarkan cinema_id lalu amnil hours nya
        //value('hous') : hanya mengambil hours, ga perlu data lain
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        //jika data belum ada $hours akan NULL, agar tetep array gunakan ternary
        //jika $hours ada isi nya ambil, kalau Null buat array kosong
        $hoursBefore = $hours ?? [];
        //gabungkan hours sebelumnya dengan yang baru ditambahkan
        $mergeHours = array_merge($hoursBefore, $request->hours);
        //hilangkan jam yang duplikat, gunakan array ini untuk database
        $newHours = array_unique($mergeHours);
        //updateOrCreate() : Jika cinema_id dan movie_id uda ada di schedule (UPDATE data price dan hours) kalau gaada (CREATE semua)

        $createData = Schedule::updateOrCreate([
            //Mencari data
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            //Update ini
            'price' => $request->price,
            'hours' => $newHours
        ]);
        if ($createData) {
            return redirect()->route('petugas.schedules.index')->with('success', 'Berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('petugas.schedules.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours)
        ]);
        if ($updateData) {
            return redirect()->route('petugas.schedules.index')->with('success', 'Data berhasil di perbarui');
        } else {
            return redirect()->back()->with('error', 'Data gagal diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = Schedule::where('id', $id)->delete();
        if ($schedule) {
            return redirect()->route('petugas.schedules.index')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus , yang berada di deleted_at di phpmyadmin
        // nya ada isi tanggal, hanya filter tetep gunakan get() /first() untuk ambilnya
        $schedules = Schedule::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('petugas.schedules.trash', compact('schedules'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // restore() mengembalikan data
        $schedule->restore();
        return redirect()->route('petugas.schedules.index')->with('success', 'Data berhasil dipulihkan');
    }
    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // forceDelete() Menghapus selamanya
        $schedule->forceDelete();
        return redirect()->route('petugas.schedules.index')->with('success', 'Data berhasil dihapus selamanya');
    }

    public function export()
    {
        return Excel::download(new ScheduleExport, 'schedule.xlsx');
    }

    public function dataForDatatables()
    {
        $schedule = Schedule::with(['movie', 'cinema'])->get();

        return DataTables::of($schedule)
            ->addIndexColumn() //memberikan nomor 1,2,3 di column table
            //addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
            ->addColumn('movieTitle', function ($data) {
                return $data->movie->title;
            })
            ->addColumn('cinemaTitle', function ($data) {
                return $data->cinema->name;
            })
            ->addColumn('price', function ($data) {
                return '<span>Rp. ' . number_format($data->price, 0, ',', '.') . '</span>';
            })
            ->addColumn('hours', function ($data) {
                $list = '';

                foreach ($data->hours as $hour) {
                    $list .= '<li class="ms-4">' . $hour . '</li>';
                }

                return $list;
            })

            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('petugas.schedules.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
                $btnDelete = '<form action="' . route('petugas.schedules.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center flex-wrap gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            //rawColumns([]) : Mendaftarkan coloumn yang dibuat di addColumn
            ->rawColumns(['movieTitle', 'cinemaTitle', 'price', 'hours', 'buttons'])
            ->make(true);
    }
}
