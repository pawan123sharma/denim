@extends('layouts.app')
@section('title', 'Cart — DENIM Store')

@section('styles')
    <style>
        .cart-page-header {
            margin-bottom: 28px;
        }

        .cart-page-header h1 {
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .cart-page-header p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: flex-start;
        }

        @media(max-width: 900px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .cart-item {
                flex-wrap: wrap;
                gap: 12px;
                padding: 14px 16px;
            }

            .cart-item-img {
                width: 64px;
                height: 64px;
                border-radius: 9px;
            }

            .cart-item-controls {
                width: 100%;
                justify-content: space-between;
            }

            .cart-items-header,
            .summary-body {
                padding: 14px 16px;
            }

            .cart-page-header h1 {
                font-size: 1.3rem;
            }
        }

        /* CART ITEMS */
        .cart-items-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .cart-items-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-items-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
        }

        .cart-items-header span {
            font-size: 0.82rem;
            color: var(--gray);
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px 24px;
            border-bottom: 1px solid #f8fafc;
            transition: var(--transition);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item.removing {
            opacity: 0.3;
            pointer-events: none;
        }

        .cart-item-img {
            width: 88px;
            height: 88px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0f4ff, #e8eeff);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-img .no-img {
            font-size: 2.2rem;
            color: #c7d2fe;
        }

        .cart-item-info {
            flex: 1;
            min-width: 0;
        }

        .cart-item-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 0.95rem;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-meta {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
        }

        .cart-item-tag {
            background: var(--bg-2);
            color: var(--gray);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .cart-item-price {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .qty-box {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .qty-box-btn {
            width: 32px;
            height: 32px;
            background: var(--bg);
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            color: var(--dark-3);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-box-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .qty-box-val {
            width: 40px;
            height: 32px;
            border: none;
            border-left: 1.5px solid var(--border);
            border-right: 1.5px solid var(--border);
            text-align: center;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--dark);
            font-family: 'Inter', sans-serif;
            background: var(--white);
        }

        .qty-box-val:focus {
            outline: none;
        }

        .remove-item-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #fff5f5;
            border: 1.5px solid #fecaca;
            color: #ef4444;
            cursor: pointer;
            font-size: 0.85rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .remove-item-btn:hover {
            background: #fee2e2;
            border-color: #ef4444;
        }

        /* SUMMARY */
        .cart-summary {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            position: sticky;
            top: 88px;
        }

        .summary-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--dark);
        }

        .summary-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
        }

        .summary-body {
            padding: 24px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
            font-size: 0.875rem;
            color: var(--gray);
        }

        .summary-line:last-of-type {
            border-bottom: none;
        }

        .summary-line .val {
            font-weight: 600;
            color: var(--dark-2);
        }

        .summary-line .free {
            color: var(--success);
            font-weight: 700;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0 0;
            margin-top: 8px;
            border-top: 2px solid var(--border);
            font-size: 1.1rem;
            font-weight: 900;
            color: var(--dark);
        }

        .promo-row {
            display: flex;
            gap: 8px;
            margin: 16px 0;
        }

        .promo-input {
            flex: 1;
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
        }

        .promo-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .promo-btn {
            padding: 9px 16px;
            background: var(--bg-2);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            color: var(--dark-3);
            transition: var(--transition);
        }

        .promo-btn:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .checkout-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
            text-decoration: none;
            margin-top: 4px;
        }

        .checkout-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99, 102, 241, 0.45);
        }

        .continue-shop {
            display: block;
            text-align: center;
            margin-top: 12px;
            font-size: 0.82rem;
            color: var(--gray);
            transition: var(--transition);
        }

        .continue-shop:hover {
            color: var(--primary);
        }

        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .trust-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            font-size: 0.7rem;
            color: var(--gray-light);
        }

        .trust-badge i {
            font-size: 1.1rem;
            color: var(--gray);
        }

        /* EMPTY */
        .empty-cart {
            text-align: center;
            padding: 80px 40px;
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        .empty-cart-icon {
            width: 90px;
            height: 90px;
            border-radius: 24px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .empty-cart h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-cart p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 28px;
        }
    </style>
@endsection

@section('content')
    <div class="cart-page-header">
        <h1><i class="fa-solid fa-cart-shopping" style="color:var(--primary)"></i> Shopping Cart</h1>
        <p>Review your items before checkout</p>
    </div>

    @if ($items->isEmpty())
        <div class="empty-cart">
            <div class="empty-cart-icon"><i class="fa-solid fa-cart-shopping"></i></div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything yet. Start exploring our collection!</p>
            <a href="/shop" class="btn btn-primary btn-lg"><i class="fa-solid fa-store"></i> Browse Products</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-items-card">
                <div class="cart-items-header">
                    <h2>Items ({{ $items->count() }})</h2>
                    <span>{{ $items->sum('quantity') }} total units</span>
                </div>
                <div id="cart-items-list">
                    @foreach ($items as $item)
                        <div class="cart-item" id="item-{{ $item->id }}">
                            <div class="cart-item-img">
                                @if ($item->product->primaryImage)
                                    <img src="{{ Storage::url($item->product->primaryImage->path) }}"
                                        alt="{{ $item->product->name }}">
                                @else
                                    <span class="no-img"><i class="fa-solid fa-shirt"></i></span>
                                @endif
                            </div>
                            <div class="cart-item-info">
                                <div class="cart-item-name">{{ $item->product->name }}</div>
                                <div class="cart-item-meta">
                                    <span class="cart-item-tag"><i class="fa-solid fa-ruler"></i> {{ $item->size }}</span>
                                    <span class="cart-item-tag"><i class="fa-solid fa-palette"></i>
                                        {{ $item->color }}</span>
                                </div>
                                <div class="cart-item-price">${{ number_format($item->product->price, 2) }}</div>
                            </div>
                            <div class="cart-item-controls">
                                <div class="qty-box">
                                    <button class="qty-box-btn qty-dec" data-id="{{ $item->id }}"><i
                                            class="fa-solid fa-minus"></i></button>
                                    <input type="number" class="qty-box-val" value="{{ $item->quantity }}" min="1"
                                        data-id="{{ $item->id }}" data-price="{{ $item->product->price }}" readonly>
                                    <button class="qty-box-btn qty-inc" data-id="{{ $item->id }}"><i
                                            class="fa-solid fa-plus"></i></button>
                                </div>
                                <button class="remove-item-btn" data-id="{{ $item->id }}" title="Remove">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="cart-summary">
                <div class="summary-header">
                    <h2><i class="fa-solid fa-receipt"></i> Order Summary</h2>
                </div>
                <div class="summary-body">
                    <div class="summary-line"><span>Subtotal</span><span class="val"
                            id="cart-subtotal">${{ number_format($total, 2) }}</span></div>
                    <div class="summary-line"><span>Shipping</span><span class="free"><i class="fa-solid fa-truck"></i>
                            Free</span></div>
                    <div class="summary-line"><span>Tax</span><span class="val">Included</span></div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="cart-total">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="promo-row">
                        <input type="text" class="promo-input" placeholder="Promo code">
                        <button class="promo-btn">Apply</button>
                    </div>
                    <a href="/checkout" class="checkout-cta">
                        <i class="fa-solid fa-lock"></i> Secure Checkout
                    </a>
                    <a href="/shop" class="continue-shop"><i class="fa-solid fa-arrow-left"></i> Continue Shopping</a>
                    <div class="trust-badges">
                        <div class="trust-badge"><i class="fa-solid fa-shield-halved"></i>Secure</div>
                        <div class="trust-badge"><i class="fa-solid fa-truck"></i>Free Ship</div>
                        <div class="trust-badge"><i class="fa-solid fa-rotate-left"></i>Returns</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        $(function() {
            const csrf = $('meta[name="csrf-token"]').attr('content');

            function updateTotals(total) {
                $('#cart-subtotal, #cart-total').text('$' + total);
            }

            function ajaxQty(id, qty) {
                $.ajax({
                    url: '/cart/' + id,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    data: {
                        _method: 'PATCH',
                        quantity: qty
                    },
                    success: function(res) {
                        updateTotals(res.total);
                    }
                });
            }

            // Increment
            $(document).on('click', '.qty-inc', function() {
                const id = $(this).data('id');
                const $val = $('.qty-box-val[data-id="' + id + '"]');
                const newQty = parseInt($val.val()) + 1;
                $val.val(newQty);
                ajaxQty(id, newQty);
            });

            // Decrement
            $(document).on('click', '.qty-dec', function() {
                const id = $(this).data('id');
                const $val = $('.qty-box-val[data-id="' + id + '"]');
                const newQty = Math.max(1, parseInt($val.val()) - 1);
                $val.val(newQty);
                ajaxQty(id, newQty);
            });

            // Remove
            $(document).on('click', '.remove-item-btn', function() {
                const id = $(this).data('id');
                const $item = $('#item-' + id);
                $item.addClass('removing');

                $.ajax({
                    url: '/cart/' + id,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    data: {
                        _method: 'DELETE'
                    },
                    success: function(res) {
                        $item.slideUp(300, function() {
                            $(this).remove();
                            if ($('#cart-items-list .cart-item').length === 0) location
                                .reload();
                        });
                        updateTotals(res.total);
                        const cur = parseInt($('#cart-count').text());
                        $('#cart-count').text(Math.max(0, cur - 1));
                    }
                });
            });
        });
    </script>
@endpush
