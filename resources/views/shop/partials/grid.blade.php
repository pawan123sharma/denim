@if ($products->isEmpty())
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>No products found</h3>
        <p>Try adjusting your filters or search terms.</p>
        <a href="/shop" class="btn btn-primary btn-sm"><i class="fa-solid fa-xmark"></i> Clear Filters</a>
    </div>
@else
    <div class="product-grid">
        @foreach ($products as $product)
            <a href="/shop/{{ $product->id }}" class="product-card">
                <div class="p-img">
                    @if ($product->primaryImage)
                        <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}"
                            loading="lazy">
                    @else
                        <div class="p-img-placeholder"><i class="fa-solid fa-shirt"></i></div>
                    @endif
                    <div class="p-overlay">
                        <div class="p-overlay-btn"><i class="fa-solid fa-eye"></i> Quick View</div>
                    </div>
                    <div class="p-tags">
                        @if ($product->stock === 0)
                            <span class="tag-out">Sold Out</span>
                        @elseif($product->created_at->diffInDays() < 14)
                            <span class="tag-new">New</span>
                        @endif
                    </div>
                    <span class="p-cat-badge">{{ $product->category }}</span>
                </div>
                <div class="p-body">
                    <div class="p-name">{{ $product->name }}</div>
                    <div class="p-foot">
                        <span class="p-price">${{ number_format($product->price, 2) }}</span>
                        <span class="p-stock {{ $product->stock > 0 ? 'in' : 'out' }}">
                            {{ $product->stock > 0 ? 'In Stock' : 'Sold Out' }}
                        </span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
