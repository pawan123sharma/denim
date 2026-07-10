@extends('layouts.app')
@section('title', 'My Orders — DENIM Store')

@section('styles')
    <style>
        .orders-header {
            margin-bottom: 28px;
        }

        .orders-header h1 {
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .orders-header p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .order-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 16px;
            transition: var(--transition);
        }

        .order-card:hover {
            box-shadow: var(--shadow);
            border-color: #c7d2fe;
        }

        .order-card-header {
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f8fafc;
            flex-wrap: wrap;
            gap: 12px;
        }

        .order-id-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .order-id-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .order-id-text {
            font-weight: 800;
            color: var(--dark);
            font-size: 1rem;
        }

        .order-date {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .order-header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .order-total-big {
            font-size: 1.15rem;
            font-weight: 900;
            color: var(--dark);
        }

        .order-card-body {
            padding: 16px 24px;
        }

        .order-items-preview {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .order-item-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            color: var(--dark-2);
            padding: 6px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .order-item-line:last-child {
            border-bottom: none;
        }

        .order-item-line .item-meta {
            color: var(--gray-light);
            font-size: 0.8rem;
            margin-left: 6px;
        }

        .order-item-line .item-price {
            font-weight: 700;
            color: var(--dark);
        }

        .order-card-footer {
            padding: 12px 16px;
            background: var(--bg);
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        @media(max-width: 600px) {
            .order-card-header {
                padding: 14px 16px;
            }

            .order-card-body {
                padding: 12px 16px;
            }

            .order-id-icon {
                display: none;
            }

            .order-total-big {
                font-size: 1rem;
            }

            .orders-header h1 {
                font-size: 1.3rem;
            }

            .order-address {
                display: none;
            }

            .view-order-btn {
                width: 100%;
                justify-content: center;
            }
        }

        .order-address {
            font-size: 0.8rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .view-order-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            font-size: 0.875rem;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 8px;
            background: var(--primary-light);
            transition: var(--transition);
        }

        .view-order-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        /* EMPTY */
        .empty-orders {
            text-align: center;
            padding: 80px 40px;
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        .empty-orders-icon {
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

        .empty-orders h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-orders p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 28px;
        }
    </style>
@endsection

@section('content')
    <div class="orders-header">
        <h1><i class="fa-solid fa-bag-shopping" style="color:var(--primary)"></i> My Orders</h1>
        <p>Track and manage all your orders</p>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-orders">
            <div class="empty-orders-icon"><i class="fa-solid fa-bag-shopping"></i></div>
            <h2>No orders yet</h2>
            <p>You haven't placed any orders. Start shopping to see them here!</p>
            <a href="/shop" class="btn btn-primary btn-lg"><i class="fa-solid fa-store"></i> Start Shopping</a>
        </div>
    @else
        @foreach ($orders as $order)
            <div class="order-card">
                <div class="order-card-header">
                    <div class="order-id-group">
                        <div class="order-id-icon"><i class="fa-solid fa-receipt"></i></div>
                        <div>
                            <div class="order-id-text">Order #{{ $order->id }}</div>
                            <div class="order-date"><i class="fa-regular fa-calendar"></i>
                                {{ $order->created_at->format('M d, Y · g:i A') }}</div>
                        </div>
                    </div>
                    <div class="order-header-right">
                        <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
                        <span class="order-total-big">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
                <div class="order-card-body">
                    <div class="order-items-preview">
                        @foreach ($order->items->take(3) as $item)
                            <div class="order-item-line">
                                <span>
                                    <i class="fa-solid fa-shirt" style="color:var(--primary);margin-right:6px"></i>
                                    {{ $item->product->name }}
                                    <span class="item-meta">({{ $item->size }}, {{ $item->color }})
                                        ×{{ $item->quantity }}</span>
                                </span>
                                <span class="item-price">${{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                        @if ($order->items->count() > 3)
                            <div style="font-size:0.8rem;color:var(--gray);padding:4px 0;">
                                +{{ $order->items->count() - 3 }} more item(s)
                            </div>
                        @endif
                    </div>
                </div>
                <div class="order-card-footer">
                    <div class="order-address">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ Str::limit($order->shipping_address, 55) }}
                    </div>
                    <a href="/orders/{{ $order->id }}" class="view-order-btn">
                        View Details <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @endforeach
    @endif
@endsection
