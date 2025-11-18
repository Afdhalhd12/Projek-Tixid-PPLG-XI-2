<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

use function Laravel\Prompts\password;

class UserController extends Controller
{
    public function store(Request $request)
    {
        //validasi  data yang dikirim dari form signup
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            //email:dns -> mengecek apakah email sudah terdaftar
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8',
        ], [
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            //name_input.validasi => 'pesan


        ]);

        //proses kirim data ke database
        //create() -> membuat data baru
        //`column` => $request->name_input
        $createUser = User::create([
            //.concat
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            //hash : enkripsi data agar tersimpan di db karakter acak, untuk menghidari kebocoran data password
            'password' => Hash::make($request->password),
            //role diisi langsung dengan user, agar tdk mengakses admin/staff
            'role' => 'user',
        ]);

        //menentukan perpindahan setelah data berhasil disimpan
        if ($createUser) {
            //redirect() memindahkan halaman, route() : memanggil nama route, with() : mengirimkan session data, biasanya untuk notifikasi
            return redirect()->route('login')->with('ok', 'Akun berhasil dibuat, silahkan masuk');
        } else {
            //back() : kembali ke halaman sebelumnya, dengan membawa data session
            return redirect()->back()->with('error', 'Gagal membuat akun, silahkan coba lagi');
        }
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name' => 'required|min:5',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ], [
            'name.required' => 'Nama lengkap tidak boleh kosong',
            'name.min' => 'Nama lengkap harus diisi minimal 5 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            //hash : enkripsi data agar tersimpan di db karakter acak, untuk menghidari kebocoran data password
            'password' => Hash::make($request->password),
            //role diisi langsung dengan staff
            'role' => 'staff',
        ]);

        if ($createData) {
            //redirect() memindahkan halaman, route() : memanggil nama route, with() : mengirimkan session data, biasanya untuk notifikasi
            return redirect()->route('admin.staff.index')->with('ok', 'Akun berhasil dibuat, silahkan masuk');
        } else {
            //back() : kembali ke halaman sebelumnya, dengan membawa data session
            return redirect()->back()->with('error', 'Gagal membuat akun, silahkan coba lagi');
        }
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);

        //mengambil data yang akan di cek kecocokannya : email-pw  username-pw
        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil dilakukan');
            } else if (Auth::user()->role == 'staff') {
                return redirect()->route('petugas.promos.index')->with('login', 'Login berhasil dilakukan');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!,');
            }
        }


        //Auth -> class authentication pada laravel yang menyimpan data session yang berhubungan dengan pengguna
        //attemp -> melakukan pengecekan data, jika sesuai maka data pengguna disimnpan pada session auth
        if (Auth::attempt($data)) {
            return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
        } else {
            return redirect()->back()->with('error', 'Gagal login! coba lagi');
        }
    }

    public function logout()
    {
        //menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout');
    }

    public function index()
    {
        //untuk mengambil bagian staff dan admin saja
        $users = User::whereIn('role', ['staff', 'admin'])->get();
        return view('admin.staff.index', compact('users'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function edit($id)
    //mengambil ($id) : ngambil data dari id routenya
    //find($id) : mencari data cinema yang idnya sesuai dengan isi $id
    {
        $user = User::find($id);
        return view('admin.staff.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:5',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8'
        ], [
            'name.required' => 'Nama lengkap tidak boleh kosong',
            'name.min' => 'Nama lengkap harus diisi minimal 5 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'email.email' => 'Format email tidak valid',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $updateData = User::where('id', $id)->update($data);

        if ($updateData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data');
        }
    }

    public function destroy($id)
    {
        $user = User::find($id)->delete();
        if ($user) {
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }
    }

    public function trash()
    {
        //onlyTrashed() : mengambil data yang sudah dihapus , yang berada di deleted_at di phpmyadmin
        // nya ada isi tanggal, hanya filter tetep gunakan get() /first() untuk ambilnya
        $users = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('users'));
    }

       public function restore($id){
        $user = User::onlyTrashed()->find($id);
        // restore() mengembalikan data
        $user->restore();
        return redirect()->route('admin.staff.index')->with('success', 'Data berhasil dipulihkan');
    }
    public function deletePermanent($id){
        $user = User::where('id' , $id)->forceDelete();
        // forceDelete() Menghapus selamanya
        return redirect()->route('admin.staff.index')->with('success', 'Data berhasil dihapus selamanya');
    }
    public function export()
    {
        return Excel::download(new UserExport, 'users.xlsx');
    }

    public function dataForDatatables(){
        $user = User::wherein('role',['admin', 'staff'])->get();
            return DataTables::of($user)
            ->addIndexColumn() //memberikan nomor 1,2,3 di column table
            //addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
            ->addColumn('role', function ($data) {
                //membuat data activedBadge yang akan mengembalikan badge warnaa sesuai Status
                if ($data->role == 'staff') {
                    return '<small class="badge badge-success">'. ucfirst($data->role). '</small>';
                } else {
                    return '<small class="badge badge-secondary">'. ucfirst($data->role). '</small>';
                }
            })
            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('admin.staff.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
                $btnDelete = '<form action="' . route('admin.staff.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';

                return '<div class="d-flex justify-content-center flex-wrap gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            //rawColumns([]) : Mendaftarkan coloumn yang dibuat di addColumn
            ->rawColumns(['buttons', 'role'])
            ->make(true);
    }
}
