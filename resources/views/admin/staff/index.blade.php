@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger mb-3 mt-3">
                {{ Session::get('failed') }}
            </div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staff.trash') }}" class="btn btn-info me-2">Data Sampah</a>
            <a href="{{ route('admin.staff.export') }}" class="btn btn-primary me-2">Export Data</a>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success mb-3 mt-3">
                {{ Session::get('success') }}
            </div>
        @endif
        <h2>Data pengguna Admin & Staff</h2>
        <table class="table table-responsive table-bordered mt-3" id="staffTable">
            <thead>
                <tr>
                <th></th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function(){
        $('#staffTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.staff.datatables') }}",
            columns: [
                 {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name', orderable: true, searchable: true},
                    {data: 'email', name: 'email', orderable: true, searchable: true},
                    {data: 'role', name: 'role', orderable: true, searchable: true},
                    {data: 'buttons', name: 'buttons', orderable: false, searchable: false}
            ]
        })
    });
</script>
@endpush
