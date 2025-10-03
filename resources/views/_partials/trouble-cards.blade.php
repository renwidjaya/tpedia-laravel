@foreach ($troubles as $index => $item)
    <div class="col-xl-4 col-md-6">
        <div class="card border shadow-none">
            <div class="card-body text-center">
                <h5 class="my-3">{{ $item->tructive ?? '-' }} /
                    {{ $item->sistem_operasi ?? '-' }}</h5>
                <p class="mb-3">{{ $item->kerusakan ?? '-' }}</p>
                <a class="btn btn-sm btn-label-primary" href="{{ route("detail-kerusakan", $item->id_trouble) }}">
                    Baca langkah perbaikan . . .
                </a>
            </div>
        </div>
    </div>
@endforeach