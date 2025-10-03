@php
    use Carbon\Carbon;
    $configData = Helper::appClasses();
@endphp

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/js/tables-datatables-basic.js'])
@endsection

@extends('layouts/layoutMaster')

@section('title', 'Master Kerusakan')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    {{-- Form Tambah Data --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tambah Data Kerusakan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.trouble.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Kerusakan</label>
                    <input type="text" class="form-control" name="kerusakan" placeholder="Masukkan kerusakan" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Trucktive</label>
                    <input type="text" class="form-control" name="tructive" placeholder="Masukkan Trucktive" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Sistem Operasi</label>
                    <input type="text" class="form-control" name="sistem_operasi"
                        placeholder="Masukkan sistem operasi" />
                </div>
                <button class="btn text-white font-bold" style="background-color: #fb775b ;" type="submit">Simpan</button>
            </form>
        </div>
    </div>

    <div class="card mt-5">
        <h5 class="card-header">Daftar Kerusakan</h5>
        <div class="card-datatable table-responsive pt-0">
            <table class="dt-multilingual table" id="dataTableKerusakan">
                <thead>
                    <tr>
                        <th>Trouble/Kerusakan/Gejala</th>
                        <th>Trucktive</th>
                        <th>Sistem Operasi</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="editTrouble" tabindex="-1" aria-labelledby="editTroubleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editTroubleLabel">Edit Data Kerusakan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_trouble_update" name="id_trouble">
                        <div class="mb-3">
                            <label class="form-label">Kerusakan</label>
                            <input type="text" class="form-control" name="kerusakan" id="kerusakan_update" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Trucktive</label>
                            <input type="text" class="form-control" name="tructive" id="tructive_update" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sistem Operasi</label>
                            <input type="text" class="form-control" name="sistem_operasi" id="sistem_operasi_update" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    <script>
        const updateRouteBase = "{{ url('admin/master/kerusakan') }}";

        function editData(button) {
            // Ambil data trouble dari atribut data-trouble
            const data = JSON.parse(button.getAttribute('data-trouble'));

            // Isi form modal dengan data yang sesuai
            document.getElementById('id_trouble_update').value = data.id_trouble ?? '';
            document.getElementById('kerusakan_update').value = data.kerusakan ?? '';
            document.getElementById('tructive_update').value = data.tructive ?? '';
            document.getElementById('sistem_operasi_update').value = data.sistem_operasi ?? '';

            // Set action form ke rute PUT dengan ID
            document.getElementById('editForm').action = `${updateRouteBase}/${data.id_trouble}`;
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = $('#dataTableKerusakan').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('datatable.kerusakan') }}",
                columns: [{
                        data: "kerusakan"
                    },
                    {
                        data: "tructive"
                    },
                    {
                        data: "sistem_operasi"
                    },
                    {
                        data: "created_at"
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const detailUrl = `/admin/master/kerusakan/${row.id_trouble}`;
                            const deleteUrl = `/admin/master/kerusakan/${row.id_trouble}`;
                            const troubleJson = JSON.stringify(row).replace(/'/g,
                                "&apos;"); // hindari konflik kutip

                            return `
                        <form action="${detailUrl}" method="GET" style="display:inline;">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </form>
                        <br /><br />
                        
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTrouble"
                            data-trouble='${troubleJson}' onclick="editData(this)">
                            <i class="fas fa-pencil-alt"></i>
                        </button>
                        <br /><br />
                        
                        <form action="${deleteUrl}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus data ini?')">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    `;
                        }
                    }
                ],
            });
        });
    </script>
@endsection
