<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //all() mengambil semua data di model cinema/table cinemas
        $cinemas = Cinema::all();
        //mengirim data ke blade => compact('nama variable')
        return view('admin.cinemas.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinemas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('failed', 'gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    //mengambil ($id) : ngambil data dari id routenya
    //find($id) : mencari data cinema yang idnya sesuai dengan isi $id
    {
        $cinema = Cinema::find($id);
        return view('admin.cinemas.edit', compact('cinema'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama bioskop harus diisi',
            'name.min' => 'Nama bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi bioskop harus diisi',
            'location.min' => 'Lokasi bioskop harus diisi minimal 10 karakter'
        ]);
        //kirim data
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        //perpindahan halaman
        //where('id', $id) : mencari data cinema yang id nya sesuai dengan isi id
        if ($updateData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data');
        } else
            return redirect()->back()->with('failed', 'Gagal menambahkan data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cinema = Cinema::findOrFail($id);
        $scheduleExists = Schedule::where('cinema_id', $cinema->id)->exists();

        if($scheduleExists){
            return redirect()->back()->with('failed', 'Cinema masih memiliki jadwal tayangan');
        }

        $cinema->delete();
        if($cinema){
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } else{
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }

    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus , yang berada di deleted_at di phpmyadmin
        // nya ada isi tanggal, hanya filter tetep gunakan get() /first() untuk ambilnya
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinemas.trash', compact('cinemas'));
    }

       public function restore($id){
        $cinema = Cinema::onlyTrashed()->find($id);
        // restore() mengembalikan data
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Data berhasil dipulihkan');
    }
    public function deletePermanent($id){
        $cinema = Cinema::where('id' , $id)->forceDelete();
        // forceDelete() Menghapus selamanya
        return redirect()->route('admin.cinemas.trash')->with('success', 'Data berhasil dihapus selamanya');
    }


    public function export()
    {
        return Excel::download(new CinemaExport, 'cinemas.xlsx');
    }

    public function dataForDatatables(){
        $cinema = Cinema::query();
          return DataTables::of($cinema)->addIndexColumn()->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('admin.cinemas.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
                $btnDelete = '<form action="' . route('admin.cinemas.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnDelete .'</div>';
            })
            ->rawColumns(['buttons'])
            ->make(true); //Mengubah query menjadi JSON (fomat yang bisa di baca datatables)
        }

        public function listCinema(){
            $cinemas = Cinema::all();
            return view('schedule.cinemas', compact('cinemas'));
        }

        public function cinemaSchedules($cinema_id){
            //whereHaas ('namarelasi', function($q) {...} : argumen 1 (nama relasi) wajib, argumen 2 ( func untuk filter pada relasi) optional)
            $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q){
                $q->where('actived', 1);
            })->get();
            $r = $schedules[0]['cinema']['location'] ?? "";
            if($r){
                 return view('schedule.cinema-schedule', compact('schedules'));
            }else{
                return redirect()->back()->with('failed', 'Tidak ada film yang terjadwal');
            }

        }
    }

