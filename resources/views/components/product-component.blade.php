
@php
    $id          = $product['id']          ?? null;
    $title       = $product['title']       ?? '';
    $description = $product['description'] ?? '';
    $category    = $product['category']    ?? '';
    $brand       = trim($product['brand']  ?? '') ?: 'Unbranded';
    $model       = trim($product['model']  ?? '');
    $price       = (float) ($product['price']     ?? 0);
    $discount    = (float) ($product['discount']  ?? 0);
    $rating      = number_format((float) ($product['rating'] ?? 0), 1);
    $tags        = $product['tags']        ?? [];
    $images      = $product['images']      ?? [];
    $thumbnail   = $product['thumbnail']   ?? '';
    $withGifts   = (bool) ($product['with_gifts'] ?? false);
    $isNew       = (bool) ($product['is_new']     ?? false);

    $hasDiscount     = $discount > 0;
    $discountedPrice = $hasDiscount
        ? number_format($price - ($price * $discount / 100), 2)
        : null;
@endphp

<article class="product-card" data-id="{{ $id }}">
    <div class="component-inner">

        {{-- ═══════════════════════════════ --}}
        {{--   HEADER / MEDIA               --}}
        {{-- ═══════════════════════════════ --}}
        <header class="component-head">
            <div class="product-media">

                {{-- ── Badges ── --}}
                <div class="product-badges">
                    @if ($isNew)
                        <span class="badge badge-new">New</span>
                    @endif

                    @if ($withGifts)
                        <span class="badge badge-gift">With Gifts</span>
                    @endif

                    @if ($hasDiscount)
                        <span class="badge badge-discount">-{{ number_format($discount, 0) }}%</span>
                    @endif
                </div>

                {{-- ── Thumbnail ── --}}
                <div class="product-thumbnail">
                    <img src="{{ $thumbnail }}" alt="{{ $title }}" />
                </div>

                {{-- ── Gallery ── --}}
                @if (count($images))
                    <div class="product-gallery">
                        @foreach ($images as $src)
                            <button class="gallery-thumb" type="button">
                                <img src="{{ $src }}" alt="{{ $title }}" />
                            </button>
                        @endforeach
                    </div>
                @endif

            </div>
        </header>

        {{-- ═══════════════════════════════ --}}
        {{--   BODY                         --}}
        {{-- ═══════════════════════════════ --}}
        <main class="component-body">
            <div class="product-content">

                {{-- ── Meta ── --}}
                <div class="product-meta">
                    <span class="product-category">{{ $category }}</span>
                    <span class="product-brand">{{ $brand }}</span>

                    @if ($model)
                        <span class="product-model">{{ $model }}</span>
                    @endif
                </div>

                {{-- ── Title + Rating ── --}}
                <div class="product-header">
                    <h3 class="product-title">{{ $title }}</h3>

                    <div class="product-rating" aria-label="Rating {{ $rating }} out of 5">
                        <span class="rating-value">{{ $rating }}</span>
                        <span class="rating-max">/ 5</span>
                    </div>
                </div>

                {{-- ── Description ── --}}
                <div class="product-description">
                    <p>{{ $description }}</p>
                </div>

                {{-- ── Tags ── --}}
                @if (count($tags))
                    <div class="product-tags">
                        @foreach ($tags as $tag)
                            <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                {{-- ── Pricing ── --}}
                <div class="product-pricing">
                    <div class="price-block">
                        @if ($hasDiscount)
                            <span class="price-original">${{ number_format($price, 2) }}</span>
                            <span class="price-current">${{ $discountedPrice }}</span>
                            <span class="price-discount">Save {{ number_format($discount, 0) }}%</span>
                        @else
                            <span class="price-current">${{ number_format($price, 2) }}</span>
                        @endif
                    </div>
                </div>

                {{-- ── Actions ── --}}
                <div class="product-actions">
                    <button class="btn btn-primary" type="button">Add to Cart</button>
                    <button class="btn btn-secondary" type="button">View Details</button>
                </div>

            </div>
        </main>

    </div>
</article>