@extends('layouts.app')
@section('title', $product->name . ' — DENIM')

@section('styles')
    <style>
        /* ── BREADCRUMB ── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: var(--primary);
            transition: var(--transition);
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb i {
            font-size: 0.55rem;
            color: var(--gray-light);
        }

        /* ── PRODUCT LAYOUT ── */
        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: flex-start;
        }

        /* ── GALLERY ── */
        .gallery {
            position: sticky;
            top: 84px;
        }

        .gallery-main-img {
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: linear-gradient(145deg, #f0f4ff, #e8eeff);
            aspect-ratio: 4/5;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .gallery-main-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.25s ease;
        }

        .gallery-no-img {
            font-size: 6rem;
            color: #c7d2fe;
        }

        .gallery-thumbs {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .gallery-thumbs::-webkit-scrollbar {
            display: none;
        }

        .thumb {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            object-fit: cover;
            border: 2.5px solid transparent;
            cursor: pointer;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .thumb:hover {
            border-color: #a5b4fc;
        }

        .thumb.active {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18);
        }

        /* ── PRODUCT INFO ── */
        .product-info {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .info-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .product-cat-badge {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .product-title {
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .price-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .price-big {
            font-size: 2rem;
            font-weight: 900;
            color: var(--dark);
        }

        .stock-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .stock-pill::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .stock-pill.in {
            background: #d1fae5;
            color: #065f46;
        }

        .stock-pill.out {
            background: #fee2e2;
            color: #991b1b;
        }

        .product-desc {
            font-size: 0.9rem;
            color: var(--gray);
            line-height: 1.75;
        }

        .divider {
            height: 1px;
            background: var(--border);
        }

        /* ── OPTION SELECTOR ── */
        .option-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--dark-3);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .option-label .selected-val {
            color: var(--primary);
            font-weight: 800;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip {
            padding: 8px 15px;
            border: 2px solid var(--border);
            border-radius: 9px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            background: var(--white);
            color: var(--dark-3);
            user-select: none;
        }

        .chip:hover {
            border-color: #a5b4fc;
            color: var(--primary);
        }

        .chip.selected {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* ── QTY ── */
        .qty-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .qty-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--dark-3);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .qty-ctrl {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .qty-btn {
            width: 38px;
            height: 38px;
            background: var(--bg);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            color: var(--dark-3);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .qty-num {
            width: 48px;
            height: 38px;
            border: none;
            border-left: 1.5px solid var(--border);
            border-right: 1.5px solid var(--border);
            text-align: center;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            font-family: 'Inter', sans-serif;
            background: var(--white);
        }

        .qty-num:focus {
            outline: none;
        }

        /* ── ACTIONS ── */
        .action-row {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .add-cart-btn {
            flex: 1;
            padding: 15px 20px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
        }

        .add-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
        }

        .add-cart-btn.success {
            background: linear-gradient(135deg, var(--success), #34d399);
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
        }

        .add-cart-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .wishlist-btn {
            width: 50px;
            height: 50px;
            border-radius: 11px;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--gray);
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .wishlist-btn:hover {
            border-color: #fca5a5;
            color: #ef4444;
            background: #fff5f5;
        }

        .wishlist-btn.liked {
            border-color: #fca5a5;
            color: #ef4444;
            background: #fff5f5;
        }

        #cart-feedback {
            font-size: 0.83rem;
            font-weight: 600;
            min-height: 18px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        #cart-feedback.success {
            color: var(--success);
        }

        #cart-feedback.error {
            color: var(--danger);
        }

        /* ── TRUST BADGES ── */
        .trust-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .trust-item {
            background: var(--bg);
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .trust-item i {
            color: var(--primary);
            font-size: 1rem;
            width: 16px;
            flex-shrink: 0;
        }

        .trust-item span {
            font-size: 0.8rem;
            color: var(--dark-3);
            font-weight: 500;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 860px) {
            .product-layout {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .gallery {
                position: static;
            }

            .gallery-main-img {
                aspect-ratio: 16/10;
            }
        }

        @media (max-width: 480px) {
            .price-big {
                font-size: 1.6rem;
            }

            .product-title {
                font-size: 1.4rem;
            }

            .trust-grid {
                grid-template-columns: 1fr;
            }

            .gallery-main-img {
                aspect-ratio: 4/3;
            }
        }
    </style>
@endsection

@section('content')

    <div class="breadcrumb">
        <a href="/shop">Shop</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="/shop?category={{ $product->category }}">{{ $product->category }}</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>{{ Str::limit($product->name, 35) }}</span>
    </div>

    <div class="product-layout">

        {{-- GALLERY --}}
        <div class="gallery">
            <div class="gallery-main-img">
                @if ($product->images->isNotEmpty())
                    <img id="main-img"
                        src="{{ Storage::url($product->images->firstWhere('is_primary', true)?->path ?? $product->images->first()->path) }}"
                        alt="{{ $product->name }}">
                @else
                    <div class="gallery-no-img"><i class="fa-solid fa-shirt"></i></div>
                @endif
            </div>
            @if ($product->images->count() > 1)
                <div class="gallery-thumbs">
                    @foreach ($product->images as $img)
                        <img src="{{ Storage::url($img->path) }}" alt=""
                            class="thumb {{ $img->is_primary ? 'active' : '' }}" data-src="{{ Storage::url($img->path) }}">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- INFO --}}
        <div class="product-info">

            <div>
                <div class="info-top">
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <span class="product-cat-badge">{{ $product->category }}</span>
                </div>
            </div>

            <div class="price-row">
                <span class="price-big">${{ number_format($product->price, 2) }}</span>
                <span class="stock-pill {{ $product->stock > 0 ? 'in' : 'out' }}">
                    {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of Stock' }}
                </span>
            </div>

            <p class="product-desc">{{ $product->description }}</p>

            <div class="divider"></div>

            @if ($product->stock > 0)
                @auth
                    @if (!auth()->user()->isAdmin())
                        <div>
                            <div class="option-label">
                                Size <span class="selected-val" id="size-val"></span>
                            </div>
                            <div class="chips" id="size-chips">
                                @foreach ($product->sizes as $size)
                                    <div class="chip" data-value="{{ $size }}">{{ $size }}</div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="option-label">
                                Color <span class="selected-val" id="color-val"></span>
                            </div>
                            <div class="chips" id="color-chips">
                                @foreach ($product->colors as $color)
                                    <div class="chip" data-value="{{ $color }}">{{ $color }}</div>
                                @endforeach
                            </div>
                        </div>

                        <div class="qty-wrap">
                            <span class="qty-label">Quantity</span>
                            <div class="qty-ctrl">
                                <button type="button" class="qty-btn" id="qty-minus"><i class="fa-solid fa-minus"></i></button>
                                <input type="number" class="qty-num" id="qty" value="1" min="1"
                                    max="{{ $product->stock }}" readonly>
                                <button type="button" class="qty-btn" id="qty-plus"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>

                        <div id="cart-feedback"></div>

                        <div class="action-row">
                            <button class="add-cart-btn" id="add-cart-btn" data-product="{{ $product->id }}">
                                <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                            </button>
                            <button class="wishlist-btn" id="wishlist-btn" title="Save for later">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                        </div>
                    @endif
                @else
                    <a href="/login" class="btn btn-primary btn-lg btn-block">
                        <i class="fa-solid fa-right-to-bracket"></i> Login to Add to Cart
                    </a>
                @endauth
            @else
                <div
                    style="padding:14px;background:#fee2e2;border-radius:10px;color:#991b1b;font-size:0.875rem;font-weight:600;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-ban"></i> This product is currently out of stock.
                </div>
            @endif

            <div class="divider"></div>

            <div class="trust-grid">
                <div class="trust-item"><i class="fa-solid fa-truck"></i><span>Free Shipping</span></div>
                <div class="trust-item"><i class="fa-solid fa-rotate-left"></i><span>Easy Returns</span></div>
                <div class="trust-item"><i class="fa-solid fa-shield-halved"></i><span>Secure Checkout</span></div>
                <div class="trust-item"><i class="fa-solid fa-star"></i><span>Premium Quality</span></div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            // Thumbnail switcher
            $('.thumb').on('click', function() {
                $('#main-img').css('opacity', 0.5).attr('src', $(this).data('src')).animate({
                    opacity: 1
                }, 200);
                $('.thumb').removeClass('active');
                $(this).addClass('active');
            });

            // Chip selection
            $(document).on('click', '.chip', function() {
                const $group = $(this).closest('.chips');
                $group.find('.chip').removeClass('selected');
                $(this).addClass('selected');
                const val = $(this).data('value');
                if ($group.attr('id') === 'size-chips') $('#size-val').text('— ' + val);
                if ($group.attr('id') === 'color-chips') $('#color-val').text('— ' + val);
            });

            // Qty
            $('#qty-minus').on('click', function() {
                const v = parseInt($('#qty').val());
                if (v > 1) $('#qty').val(v - 1);
            });
            $('#qty-plus').on('click', function() {
                const v = parseInt($('#qty').val());
                const max = parseInt($('#qty').attr('max'));
                if (v < max) $('#qty').val(v + 1);
            });

            // Add to cart
            $('#add-cart-btn').on('click', function() {
                const size = $('#size-chips .chip.selected').data('value');
                const color = $('#color-chips .chip.selected').data('value');
                const qty = parseInt($('#qty').val());
                const pid = $(this).data('product');
                const $btn = $(this);
                const $fb = $('#cart-feedback');

                if (!size) {
                    $fb.attr('class', 'error').html(
                        '<i class="fa-solid fa-circle-exclamation"></i> Please select a size.');
                    return;
                }
                if (!color) {
                    $fb.attr('class', 'error').html(
                        '<i class="fa-solid fa-circle-exclamation"></i> Please select a color.');
                    return;
                }

                $btn.prop('disabled', true).html(
                    '<i class="fa-solid fa-circle-notch fa-spin"></i> Adding...');

                $.ajax({
                    url: '/cart/' + pid,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    data: {
                        size,
                        color,
                        quantity: qty
                    },
                    success: function(res) {
                        $btn.addClass('success').html(
                            '<i class="fa-solid fa-check"></i> Added to Cart!');
                        $fb.attr('class', 'success').html(
                            '<i class="fa-solid fa-circle-check"></i> Item added to your cart!'
                            );
                        $('#cart-count').text(res.cart_count);
                        setTimeout(function() {
                            $btn.removeClass('success').prop('disabled', false).html(
                                '<i class="fa-solid fa-cart-shopping"></i> Add to Cart'
                                );
                            $fb.html('').attr('class', '');
                        }, 2500);
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(
                            '<i class="fa-solid fa-cart-shopping"></i> Add to Cart');
                        $fb.attr('class', 'error').html(
                            '<i class="fa-solid fa-circle-exclamation"></i> Something went wrong. Try again.'
                            );
                    }
                });
            });

            // Wishlist toggle
            $('#wishlist-btn').on('click', function() {
                $(this).toggleClass('liked');
                const $i = $(this).find('i');
                $i.toggleClass('fa-regular fa-solid');
            });
        });
    </script>
@endpush
