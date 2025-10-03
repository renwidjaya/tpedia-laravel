@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;
    $configData = Helper::appClasses();
@endphp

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
            <h5 class="mb-0">Detail Data Kerusakan</h5>
        </div>

        <div class="card-body">
            <form>
                <div class="mb-3">
                    <label class="form-label">Kerusakan</label>
                    <input type="text" value="{{ $trouble->kerusakan }}" disabled class="form-control" name="kerusakan"
                        placeholder="Masukkan kerusakan" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Trucktive</label>
                    <input value="{{ $trouble->tructive }}" disabled type="text" class="form-control" name="tructive"
                        placeholder="Masukkan Trucktive" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Sistem Operasi</label>
                    <input value="{{ $trouble->sistem_operasi }}" disabled type="text" class="form-control"
                        name="sistem_operasi" placeholder="Masukkan sistem operasi" />
                </div>
            </form>

            <div class="card mt-5">
                <h5 class="card-header">Daftar Kerusakan</h5>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Langkah Periksa</th>
                                <th>Hasil</th>
                                <th>Diagnosa</th>
                                <th>Langkah Perbaikan </th>
                                <th>Status</th>
                                <th>Gambar / Video</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($trouble->langkah_periksa as $langkahperiksa)
                                <tr>
                                    <td>{{ $langkahperiksa->langkah_periksa }} </td>
                                    <td>{{ $langkahperiksa->hasil }} </td>
                                    <td>{{ $langkahperiksa->diagnosa }} </td>
                                    <td>{{ $langkahperiksa->langkah_perbaikan }} </td>
                                    <td>{{ $langkahperiksa->status }} </td>
                                    <td>
                                        @if ($langkahperiksa->dokumen_periksa->isNotEmpty())
                                            @foreach ($langkahperiksa->dokumen_periksa as $dokumen)
                                                @php
                                                    $filePath = Storage::url($dokumen->file_dokumen);
                                                @endphp
                                                @if (Str::endsWith($dokumen->file_dokumen, ['.jpg', '.jpeg', '.png']))
                                                    <img src="{{ $filePath }}" alt="Gambar" style="max-width: 150px; margin: 5px;">
                                                @elseif (Str::endsWith($dokumen->file_dokumen, ['.mp4']))
                                                    <video controls style="max-width: 200px; margin: 5px;">
                                                        <source src="{{ $filePath }}" type="video/mp4">
                                                        Browser tidak support video
                                                    </video>
                                                @endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Tombol Edit --}}
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#idLangkahPeriksa"
                                            data-trouble='@json($langkahperiksa)' onclick="editData(this)">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>
                                        <br /><br />
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.langkahPeriksa.destroy', $langkahperiksa->id_langkah_periksa) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                
                            @endforeach
                            @if ($trouble->langkah_periksa->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- add langkah periksa --}}
    <div class="card mt-5">
        <div class="card-body">

            <button id="add-form" class="btn text-white font-bold mb-5" style="background-color: #fb775b;" type="button">
                Tambah Langkah Periksa
            </button>

            <form method="POST" action="{{ route('admin.langkahPeriksa.store', $trouble->id_trouble) }}" enctype="multipart/form-data">
                <div id="form-wrapper">
                    @csrf
                    <div id="form-wrapper">
                        <div class="form-set mb-4 border p-3 rounded position-relative">
                            <div class="mb-3">
                                <label class="form-label">Langkah Periksa</label>
                                <input type="text" class="form-control" name="langkah[0][langkah_periksa]"
                                    placeholder="Masukkan Langkah Periksa" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hasil</label>
                                <input type="text" class="form-control" name="langkah[0][hasil]"
                                    placeholder="Masukkan Hasil" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diagnosa</label>
                                <input type="text" class="form-control" name="langkah[0][diagnosa]"
                                    placeholder="Masukkan Diagnosa" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">langkah Perbaikan</label>
                                <input type="text" class="form-control" name="langkah[0][langkah_perbaikan]"
                                    placeholder="Masukkan langkah Perbaikan" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="langkah[0][status]" required>
                                    <option value="YA">YA</option>
                                    <option value="TIDAK">TIDAK</option>
                                    {{-- Tambahkan role lain sesuai kebutuhan --}}
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="formFile" class="form-label">Upload Video / Gambar</label>
                                <input class="form-control" type="file" id="dokumen" name="langkah[0][dokumen][]" multiple />
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-form mt-4 w-100">Hapus Form</button>
                        </div>
                    </div>
                </div>
                <button class="btn btn-success mt-3" type="submit">Submit</button>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="idLangkahPeriksa" tabindex="-1" aria-labelledby="editTroubleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editForm" enctype="multipart/form-data" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editTroubleLabel">Edit Langkah Periksa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_langkah_periksa" name="id_langkah_periksa">
                        <div class="form-set mb-4 border p-3 rounded position-relative">
                            <div class="mb-3">
                                <label class="form-label">Langkah Periksa</label>
                                <input type="text" class="form-control" id="langkah_periksa"  name="langkah_periksa"
                                    placeholder="Masukkan Langkah Periksa" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hasil</label>
                                <input type="text" class="form-control" id="hasil" name="hasil"
                                    placeholder="Masukkan Hasil" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diagnosa</label>
                                <input type="text" class="form-control" id="diagnosa" name="diagnosa"
                                    placeholder="Masukkan Diagnosa" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">langkah Perbaikan</label>
                                <input type="text" class="form-control" id="langkah_perbaikan" name="langkah_perbaikan"
                                    placeholder="Masukkan langkah Perbaikan" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="YA">YA</option>
                                    <option value="TIDAK">TIDAK</option>
                                    {{-- Tambahkan role lain sesuai kebutuhan --}}
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="formFile" class="form-label">Upload Video / Gambar</label>
                                <input class="form-control" type="file" id="dokumen" name="dokumen[]" multiple />
                            </div>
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
        const updateRouteBase = "{{ url('admin/master/langkah-periksa-detail') }}";

        function editData(button) {
            const data = JSON.parse(button.getAttribute('data-trouble'));

            document.getElementById('id_langkah_periksa').value = data.id_langkah_periksa ?? '';
            document.getElementById('langkah_periksa').value = data.langkah_periksa ?? '';
            document.getElementById('hasil').value = data.hasil ?? '';
            document.getElementById('diagnosa').value = data.diagnosa ?? '';
            document.getElementById('langkah_perbaikan').value = data.langkah_perbaikan ?? '';
            document.getElementById('status').value = data.status ?? '';

            // Kosongkan input file karena tidak bisa diisi dari JavaScript
            document.getElementById('dokumen').value = '';

            // Set action form
            document.getElementById('editForm').action = `${updateRouteBase}/${data.id_langkah_periksa}`;

            // Tampilkan dokumen sebelumnya (pastikan data.dokumen adalah array of dokumen)
            const previewContainer = document.getElementById('dokumen-preview');
            previewContainer.innerHTML = ''; // kosongkan dulu

            if (Array.isArray(data.dokumen)) {
                data.dokumen.forEach(dok => {
                    const ext = dok.file_dokumen.split('.').pop().toLowerCase();
                    const isVideo = ['mp4'].includes(ext);
                    const isImage = ['jpg', 'jpeg', 'png'].includes(ext);

                    let previewHTML = '';

                    if (isImage) {
                        previewHTML = `<img src="/storage/${dok.file_dokumen}" alt="dokumen" width="100" class="img-thumbnail" />`;
                    } else if (isVideo) {
                        previewHTML = `<video width="150" controls><source src="/storage/${dok.file_dokumen}" type="video/mp4"></video>`;
                    }

                    // Tambahkan tombol hapus jika dibutuhkan (AJAX atau form bisa ditambahkan)
                    previewContainer.innerHTML += `
                        <div class="position-relative">
                            ${previewHTML}
                            <form action="/admin/master/hapus-dokumen/${dok.id}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger position-absolute top-0 end-0">×</button>
                            </form>
                        </div>
                    `;
                });
            }
        }
    
        let index = 1;

        function createFormSet(idx) {
            const div = document.createElement('div');
            div.classList.add('form-set', 'mb-4', 'border', 'p-3', 'rounded', 'position-relative');
            div.innerHTML = `
            <div class="mb-3">
                <label class="form-label">Langkah Periksa</label>
                <input type="text" class="form-control" name="langkah[${idx}][langkah_periksa]" placeholder="Masukkan Langkah Periksa" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Hasil</label>
                <input type="text" class="form-control" name="langkah[${idx}][hasil]" placeholder="Masukkan Hasil" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Diagnosa</label>
                <input type="text" class="form-control" name="langkah[${idx}][diagnosa]" placeholder="Masukkan Diagnosa" required />
            </div>
            <div class="mb-3">
                <label class="form-label">langkah Perbaikan</label>
                <input type="text" class="form-control" name="langkah[${idx}][langkah_perbaikan]"
                    placeholder="Masukkan langkah Perbaikan" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-control" name="langkah[${idx}][status]" required>
                 <option value="YA">YA</option>
                 <option value="TIDAK">TIDAK</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="formFile" class="form-label">Upload Video / Gambar</label>
                <input class="form-control" type="file" id="dokumen" name="langkah[${idx}][dokumen][]" multiple />
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-form mt-4 w-100">Hapus Form</button>`;
            return div;
        }

        document.getElementById('add-form').addEventListener('click', function() {
            const wrapper = document.getElementById('form-wrapper');
            const newFormSet = createFormSet(index++);
            wrapper.appendChild(newFormSet);
        });

        document.getElementById('form-wrapper').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-form')) {
                e.target.closest('.form-set').remove();
            }
        });
    </script>
@endsection
