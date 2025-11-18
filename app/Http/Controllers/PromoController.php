<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('petugas.promos.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('petugas.promos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required',
            'discount' => 'required|numeric',
            'type' => 'required|in:percent,rupiah',

        ], [
            'promo_code.required' => 'Kode promo harus diisi',
            'discount.required' => 'Diskon harus diisi',
            'discount.numeric' => 'Diskon harus berupa angka',
            'discount.min' => 'Diskon minimal 1',
            'type.required' => 'Tipe harus diisi',

        ]);

        if ($request->type == 'percent' && $request->discount > 100) {
            return redirect()->back()->with('failed', 'Diskon persen maksimal adalah 100%');
        }
        if ($request->type == 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->with('failed', 'Diskon rupiah minimal 1000');
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('petugas.promos.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('failed', 'gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('petugas.promos.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo, $id)
    {
        $request->validate([
            'promo_code' => 'required',
            'discount' => 'required|numeric',
            'type' => 'required|in:percent,rupiah',

        ], [
            'promo_code.required' => 'Kode promo harus diisi',
            'discount.required' => 'Diskon harus diisi',
            'discount.numeric' => 'Diskon harus berupa angka',
            'type.required' => 'Tipe harus diisi',

        ]);

        if ($request->type == 'percent' && $request->discount > 100) {
            return redirect()->back()->with('failed', 'Diskon persen maksimal adalah 100%');
        }
        if ($request->type == 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->with('failed', 'Diskon rupiah minimal 1000');
        }

        $updateData = Promo::where("id", $id)->update([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('petugas.promos.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('failed', 'gagal silahkan coba lagi');
        }
    }

    public function patch($id)
    {
        $promo = Promo::find($id);
        if ($promo->actived == 1) {
            $promo->actived = 0;
        } else {
            $promo->actived = 1;
        }
        $promo->save();
        return redirect()->route('petugas.promos.index')->with('success', 'Status promo berhasil diubah!');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promo = Promo::find($id)->delete();
        if ($promo) {
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus , yang berada di deleted_at di phpmyadmin
        // nya ada isi tanggal, hanya filter tetep gunakan get() /first() untuk ambilnya
        $promos = Promo::onlyTrashed()->get();
        return view('petugas.promos.trash', compact('promos'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        // restore() mengembalikan data
        $promo->restore();
        return redirect()->route('petugas.promos.index')->with('success', 'Data berhasil dipulihkan');
    }
    public function deletePermanent($id)
    {
        $promo = Promo::where('id', $id)->forceDelete();
        // forceDelete() Menghapus selamanya
        return redirect()->route('petugas.promos.trash')->with('success', 'Data berhasil dihapus selamanya');
    }

    public function export()
    {
        return Excel::download(new PromoExport, 'promo.xlsx');
    }

    public function dataForDatatables()
    {
        $promo = Promo::query()->get();
        return DataTables::of($promo)->addIndexColumn()
            ->addColumn('discount', function ($data) {
                if ($data['type'] == 'percent') {
                    return '<span> ' . $data->discount . '%</span>';
                } else {
                    return '<span>Rp. ' . number_format($data->discount, 0, ',', '.') . '</span>';
                }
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
                $btnEdit = '<a href="' . route('petugas.promos.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
                $btnDelete = '<form action="' . route('petugas.promos.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';
                $btnNonAktif = '';
                if ($data->actived == 1) {
                    $btnNonAktif = '<form action="' . route('petugas.promos.patch', $data['id']) . '" method="POST">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning ms-2">Non-Aktif</button>
                        </form>';
                }
                return '<div class="d-flex justify-content-center flex-wrap gap-2">' . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
            })
            //rawColumns([]) : Mendaftarkan coloumn yang dibuat di addColumn
            ->rawColumns(['discount', 'activedBadge', 'buttons'])
            ->make(true); //Mengubah query menjadi JSON (fomat yang bisa di baca datatables)
    }
}
