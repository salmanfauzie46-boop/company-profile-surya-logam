<div class="grid">
    @foreach ($articles as $article)
        <a class="card" href="{{ route('article', $article) }}">
            @if ($article->image)
                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
            @endif
            <div class="body"><small>{{ $article->created_at->format('d-m-Y') }}</small><h3>{{ $article->title }}</h3><span>Baca &rarr;</span></div>
        </a>
    @endforeach
</div>
