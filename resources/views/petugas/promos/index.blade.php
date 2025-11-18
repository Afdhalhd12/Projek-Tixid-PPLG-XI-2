@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('login'))
            <div class="alert alert-success">
                {{ Session::get('login') }}, <b>Selamat Datang {{ Auth::user()->name }}</b>
            </div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('petugas.promos.trash') }}" class="btn btn-info me-2">Data Sampah</a>
            <a href="{{ route('petugas.promos.export') }}" class="btn btn-primary me-2">Export Data</a>
            <a href="{{ route('petugas.promos.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5>Data Promo</h5>
        @if (Session::get('success'))
            <div class="alert alert-success mb-3 mt-3">
                {{ Session::get('success') }}
            </div>
        @endif
        <table class="table table-responsive table-bordered mt-3" id="promosTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Promo</th>
                    <th>Total Potongan</th>
                    <th>Status</th>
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
        $('#promosTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('petugas.promos.datatables') }}",
            columns: [
                 {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'promo_code', name: 'promo_code', orderable: true, searchable: true},
                    {data: 'discount', name: 'discount', orderable: true, searchable: true},
                    {data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: true},
                    {data: 'buttons', name: 'buttons', orderable: false, searchable: false}
            ]
        })
    });
</script>
@endpush
