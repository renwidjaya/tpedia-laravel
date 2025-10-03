@extends('layouts/layoutFront')

@section('title', 'TPEDIA')

@section('content')
<section class="section-py first-section-pt">
    <div class="container">
        <div class="col-lg-12">
            <h4 class="mb-2">{{ $pengertian->kata ?? '-' }}</h4>
            <hr class="my-6" />
            <p>
                {{ $pengertian->deskripsi ?? '-' }}
            </p>
        </div>
        @foreach ($pengertian->dokumen as $dokumen)
            @php
                $file = $dokumen->file_dokumen;
                $extension = pathinfo($file, PATHINFO_EXTENSION);
            @endphp

            @if (in_array($extension, ['mp4', 'mov', 'avi']))
                <div class="card-body">
                    <video
                        class="w-100"
                        playsinline
                        controls
                        poster="{{ asset('storage/' . $dokumen->poster) }}">
                        <source src="{{ asset('storage/' . $file) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                <div class="card-body">
                    <img class="img-fluid" src="{{ asset('storage/' . $file) }}" alt="Dokumen Periksa">
                </div>
            @else
                <div class="card-body">
                    <a href="{{ asset('storage/' . $file) }}" target="_blank">Lihat Dokumen</a>
                </div>
            @endif
        @endforeach
    </div>
</section>

@endsection

@section('page-script')
@endsection