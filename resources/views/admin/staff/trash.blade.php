@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if(Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi Bioskop</th>
                <th>Aksi</th>
            </tr>
            @foreach ($users as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    {{-- Mengambil data $Var['field'] --}}
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    @if ($item->role == 'staff')
                    <td><small class="badge badge-success">{{$item['role']}}</small></td>
                    @else
                    <td><small class="badge badge-info">{{$item['role']}}</small></td>
                    @endif
                    <td class="d-flex align-items-center">
                        <form action="{{ route('admin.staff.restore', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>

                        <form action="{{ route('admin.staff.delete_permanent', $item['id']) }}" method="POST"
                            class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus selamanya</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
