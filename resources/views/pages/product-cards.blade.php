<div class="grid">
    @foreach ($products as $product)
        <a class="card" href="{{ route('product', $product) }}">
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="noimg">{{ $product->name }}</div>
            @endif
            <div class="body"><h3>{{ $product->name }}</h3><p>{{ $product->description }}</p><span>Lihat detail &rarr;</span></div>
        </a>
    @endforeach
</div>
