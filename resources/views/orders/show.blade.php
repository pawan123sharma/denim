@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' — DENIM Store')

@section('styles')
    <style>
        .order-detail-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 28px;
            align-items: flex-start;
            max-width: 1000px;
        }

        @media(max-width: 768px) {
            .order-detail-grid {
                grid-template-columns: 1fr;
            }
        }

        /* STATUS TRACKER */
        .status-tracker {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 28px;
            margin-bottom: 24px;
        }

        .tracker-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 20px;
        }

        .tracker-steps {
            display: flex;
            align-items: center;
        }

        .tracker-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            flex: 1;
        }

        .tracker-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border: 2px solid var(--border);
            background: var(--white);
            color: var(--gray-light);
            transition: var(--transition);
        }

        .tracker-circle.done {
            background: var(--success);
            border-color: var(--success);
            color: #fff;
        }

        .tracker-circle.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
        }

        .tracker-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-light);
            text-align: center;
        }

        .tracker-label.done {
            color: var(--success);
        }

        .tracker-label.active {
            color: var(--primary);
        }

        .tracker-line {
            flex: 1;
            height: 2px;
            background: var(--border);
            margin: 0 4px;
            margin-bottom: 28px;
        }

        .tracker-line.done {
            background: var(--success);
        }

        /* ITEMS */
        .items-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .items-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .items-card-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
        }

        .order-item-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
            border-bottom: 1px solid #f8fafc;
        }

        .order-item-row:last-child {
            border-bottom: none;
        }

        .item-img {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f0f4ff, #e8eeff);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-img i {
            color: #c7d2fe;
            font-size: 1.5rem;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 0.95rem;
            margin-bottom: 4px;
        }

        .item-tags {
            display: flex;
            gap: 6px;
        }

        .item-tag {
            background: var(--bg-2);
            color: var(--gray);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .item-price {
            font-weight: 800;
            color: var(--dark);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .items-total {
            padding: 16px 24px;
            background: var(--bg);
            border-top: 2px solid var(--border);
            display: flex;
            justify-content: space-between;
            font-size: 1.05rem;
            font-weight: 900;
            color: var(--dark);
        }

        /* SIDEBAR */
        .order-info-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .order-info-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--dark);
        }

        .order-info-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
        }

        .order-info-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .info-block .info-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 5px;
        }

        .info-block .info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
        }

        .info-block .info-sub {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .info-block .info-address {
            font-size: 0.875rem;
            color: var(--dark-2);
            line-height: 1.6;
            font-weight: 400;
        }
    </style>
@endsection

@section('content')
    <a href="/orders" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>

    <div class="page-header">
        <div class="page-header-left">
            <h1>Order #{{ $order->id }}</h1>
            <p>Placed on {{ $order->created_at->format('F d, Y at g:i A') }}</p>
        </div>
        <span class="badge badge-{{ strtolower($order->status) }}"
            style="font-size:0.85rem;padding:8px 16px;">{{ $order->status }}</span>
    </div>

    {{-- STATUS TRACKER --}}
    @php
        $steps = ['Pending', 'Shipped', 'Delivered'];
        $currentIdx = array_search($order->status, $steps);
        if ($currentIdx === false) {
            $currentIdx = -1;
        }
    @endphp
    @if ($order->status !== 'Cancelled')
        <div class="status-tracker">
            <div class="tracker-title"><i class="fa-solid fa-route"></i> Order Progress</div>
            <div class="tracker-steps">
                @foreach ($steps as $i => $step)
                    <div class="tracker-step">
                        <div class="tracker-circle {{ $i < $currentIdx ? 'done' : ($i === $currentIdx ? 'active' : '') }}">
                            @if ($i < $currentIdx)
                                <i class="fa-solid fa-check"></i>
                            @elseif($i === $currentIdx)
                                <i class="fa-solid fa-circle-dot"></i>
                            @else
                                <i class="fa-regular fa-circle"></i>
                            @endif
                        </div>
                        <span
                            class="tracker-label {{ $i < $currentIdx ? 'done' : ($i === $currentIdx ? 'active' : '') }}">{{ $step }}</span>
                    </div>
                    @if (!$loop->last)
                        <div class="tracker-line {{ $i < $currentIdx ? 'done' : '' }}"></div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <div class="order-detail-grid">
        <div>
            <div class="items-card">
                <div class="items-card-header">
                    <i class="fa-solid fa-box" style="color:var(--primary)"></i>
                    <h2>Order Items ({{ $order->items->count() }})</h2>
                </div>
                @foreach ($order->items as $item)
                    <div class="order-item-row">
                        <div class="item-img">
                            @if ($item->product->primaryImage)
                                <img src="{{ Storage::url($item->product->primaryImage->path) }}" alt="">
                            @else
                                <i class="fa-solid fa-shirt"></i>
                            @endif
                        </div>
                        <div class="item-info">
                            <div class="item-name">{{ $item->product->name }}</div>
                            <div class="item-tags">
                                <span class="item-tag">{{ $item->size }}</span>
                                <span class="item-tag">{{ $item->color }}</span>
                                <span class="item-tag">×{{ $item->quantity }}</span>
                            </div>
                        </div>
                        <div class="item-price">${{ number_format($item->price * $item->quantity, 2) }}</div>
                    </div>
                @endforeach
                <div class="items-total">
                    <span>Order Total</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="order-info-card">
            <div class="order-info-header">
                <h2><i class="fa-solid fa-circle-info"></i> Order Details</h2>
            </div>
            <div class="order-info-body">
                <div class="info-block">
                    <div class="info-label">Order ID</div>
                    <div class="info-value">#{{ $order->id }}</div>
                </div>
                <div class="info-block">
                    <div class="info-label">Status</div>
                    <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
                </div>
                <div class="info-block">
                    <div class="info-label">Order Date</div>
                    <div class="info-value">{{ $order->created_at->format('M d, Y') }}</div>
                    <div class="info-sub">{{ $order->created_at->format('g:i A') }}</div>
                </div>
                <div class="info-block">
                    <div class="info-label">Shipping Address</div>
                    <div class="info-address">{{ $order->shipping_address }}</div>
                </div>
                <div class="info-block">
                    <div class="info-label">Payment</div>
                    <div class="info-value" style="color:var(--success)"><i class="fa-solid fa-check-circle"></i> Simulated
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
