@extends('templates.app')
@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success mb-3 mt-3">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger mb-3 mt-3">
                {{ Session::get('failed') }}
            </div>
        @endif
        <div class="d-flex justify-content-between">
            <div class="d-flex justify-content-end">
                <h5 class="mt-3">Data Film</h5>
            </div>
            <div>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-info me-2">Data Sampah</a>
            <a href="{{ route('admin.movies.export') }}" class="btn btn-primary mt-1">Export Data</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success mt-1">Tambah Data</a>
            </div>
        </div>
        <table class="table table-bordered mt-2" id="movieTable">
            <thead>
                <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>

            </tbody>
        </table>

        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


{{-- mengisi stack --}}
@push('script')
    <script>
        $(function(){
            $('#movieTable').DataTable({
                //memberi tanda load pas lagi memperoses controller
                processing: true,
                //data yang disajikan di proses di controller (server side)
                serverSide: true,
                //route untuk menuju controller yang memproses DataTable
                ajax: "{{ route('admin.movies.datatables') }}",
                //menentukan urutan td
                columns: [
                    //{ data: namaDataAtauNamaColumn, name: namaDataAtauNamaColumn, orderable: TRUE/FALSE, searchable: TRUE/FALSE }
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'imgPoster', name: 'imgPoster', orderable: false, searchable: false},
                    {data: 'title', name: 'title', orderable: true, searchable: true},
                    {data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: true},
                    {data: 'buttons', name: 'buttons', orderable: false, searchable: false}
                    //kalau mau ditambah aksi order -> orderable: true, kalau ngga mau ada sort di data tersebut -> orderable : false

                ]
            })
        });
    </script>
    <script>
        function showModal(item) {
            // console.log(item);
            //mengambil immage dengan fungsi php
            //mengakses folder public dengan fungsi php asset, digabungkan dengan data yang diterima js (item)
            let image = "{{ asset('storage/') }}" + "/" + item.poster;
            //backtip (``) menyimpan string yang berbaris baris, ada enternya
            let content = `
        <img src="${image}" width="120" class="d-block mx-auto my-2">
        <ul>
            <li>Judul Film : ${item.title}</li>
            <li>Durasi Film : ${item.duration}</li>
            <li>Genre Film : ${item.genre}</li>
            <li>Sutradara Film : ${item.director}</li>
            <li>Usia minimal : <span class="badge badge-danger">${item.age_rating}+</span></li>
            <li>Sinopsis : ${item.description}</li>
        </ul>
        `;
            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector("#modalDetail");
            new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush
