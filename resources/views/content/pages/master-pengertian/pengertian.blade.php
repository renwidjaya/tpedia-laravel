@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;

@endphp

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/js/tables-datatables-basic.js'])
@endsection

@extends('layouts/layoutMaster')

@section('title', 'Master Pengertian')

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
            <h5 class="mb-0">Tambah Data Pengertian</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pengertian.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Kata</label>
                    <input type="text" class="form-control" name="kata" placeholder="Masukkan kata" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Pengertian</label>
                    <textarea class="form-control" name="deskripsi" rows="4" placeholder="Masukkan deskripsi..."></textarea>
                </div>
                <div class="mb-6">
                    <label for="formFile" class="form-label">Upload file pendukung</label>
                    <input class="form-control" type="file" id="dokumen" name="dokumen[]" multiple />
                </div>
                <button class="btn text-white font-bold" style="background-color: #fb775b ;" type="submit">Simpan</button>
            </form>
        </div>
    </div>

    <div class="card mt-5">
        <h5 class="card-header">Daftar Pengertian</h5>
        <div class="card-datatable table-responsive pt-0">
            <table class="dt-multilingual table" id="dataTablePengertian">
                <thead>
                    <tr>
                        <th>kata</th>
                        <th>Deskripsi</th>
                        <th>Dibuat</th>
                        <th>Gambar / Video</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="editPengertian" tabindex="-1" aria-labelledby="editPengertianLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editForm" method="POST" action="{{ url('pengertian-update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="id_pengertian_update" name="id_pengertian">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editPengertianLabel">Edit Data Pengertian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kata</label>
                            <input type="text" class="form-control" name="kata" id="kata_update" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pengertian</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi_update" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="dokumen" class="form-label">Upload File Pendukung</label>
                            <input class="form-control" type="file" id="dokumen" name="dokumen[]" multiple />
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
        const updateRouteBase = "{{ url('admin/master/pengertian-update') }}";

        function editPengertian(data) {
            document.getElementById('id_pengertian_update').value = data.id_pengertian;
            document.getElementById('kata_update').value = data.kata;
            document.getElementById('deskripsi_update').value = data.deskripsi ?? '';

            // Kosongkan input file karena tidak bisa diisi dari JavaScript
            document.getElementById('dokumen').value = '';

            const form = document.getElementById('editForm');
            form.action = `${updateRouteBase}/${data.id_pengertian}`;
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = $('#dataTablePengertian').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('datatable.pengertian') }}",
                columns: [{
                        data: "kata"
                    },
                    {
                        data: "deskripsi"
                    },
                    {
                        data: "created_at"
                    },
                    {
                        data: "media"
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const deleteUrl = `/admin/master/pengertian-destroy/${row.id_pengertian}`;
                            const pengertianJson = JSON.stringify(row).replace(/'/g,
                                "&apos;");

                            return `
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPengertian"
                                    onclick='editPengertian(${pengertianJson})'>
                                  <i class="fas fa-pencil-alt"></i>
                                </button>
                                <br /><br />
                                
                                <form action="${deleteUrl}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>`;
                        }
                    }
                ],
            });
        });
    </script>
@endsection
