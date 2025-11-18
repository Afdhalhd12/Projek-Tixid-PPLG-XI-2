@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('petugas.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if(Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    {{-- Mengambil data $Var['field'] --}}
                    <td>{{ $item['promo_code'] }}</td>
                    <td>
                        @if ($item['type'] == 'percent')
                            {{ $item['discount'] }}%
                        @else
                            Rp. {{ number_format($item['discount'], 0, ',', '.') }}
                        @endif
                    </td>
                    @if ($item['actived'] == 1)
                        <td><span class="badge badge-success">Aktif</span></td>
                    @else
                        <td><span class="badge badge-info">Non-Aktif</span></td>
                    @endif

                    <td class="d-flex align-items-center">
                        <form action="{{ route('petugas.promos.restore', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>

                        <form action="{{ route('petugas.promos.delete_permanent', $item['id']) }}" method="POST"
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
