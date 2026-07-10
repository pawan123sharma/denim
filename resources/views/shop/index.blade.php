@extends('layouts.app')
@section('title', 'Shop — DENIM Store')

@section('styles')
    <style>
        /* ══════════════════════════════
       BANNER
    ══════════════════════════════ */
        .shop-hero {
            position: relative;
            min-height: 260px;
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 36px;
            display: flex;
            align-items: center;
            background: url('/images/hero-denim.jpg') center/cover no-repeat;
        }

        .shop-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, rgba(4, 4, 20, 0.92) 40%, rgba(4, 4, 20, 0.45) 100%);
        }

        .shop-hero-inner {
            position: relative;
            z-index: 1;
            padding: 52px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 24px;
        }

        .shop-hero-text {}

        .shop-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(99, 102, 241, 0.18);
            border: 1px solid rgba(99, 102, 241, 0.4);
            color: #a5b4fc;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 5px 13px;
            border-radius: 50px;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .shop-hero-eyebrow i {
            color: #f59e0b;
        }

        .shop-hero h1 {
            font-size: clamp(1.9rem, 3.5vw, 3rem);
            font-weight: 900;
            color: #fff;
            letter-spacing: -1.5px;
            line-height: 1.08;
            margin-bottom: 10px;
        }

        .shop-hero h1 em {
            font-style: normal;
            background: linear-gradient(135deg, #818cf8, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shop-hero p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .shop-hero-stats {
            display: flex;
            gap: 32px;
            flex-shrink: 0;
        }

        .shs-item {
            text-align: center;
        }

        .shs-num {
            font-size: 1.8rem;
            font-weight: 900;
            color: #fff;
            line-height: 1;
        }

        .shs-lbl {
            font-size: 0.68rem;
            font-weight: 700;
            color: #475569;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ══════════════════════════════
       CATEGORY PILLS
    ══════════════════════════════ */
        .cat-strip {
            display: flex;
            gap: 8px;
            margin-bottom: 28px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }

        .cat-strip::-webkit-scrollbar {
            display: none;
        }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--dark-3);
            flex-shrink: 0;
            user-select: none;
            line-height: 1;
        }

        .cat-pill:hover {
            border-color: #a5b4fc;
            color: var(--primary);
            background: var(--primary-light);
        }

        .cat-pill.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        }

        .cat-pill input {
            display: none;
        }

        /* ══════════════════════════════
       LAYOUT
    ══════════════════════════════ */
        .shop-wrap {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        /* ══════════════════════════════
       SIDEBAR
    ══════════════════════════════ */
        .shop-sidebar {
            width: 252px;
            flex-shrink: 0;
            position: sticky;
            top: 80px;
        }

        .sidebar-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        .sidebar-head {
            padding: 16px 20px;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-head h3 {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-head h3 i {
            color: #818cf8;
        }

        .sidebar-clear {
            font-size: 0.72rem;
            color: #475569;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: color 0.2s;
            padding: 0;
        }

        .sidebar-clear:hover {
            color: #a5b4fc;
        }

        .sidebar-group {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-group:last-child {
            border-bottom: none;
        }

        .sidebar-label {
            font-size: 0.67rem;
            font-weight: 700;
            color: var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .f-input {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.83rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background: var(--bg);
            transition: all 0.2s ease;
            appearance: none;
        }

        .f-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background: #fff;
        }

        .price-pair {
            display: flex;
            gap: 8px;
        }

        .price-pair .f-input {
            width: 50%;
        }

        .apply-btn {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.22s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);
        }

        .apply-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
        }

        /* mobile filter btn */
        .mob-filter-btn {
            display: none;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--dark-3);
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .mob-filter-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ══════════════════════════════
       SHOP MAIN
    ══════════════════════════════ */
        .shop-main {
            flex: 1;
            min-width: 0;
        }

        .shop-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 16px;
            padding: 14px 20px;
            margin-bottom: 22px;
        }

        .toolbar-info h2 {
            font-size: 1rem;
            font-weight: 800;
            color: var(--dark);
        }

        .toolbar-info p {
            font-size: 0.78rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sort-sel {
            padding: 8px 12px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 0.82rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark-3);
            background: var(--bg);
            cursor: pointer;
            transition: border-color 0.2s;
            appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
        }

        .sort-sel:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* ══════════════════════════════
       PRODUCT GRID
    ══════════════════════════════ */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: var(--white);
            border-radius: 20px;
            border: 1.5px solid var(--border);
            overflow: hidden;
            transition: all 0.25s ease;
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.14);
            border-color: #c7d2fe;
        }

        .p-img {
            aspect-ratio: 3/4;
            background: linear-gradient(145deg, #f0f4ff, #e8eeff);
            overflow: hidden;
            position: relative;
        }

        .p-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .p-img img {
            transform: scale(1.08);
        }

        .p-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c7d2fe;
            font-size: 3rem;
        }

        .p-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease;
        }

        .product-card:hover .p-overlay {
            background: rgba(15, 23, 42, 0.24);
        }

        .p-overlay-btn {
            background: #fff;
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.22s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
            white-space: nowrap;
        }

        .product-card:hover .p-overlay-btn {
            opacity: 1;
            transform: translateY(0);
        }

        .p-tags {
            position: absolute;
            top: 10px;
            left: 10px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            z-index: 1;
        }

        .tag-new {
            background: rgba(99, 102, 241, 0.92);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .tag-out {
            background: rgba(239, 68, 68, 0.92);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .p-cat-badge {
            position: absolute;
            top: 10px;
            right: 10px;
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

        .p-body {
            padding: 14px 16px 16px;
        }

        .p-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .p-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .p-price {
            font-size: 1.05rem;
            font-weight: 900;
            color: var(--dark);
        }

        .p-stock {
            font-size: 0.65rem;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .p-stock.in {
            background: #d1fae5;
            color: #065f46;
        }

        .p-stock.out {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ══════════════════════════════
       EMPTY STATE
    ══════════════════════════════ */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
            background: var(--white);
            border-radius: 20px;
            border: 1.5px solid var(--border);
        }

        .empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .empty-state h3 {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray);
            font-size: 0.875rem;
            margin-bottom: 22px;
        }

        /* ══════════════════════════════
       LOADING
    ══════════════════════════════ */
        #products-loading {
            display: none;
            text-align: center;
            padding: 72px 20px;
            color: var(--gray);
            font-size: 0.875rem;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
            margin: 0 auto 14px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ══════════════════════════════
       RESPONSIVE
    ══════════════════════════════ */
        @media (max-width: 960px) {
            .shop-hero-stats {
                display: none;
            }

            .shop-sidebar {
                width: 220px;
            }
        }

        @media (max-width: 720px) {
            .shop-hero {
                min-height: 200px;
                border-radius: 18px;
            }

            .shop-hero-inner {
                padding: 36px 28px;
            }

            .shop-sidebar {
                display: none;
                width: 100%;
                position: static;
            }

            .shop-sidebar.open {
                display: block;
                margin-bottom: 16px;
            }

            .mob-filter-btn {
                display: flex;
            }

            .shop-wrap {
                flex-direction: column;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
        }

        @media (max-width: 400px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }
    </style>
@endsection

@section('content')

    {{-- ══ BANNER ══ --}}
    {{-- <div class="shop-hero">
    <div class="shop-hero-inner">
        <div class="shop-hero-text">
            <div class="shop-hero-eyebrow"><i class="fa-solid fa-fire"></i> New Collection 2025</div>
            <h1>The Full <em>Collection</em></h1>
            <p>Premium denim — jeans, jackets, shirts &amp; more.</p>
        </div>
        <div class="shop-hero-stats">
            <div class="shs-item">
                <div class="shs-num">{{ $totalProducts }}</div>
                <div class="shs-lbl">Products</div>
            </div>
            <div class="shs-item">
                <div class="shs-num">{{ $totalCategories }}</div>
                <div class="shs-lbl">Categories</div>
            </div>
            <div class="shs-item">
                <div class="shs-num">Free</div>
                <div class="shs-lbl">Shipping</div>
            </div>
        </div>
    </div>
</div> --}}

    <form id="shop-form" autocomplete="off">

        {{-- ══ CATEGORY PILLS ══ --}}
        <div class="cat-strip">
            <label class="cat-pill {{ !request('category') ? 'active' : '' }}">
                <input type="radio" name="category" value="">
                <i class="fa-solid fa-border-all"></i> All
            </label>
            @php $catIcons = ['Jeans'=>'fa-person','Jackets'=>'fa-vest','Shirts'=>'fa-shirt','Shorts'=>'fa-person-dress','Skirts'=>'fa-person-dress','Other'=>'fa-tag']; @endphp
            @foreach ($categories as $cat)
                <label class="cat-pill {{ request('category') === $cat ? 'active' : '' }}">
                    <input type="radio" name="category" value="{{ $cat }}"
                        {{ request('category') === $cat ? 'checked' : '' }}>
                    <i class="fa-solid {{ $catIcons[$cat] ?? 'fa-tag' }}"></i> {{ $cat }}
                </label>
            @endforeach
        </div>

        {{-- ══ SHOP LAYOUT ══ --}}
        <div class="shop-wrap" id="shop-anchor">

            {{-- SIDEBAR --}}
            <aside class="shop-sidebar" id="shop-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-head">
                        <h3><i class="fa-solid fa-sliders"></i> Filters</h3>
                        <button type="button" class="sidebar-clear" id="clear-btn">Clear all</button>
                    </div>
                    <div class="sidebar-group">
                        <div class="sidebar-label"><i class="fa-solid fa-magnifying-glass"></i> Search</div>
                        <input type="text" name="search" class="f-input" value="{{ request('search') }}"
                            placeholder="Search products…">
                    </div>
                    <div class="sidebar-group">
                        <div class="sidebar-label"><i class="fa-solid fa-ruler-horizontal"></i> Size</div>
                        <select name="size" class="f-input">
                            <option value="">Any size</option>
                            @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', '26', '28', '30', '32', '34', '36', '38'] as $s)
                                <option value="{{ $s }}" {{ request('size') === $s ? 'selected' : '' }}>
                                    {{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sidebar-group">
                        <div class="sidebar-label"><i class="fa-solid fa-palette"></i> Color</div>
                        <input type="text" name="color" class="f-input" value="{{ request('color') }}"
                            placeholder="e.g. Black, Blue">
                    </div>
                    <div class="sidebar-group">
                        <div class="sidebar-label"><i class="fa-solid fa-dollar-sign"></i> Price Range</div>
                        <div class="price-pair">
                            <input type="number" name="min_price" class="f-input" value="{{ request('min_price') }}"
                                placeholder="Min" min="0">
                            <input type="number" name="max_price" class="f-input" value="{{ request('max_price') }}"
                                placeholder="Max" min="0">
                        </div>
                    </div>
                    <div class="sidebar-group">
                        <button type="submit" class="apply-btn">
                            <i class="fa-solid fa-magnifying-glass"></i> Apply Filters
                        </button>
                    </div>
                </div>
            </aside>

            {{-- MAIN --}}
            <div class="shop-main">

                {{-- TOOLBAR --}}
                <div class="shop-toolbar">
                    <div class="toolbar-info">
                        <h2>All Products</h2>
                        <p id="result-count">{{ $products->total() }} items found</p>
                    </div>
                    <div class="toolbar-actions">
                        <button type="button" class="mob-filter-btn" id="mob-filter-btn">
                            <i class="fa-solid fa-sliders"></i> Filters
                        </button>
                        <select class="sort-sel" id="sort-sel" name="sort">
                            <option value="">Sort: Default</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low →
                                High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High
                                → Low</option>
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First
                            </option>
                        </select>
                    </div>
                </div>

                {{-- LOADING --}}
                <div id="products-loading">
                    <div class="spinner"></div>
                    Loading products…
                </div>
       {{-- GRID --}}

                <div id="products-grid">
                    @include('shop.partials.grid', ['products' => $products])
                </div>

                {{-- PAGINATION --}}
                <div id="pagination-wrap">
                    {{ $products->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </form>

@endsection

@push('scripts')
    <script>
        $(function() {

            /* ── mobile sidebar toggle ── */
            $('#mob-filter-btn').on('click', function() {
                $('#shop-sidebar').toggleClass('open');
                $(this).find('i').toggleClass('fa-sliders fa-xmark');
            });

            /* ── category pill click ── */
            $(document).on('click', '.cat-pill', function() {
                $('.cat-pill').removeClass('active');
                $(this).addClass('active');
                $(this).find('input[type=radio]').prop('checked', true);
                $('.cat-pill').not(this).find('input[type=radio]').prop('checked', false);
                reload(1);
            });

            /* ── sort change ── */
            $('#sort-sel').on('change', function() {
                reload(1);
            });

            /* ── apply filters (form submit) ── */
            $('#shop-form').on('submit', function(e) {
                e.preventDefault();
                reload(1);
            });

            /* ── clear all ── */
            $('#clear-btn').on('click', function() {
                $('#shop-form').find('input[type=text], input[type=number]').val('');
                $('#shop-form').find('select').val('');
                $('#sort-sel').val('');
                $('.cat-pill').removeClass('active').first().addClass('active');
                $('.cat-pill input[type=radio]').prop('checked', false);
                $('.cat-pill:first input[type=radio]').prop('checked', true);
                reload(1);
            });

            /* ── pagination ── */
            $(document).on('click', '#pagination-wrap a', function(e) {
                e.preventDefault();
                const page = new URL($(this).attr('href'), location.origin).searchParams.get('page') || 1;
                reload(page);
                $('html,body').animate({
                    scrollTop: $('#shop-anchor').offset().top - 90
                }, 280);
            });

            /* ── core reload function ── */
            function reload(page) {
                /* build params: exclude category from serialize, add it manually from active pill */
                const category = $('.cat-pill.active input[type=radio]').val() || '';
                const data = $('#shop-form').serializeArray().filter(f => f.name !== 'category' && f.name !==
                    'page');
                let qs = $.param(data);
                if (category) qs += '&category=' + encodeURIComponent(category);
                qs += '&page=' + page;

                /* show loading */
                $('#products-loading').show();
                $('#products-grid').css({
                    opacity: 0.25,
                    pointerEvents: 'none'
                });

                $.get('/shop', qs, function(html) {
                    const $doc = $(html);
                    $('#products-grid')
                        .html($doc.find('#products-grid').html())
                        .css({
                            opacity: 1,
                            pointerEvents: 'auto'
                        });
                    $('#pagination-wrap').html($doc.find('#pagination-wrap').html());
                    $('#result-count').text($doc.find('#result-count').text());
                    $('#products-loading').hide();
                    history.replaceState(null, '', '/shop?' + qs);
                }).fail(function() {
                    $('#products-loading').hide();
                    $('#products-grid').css({
                        opacity: 1,
                        pointerEvents: 'auto'
                    });
                });
            }

        });
    </script>
@endpush
