@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
    <div class="d-flex flex-row justify-content-between align-items-end ">
        <div>
            <p class="fs-3 mb-0 fw-semibold">Data Pasien</p>
            <p class="text-secondary">Memberikan informasi lengkap untuk mendukung layanan kesehatan terbaik.</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-dark rounded-2 mb-3">Tambah Data</a>
    </div>
    <div class="mb-3">
        <label for="filter_hospital" class="form-label">Filter Rumah Sakit</label>
        <select id="filter_hospital" class="form-control" style="width: 300px;">
            <option value="">Semua Rumah Sakit</option>
            @foreach ($hospitals as $id => $name)
                <option value="{{ $id }}">{{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="card shadow p-4">
        <div class="table-responsive">
            <table class="table striped nowrap" id="patients-table" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                        <th>Rumah Sakit</th>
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
            table = $('#patients-table').DataTable({
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('patients.index') }}",
                    data: function(d) {
                        d.hospital_id = $('#filter_hospital').val();
                    }
                },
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
                        data: 'phone',
                        name: 'phone',
                        orderable: false,
                    },
                    {
                        data: 'hospital',
                        name: 'hospital',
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

        $('#filter_hospital').change(function() {
            table.ajax.reload();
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
                        url: "{{ route('patients.destroy', ':id') }}".replace(':id', id),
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
