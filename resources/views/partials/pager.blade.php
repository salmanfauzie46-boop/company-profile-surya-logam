@if ($data->hasPages())
    <div style="display:flex;gap:18px;align-items:center;margin-top:20px">
        @if ($data->previousPageUrl())
            <a href="{{ $data->previousPageUrl() }}">&larr; Sebelumnya</a>
        @endif

        <span>Halaman {{ $data->currentPage() }}</span>

        @if ($data->nextPageUrl())
            <a href="{{ $data->nextPageUrl() }}">Berikutnya &rarr;</a>
        @endif
    </div>
@endif
