@extends('layouts/layoutFront')

@section('title', 'TPEDIA')

@section('content')
    <section class="section-py pricing-faqs rounded-bottom ">
        <div class="container pt-12">
            <div class="text-center mb-6">
                <h4 class="mb-2">Daftar Pengertian</h4>
            </div>
            <div class="accordion" id="pricingFaq">
                @foreach ($grouped as $letter => $words)
                    <div class="card accordion-item {{ $loop->first ? 'active' : '' }}">
                        <h2 class="accordion-header" id="heading{{ $loop->index }}">
                            <button type="button" class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                data-bs-toggle="collapse" data-bs-target="#faq-{{ $loop->index }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="faq-{{ $loop->index }}">
                                {{ $letter }}
                            </button>
                        </h2>
                        <div id="faq-{{ $loop->index }}"
                            class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                            aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#pricingFaq">
                            <div class="accordion-body">
                                @if ($words->isEmpty())
                                    <p class="text-muted fst-italic">Tidak ada istilah untuk huruf ini.</p>
                                @else
                                    <ul class="mb-0 ps-3">
                                        @foreach ($words as $item)
                                            {{-- ID {{ $item['id_pengertian'] }} —  --}}
                                            <li><a href="{{ route("detail-pengertian", $item['id_pengertian']) }}">{{ $item['kata'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endsection

@section('page-script')
@endsection
