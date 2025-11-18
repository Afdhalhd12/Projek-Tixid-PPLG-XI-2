@extends('templates.app')
@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-info me-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-primary me-2">Export Data</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        @if (Session::get('failed'))
            <div class="alert alert-danger mb-3 mt-3">
                {{ Session::get('failed') }}
            </div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success mb-3 mt-3">
                {{ Session::get('success') }}
            </div>
        @endif
        <table class="table table-responsive table-bordered mt-3" id="cinemaTable">
            <thead>
                <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>

            </tbody>

        </table>
    </div>
@endsection

@push('script')
<script>
        $(function(){
            $('#cinemaTable').DataTable({
                //memberi tanda load pas lagi memperoses controller
                processing: true,
                //data yang disajikan di proses di controller (server side)
                serverSide: true,
                //route untuk menuju controller yang memproses DataTable
                ajax: "{{ route('admin.cinemas.datatables') }}",
                //menentukan urutan td
                columns: [
                    //{ data: namaDataAtauNamaColumn, name: namaDataAtauNamaColumn, orderable: TRUE/FALSE, searchable: TRUE/FALSE }
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name', orderable: true, searchable: true},
                    {data: 'location', name: 'location', orderable: true, searchable: true},
                    {data: 'buttons', name: 'buttons', orderable: false, searchable: false}
                    //kalau mau ditambah aksi order -> orderable: true, kalau ngga mau ada sort di data tersebut -> orderable : false

                ]
            })
        });
    </script>
@endpush
