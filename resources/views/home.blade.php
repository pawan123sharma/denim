@extends('layouts.app')
@section('title', 'DENIM — Premium Denim Store')

@section('styles')
    <style>
        /* ══════════════════════════════
       HERO
    ══════════════════════════════ */
        .hero {
            position: relative;
            min-height: 600px;
            border-radius: 28px;
            overflow: hidden;
            margin-bottom: 28px;
            display: flex;
            align-items: stretch;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background: url('/images/photo-1567958451986-2de427a4a0be.avif') center/cover no-repeat;
            z-index: 0;
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, rgba(4, 4, 18, 0.93) 38%, rgba(4, 4, 18, 0.5) 70%, rgba(4, 4, 18, 0.15) 100%);
        }

        .hero-body {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            align-items: center;
        }

        .hero-left {
            padding: 80px 60px;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.4);
            color: #a5b4fc;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 50px;
            margin-bottom: 24px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .hero-eyebrow i {
            color: #f59e0b;
        }

        .hero-left h1 {
            font-size: clamp(2.4rem, 4.5vw, 4rem);
            font-weight: 900;
            color: #fff;
            letter-spacing: -2px;
            line-height: 1.05;
            margin-bottom: 20px;
        }

        .hero-left h1 em {
            font-style: normal;
            background: linear-gradient(135deg, #818cf8, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-left p {
            font-size: 1rem;
            color: #94a3b8;
            line-height: 1.8;
            margin-bottom: 36px;
            max-width: 400px;
        }

        .hero-ctas {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 52px;
        }

        .cta-primary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            padding: 15px 30px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.5);
            transition: all 0.22s ease;
        }

        .cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(99, 102, 241, 0.6);
        }

        .cta-ghost {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, 0.06);
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            color: #e2e8f0;
            padding: 15px 30px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.22s ease;
        }

        .cta-ghost:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.35);
        }

        .hero-stats {
            display: flex;
            gap: 40px;
        }

        .hero-stat-num {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .hero-stat-lbl {
            font-size: 0.72rem;
            color: #475569;
            font-weight: 600;
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .hero-stat-divider {
            width: 1px;
            background: rgba(255, 255, 255, 0.08);
            align-self: stretch;
        }

        .hero-right {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-end;
            padding: 40px 48px 40px 0;
            gap: 12px;
        }

        .hf-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            width: 260px;
            transition: all 0.25s ease;
            cursor: default;
        }

        .hf-card:hover {
            background: rgba(255, 255, 255, 0.09);
            transform: translateX(-6px);
            border-color: rgba(255, 255, 255, 0.18);
        }

        .hf-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .hf-icon.v {
            background: rgba(99, 102, 241, 0.3);
            color: #a5b4fc;
        }

        .hf-icon.g {
            background: rgba(16, 185, 129, 0.25);
            color: #6ee7b7;
        }

        .hf-icon.a {
            background: rgba(245, 158, 11, 0.25);
            color: #fcd34d;
        }

        .hf-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .hf-sub {
            font-size: 0.73rem;
            color: #475569;
            margin-top: 3px;
        }

        /* ══════════════════════════════
       TRUST BAR
    ══════════════════════════════ */
        .trust-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: var(--border);
            gap: 1px;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 72px;
        }

        .trust-item {
            background: var(--white);
            padding: 24px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: background 0.2s ease;
        }

        .trust-item:hover {
            background: #fafbff;
        }

        .trust-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .trust-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--dark);
        }

        .trust-sub {
            font-size: 0.74rem;
            color: var(--gray);
            margin-top: 2px;
        }

        /* ══════════════════════════════
       SECTION HEADER
    ══════════════════════════════ */
        .sec-hd {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .sec-hd-left {}

        .sec-eyebrow {
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.14em;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sec-eyebrow::before {
            content: '';
            width: 20px;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }

        .sec-hd h2 {
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -0.6px;
        }

        .sec-all {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.83rem;
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-light);
            border: 1.5px solid #e0e7ff;
            padding: 9px 18px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .sec-all:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        /* ══════════════════════════════
       CATEGORIES
    ══════════════════════════════ */
        .cat-section {
            margin-bottom: 72px;
        }

        .cat-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
        }

        .cat-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 28px 12px 22px;
            text-align: center;
            transition: all 0.25s ease;
            text-decoration: none;
            display: block;
        }

        .cat-card:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.16);
        }

        .cat-card:hover .cat-icon {
            background: var(--primary);
            color: #fff;
            transform: scale(1.1);
        }

        .cat-icon {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            background: var(--bg-2);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin: 0 auto 14px;
            transition: all 0.25s ease;
        }

        .cat-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--dark-3);
        }

        /* ══════════════════════════════
       PRODUCT GRID
    ══════════════════════════════ */
        .product-section {
            margin-bottom: 72px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .product-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.25s ease;
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 24px 52px rgba(99, 102, 241, 0.14);
            border-color: #c7d2fe;
        }

        .product-img {
            position: relative;
            aspect-ratio: 3/4;
            background: linear-gradient(145deg, #f0f4ff, #e8eeff);
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img img {
            transform: scale(1.08);
        }

        .product-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #c7d2fe;
        }

        .product-img-placeholder i {
            font-size: 3.2rem;
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease;
        }

        .product-card:hover .product-overlay {
            background: rgba(15, 23, 42, 0.25);
        }

        .product-overlay-btn {
            background: #fff;
            color: var(--primary);
            padding: 11px 22px;
            border-radius: 11px;
            font-size: 0.83rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 7px;
            opacity: 0;
            transform: translateY(12px);
            transition: all 0.22s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .product-card:hover .product-overlay-btn {
            opacity: 1;
            transform: translateY(0);
        }

        .p-tags {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            z-index: 1;
        }

        .tag-new {
            background: rgba(99, 102, 241, 0.92);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .tag-out {
            background: rgba(239, 68, 68, 0.92);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .p-cat {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--primary-dark);
            font-size: 0.6rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            backdrop-filter: blur(8px);
            z-index: 1;
        }

        .product-body {
            padding: 16px 18px 18px;
        }

        .product-name {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            line-height: 1.4;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .product-price {
            font-size: 1.08rem;
            font-weight: 900;
            color: var(--dark);
        }

        .s-pill {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .s-pill.in {
            background: #d1fae5;
            color: #065f46;
        }

        .s-pill.out {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ══════════════════════════════
       PROMO BANNER
    ══════════════════════════════ */
        .promo-banner {
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            margin-bottom: 72px;
            padding: 60px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            background: linear-gradient(120deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        }

        .promo-banner::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, transparent 65%);
            right: -100px;
            top: -100px;
            border-radius: 50%;
            pointer-events: none;
        }

        .promo-banner::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 65%);
            left: 40%;
            bottom: -80px;
            border-radius: 50%;
            pointer-events: none;
        }

        .promo-text {
            position: relative;
            z-index: 1;
        }

        .promo-text h2 {
            font-size: clamp(1.7rem, 3vw, 2.6rem);
            font-weight: 900;
            color: #fff;
            letter-spacing: -0.8px;
            margin-bottom: 10px;
        }

        .promo-text h2 span {
            color: #818cf8;
        }

        .promo-text p {
            color: #475569;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .promo-btn {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            padding: 16px 34px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            white-space: nowrap;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.5);
            transition: all 0.22s ease;
            flex-shrink: 0;
        }

        .promo-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(99, 102, 241, 0.6);
        }

        /* ══════════════════════════════
       RESPONSIVE
    ══════════════════════════════ */
        @media (max-width: 1100px) {
            .cat-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .product-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .trust-bar {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 860px) {
            .hero-body {
                grid-template-columns: 1fr;
            }

            .hero-right {
                display: none;
            }

            .hero-left {
                padding: 56px 32px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .hero {
                min-height: 480px;
                border-radius: 20px;
            }

            .hero-left {
                padding: 44px 24px;
            }

            .hero-left h1 {
                letter-spacing: -1px;
            }

            .hero-stats {
                gap: 24px;
            }

            .hero-stat-num {
                font-size: 1.5rem;
            }

            .cat-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .trust-bar {
                grid-template-columns: repeat(2, 1fr);
            }

            .promo-banner {
                padding: 40px 28px;
                flex-direction: column;
                text-align: center;
            }

            .promo-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 420px) {
            .cat-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .trust-bar {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')

    {{-- ═══════════ HERO ═══════════ --}}
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-body">
            <div class="hero-left">
                <div class="hero-eyebrow"><i class="fa-solid fa-fire"></i> New Collection 2025</div>
                <h1>Wear the<br><em>Finest Denim</em><br>Ever Made</h1>
                <p>Handcrafted denim pieces built for style, comfort, and durability. From classic jeans to modern jackets —
                    find your perfect fit.</p>
                <div class="hero-ctas">
                    <a href="/shop" class="cta-primary"><i class="fa-solid fa-store"></i> Shop Now</a>
                    <a href="#categories" class="cta-ghost"><i class="fa-solid fa-grid-2"></i> Browse Categories</a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">{{ $totalProducts }}+</div>
                        <div class="hero-stat-lbl">Products</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div>
                        <div class="hero-stat-num">{{ $totalCategories }}</div>
                        <div class="hero-stat-lbl">Categories</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div>
                        <div class="hero-stat-num">Free</div>
                        <div class="hero-stat-lbl">Shipping</div>
                    </div>
                </div>
            </div>
            <div class="hero-right">
                <div class="hf-card">
                    <div class="hf-icon v"><i class="fa-solid fa-shirt"></i></div>
                    <div>
                        <div class="hf-title">Premium Denim</div>
                        <div class="hf-sub">100% authentic quality</div>
                    </div>
                </div>
                <div class="hf-card">
                    <div class="hf-icon g"><i class="fa-solid fa-truck-fast"></i></div>
                    <div>
                        <div class="hf-title">Free Shipping</div>
                        <div class="hf-sub">On every single order</div>
                    </div>
                </div>
                <div class="hf-card">
                    <div class="hf-icon a"><i class="fa-solid fa-rotate-left"></i></div>
                    <div>
                        <div class="hf-title">Easy Returns</div>
                        <div class="hf-sub">30-day return policy</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════ TRUST BAR ═══════════ --}}
    <div class="trust-bar">
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div>
                <div class="trust-title">Free Shipping</div>
                <div class="trust-sub">On all orders, always</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="trust-title">Secure Payments</div>
                <div class="trust-sub">100% protected checkout</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-rotate-left"></i></div>
            <div>
                <div class="trust-title">Easy Returns</div>
                <div class="trust-sub">30-day hassle-free returns</div>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid fa-headset"></i></div>
            <div>
                <div class="trust-title">24/7 Support</div>
                <div class="trust-sub">We're always here to help</div>
            </div>
        </div>
    </div>

    {{-- ═══════════ CATEGORIES ═══════════ --}}
    <section class="cat-section" id="categories">
        <div class="sec-hd">
            <div class="sec-hd-left">
                <div class="sec-eyebrow">Collections</div>
                <h2>Shop by Category</h2>
            </div>
            <a href="/shop" class="sec-all"><i class="fa-solid fa-arrow-right"></i> View All</a>
        </div>
        @php $catIcons = ['Jeans'=>'fa-person','Jackets'=>'fa-vest','Shirts'=>'fa-shirt','Shorts'=>'fa-person-dress','Skirts'=>'fa-person-dress','Other'=>'fa-tag']; @endphp
        <div class="cat-grid">
            @foreach ($categories as $cat)
                <a href="/shop?category={{ $cat }}" class="cat-card">
                    <div class="cat-icon"><i class="fa-solid {{ $catIcons[$cat] ?? 'fa-tag' }}"></i></div>
                    <div class="cat-name">{{ $cat }}</div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ═══════════ NEW ARRIVALS ═══════════ --}}
    <section class="product-section">
        <div class="sec-hd">
            <div class="sec-hd-left">
                <div class="sec-eyebrow">Just Dropped</div>
                <h2>New Arrivals</h2>
            </div>
            <a href="/shop" class="sec-all"><i class="fa-solid fa-arrow-right"></i> See All</a>
        </div>
        @if ($newArrivals->isEmpty())
            <p style="color:var(--gray);font-size:0.9rem;">No products yet. Check back soon!</p>
        @else
            <div class="product-grid">
                @foreach ($newArrivals as $product)
                    <a href="/shop/{{ $product->id }}" class="product-card">
                        <div class="product-img">
                            @if ($product->primaryImage)
                                <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}"
                                    loading="lazy">
                            @else
                                <div class="product-img-placeholder"><i class="fa-solid fa-shirt"></i></div>
                            @endif
                            <div class="product-overlay">
                                <div class="product-overlay-btn"><i class="fa-solid fa-eye"></i> Quick View</div>
                            </div>
                            <div class="p-tags">
                                <span class="tag-new">New</span>
                                @if ($product->stock === 0)
                                    <span class="tag-out">Sold Out</span>
                                @endif
                            </div>
                            <span class="p-cat">{{ $product->category }}</span>
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-foot">
                                <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                <span
                                    class="s-pill {{ $product->stock > 0 ? 'in' : 'out' }}">{{ $product->stock > 0 ? 'In Stock' : 'Sold Out' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ═══════════ PROMO BANNER ═══════════ --}}
    <div class="promo-banner">
        <div class="promo-text">
            <h2>Free Shipping on <span>Every Order</span></h2>
            <p>No minimum spend. No hidden fees.<br>Delivered straight to your door, every time.</p>
        </div>
        <a href="/shop" class="promo-btn"><i class="fa-solid fa-bag-shopping"></i> Shop the Collection</a>
    </div>

    {{-- ═══════════ FEATURED ═══════════ --}}
    @if ($featured->isNotEmpty())
        <section class="product-section">
            <div class="sec-hd">
                <div class="sec-hd-left">
                    <div class="sec-eyebrow">Hand Picked</div>
                    <h2>Featured Products</h2>
                </div>
                <a href="/shop" class="sec-all"><i class="fa-solid fa-arrow-right"></i> See All</a>
            </div>
            <div class="product-grid">
                @foreach ($featured as $product)
                    <a href="/shop/{{ $product->id }}" class="product-card">
                        <div class="product-img">
                            @if ($product->primaryImage)
                                <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}"
                                    loading="lazy">
                            @else
                                <div class="product-img-placeholder"><i class="fa-solid fa-shirt"></i></div>
                            @endif
                            <div class="product-overlay">
                                <div class="product-overlay-btn"><i class="fa-solid fa-eye"></i> Quick View</div>
                            </div>
                            <span class="p-cat">{{ $product->category }}</span>
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-foot">
                                <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                <span class="s-pill in">In Stock</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

@endsection
