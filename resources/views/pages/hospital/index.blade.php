@extends('layouts.app')

@section('title', 'Data Rumah Sakit')

@section('content')
    <div class="d-flex flex-row justify-content-between align-items-end mb-3">
        <div>
            <p class="fs-3 mb-0 fw-semibold">Data Rumah Sakit</p>
            <p class="text-secondary">Memberikan informasi lengkap untuk mendukung layanan kesehatan terbaik.</p>
        </div>
        <a href="{{ route('hospitals.create') }}" class="btn btn-dark rounded-2 mb-3">Tambah Data</a>
    </div>
    <div class="card shadow p-4">
        <div class="table-responsive">
            <table class="table striped nowrap" id="hospitals-table" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let table;
        $(document).ready(function() {
            table = $('#hospitals-table').DataTable({
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: "{{ route('hospitals.index') }}",
                language: {
                    lengthMenu: "_MENU_ ",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: false,
                    },
                    {
                        data: 'address',
                        name: 'address',
                        orderable: false,
                    },
                    {
                        data: 'email',
                        name: 'email',
                        orderable: false,
                    },
                    {
                        data: 'phone',
                        name: 'phone',
                        orderable: false,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                drawCallback: function(settings) {
                    $('.sorting_asc').removeClass('sorting_asc');
                },
            });
        });

        function deleteData(id) {
            Swal.fire({
                title: "Delete Kategori?",
                text: "You will delete this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#212529",
                cancelButtonColor: "#ff3e1d",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        method: "DELETE",
                        url: "{{ route('hospitals.destroy', ':id') }}".replace(':id', id),
                        headers: {
                            'x-csrf-token': '{{ csrf_token() }}'
                        },
                        success: function(response) {

                            let message = response.message;

                            table.draw();

                            Swal.fire({
                                position: "top-end",
                                icon: "success",
                                title: message,
                                showConfirmButton: false,
                                timer: 1500,
                                toast: true,
                                position: 'top-end',
                            });
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    })
                }
            });
        }
    </script>
@endsection
