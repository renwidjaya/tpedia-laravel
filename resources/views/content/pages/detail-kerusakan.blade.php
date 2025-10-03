@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Storage;
    $configData = Helper::appClasses();
@endphp
@extends('layouts/layoutFront')

@section('title', 'TPEDIA')

@section('content')
<section class="section-py">
    <div class="container pt-12">
        <!-- Inventory -->
        <div class="card mb-6">
          <div class="card-header">
            <h5 class="card-title mb-0"><span><b>Trucktive :</b></span> {{ $trouble->tructive ?? '-' }}</h5>
            <h5 class="card-title mb-0"><span><b>Sistem Operasi :</b></span> {{ $trouble->sistem_operasi ?? '-' }}</h5>
            <h5 class="card-title mb-0"><span><b>Kerusakan / Gejala :</b></span> {{ $trouble->kerusakan ?? '-' }}</h5>
          </div>

          <div class="card-body">
            <div class="row">
              <!-- Navigation -->
              <div class="col-12 col-md-4 col-xl-5 col-xxl-4 mx-auto card-separator">
                <div class="d-flex justify-content-between flex-column mb-4 mb-md-0 pe-md-4">
                  <div class="nav-align-left">
                    <ul class="nav nav-pills flex-column w-100">
                      @foreach ($trouble->langkah_periksa ?? [] as $index => $item)
                        <li class="nav-item">
                          <button class="nav-link {{ $index === 0 ? 'active' : '' }}"
                                  data-bs-toggle="tab"
                                  data-bs-target="#tab-{{ $index }}"
                                  data-index="{{ $index }}">
                            <i class="menu-icon tf-icons ti ti-checkbox"></i>
                            <span>{{ $index + 1 }}. {{ Str::limit($item->langkah_periksa, 30) }}</span>
                          </button>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
              <!-- /Navigation -->

              <!-- Tab Content -->
              <div class="col-12 col-md-8 col-xl-7 col-xxl-8 pt-6 pt-md-0">
                <div class="tab-content p-0 ps-md-4">
                  @foreach ($trouble->langkah_periksa ?? [] as $index => $item)
                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="tab-{{ $index }}" role="tabpanel">
                      <h6 class="mb-3 text-body">{{ $item->langkah_periksa }}</h6>
                      <p><strong>Hasil:</strong> {{ $item->hasil }}</p>
                      
                      @foreach ($item->dokumen_periksa as $dokumen)
                        @php
                          $file = $dokumen->file_dokumen;
                          $extension = pathinfo($file, PATHINFO_EXTENSION);
                        @endphp

                        @if (in_array($extension, ['mp4', 'mov', 'avi']))
                          <div class="mb-3">
                            <video class="w-100" playsinline controls poster="{{ asset('storage/' . $dokumen->poster) }}">
                              <source src="{{ asset('storage/' . $file) }}" type="video/mp4">
                              Your browser does not support the video tag.
                            </video>
                          </div>
                        @elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                          <div class="mb-3">
                            <img class="img-fluid" src="{{ asset('storage/' . $file) }}" alt="Dokumen Periksa">
                          </div>
                        @else
                          <div class="mb-3">
                            <a href="{{ asset('storage/' . $file) }}" target="_blank">Lihat Dokumen</a>
                          </div>
                        @endif
                      @endforeach

                      @if (strtoupper($item->status) === 'YA')
                        <button type="button"
                                class="btn btn-outline-info btn-sm my-2 toggle-diagnosa"
                                data-target="#diagnosa-{{ $index }}">
                          Lihat Diagnosa & Indikasi
                        </button>


                        <div id="diagnosa-{{ $index }}" class="mt-3" style="display: none;">
                          <p><strong>Diagnosa:</strong> {{ $item->diagnosa }}</p>
                          <p><strong>Indikasi & Langkah Perbaikan:</strong> {{ $item->langkah_perbaikan }}</p>
                        </div>

                      @endif

                      <div class="d-flex my-4 justify-content-between">
                        {{-- Tombol Sebelumnya --}}
                        <button type="button"
                                class="btn btn-label-secondary w-100 me-2 waves-effect btn-prev"
                                data-index="{{ $index }}"
                                {{ $index === 0 ? 'disabled' : '' }}>
                          Sebelumnya
                        </button>

                        {{-- Tombol Lanjutkan --}}
                        @if ($index < count($trouble->langkah_periksa ?? []) - 1)
                          <button type="button"
                                  class="btn btn-info w-100 ms-2 waves-effect btn-next"
                                  data-index="{{ $index }}">
                            Lanjutkan
                          </button>
                        @endif
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
              <!-- /Tab Content -->
            </div>
          </div>
        </div>
        <!-- /Inventory -->
    </div>
</section>

@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');

    nextButtons.forEach(button => {
      button.addEventListener('click', function () {
        const currentIndex = parseInt(this.dataset.index);
        const nextIndex = currentIndex + 1;
        const nextTabTrigger = document.querySelector(`button[data-index="${nextIndex}"]`);
        if (nextTabTrigger) {
          const tab = new bootstrap.Tab(nextTabTrigger);
          tab.show();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    });

    prevButtons.forEach(button => {
      button.addEventListener('click', function () {
        const currentIndex = parseInt(this.dataset.index);
        const prevIndex = currentIndex - 1;
        const prevTabTrigger = document.querySelector(`button[data-index="${prevIndex}"]`);
        if (prevTabTrigger) {
          const tab = new bootstrap.Tab(prevTabTrigger);
          tab.show();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    });

    // Toggle Diagnosa & Indikasi jika status YA
    document.querySelectorAll('.toggle-diagnosa').forEach(function (button) {
      button.addEventListener('click', function () {
        var targetSelector = this.getAttribute('data-target');
        var targetElement = document.querySelector(targetSelector);
        if (targetElement) {
          // Toggle display
          if (targetElement.style.display === 'none' || targetElement.style.display === '') {
            targetElement.style.display = 'block';
            this.textContent = 'Diagnosa & Indikasi';
          } else {
            targetElement.style.display = 'none';
            this.textContent = 'Lihat Diagnosa & Indikasi';
          }
        }
      });
    });
  });
</script>
@endsection