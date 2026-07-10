@extends('layouts.app')
@section('title', 'Checkout — DENIM Store')

@section('styles')
    <style>
        .checkout-header {
            margin-bottom: 32px;
        }

        .checkout-header h1 {
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .checkout-header p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .checkout-steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 36px;
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 20px 28px;
            overflow-x: auto;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 800;
        }

        .step.done .step-circle {
            background: var(--success);
            color: #fff;
        }

        .step.active .step-circle {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
        }

        .step.pending .step-circle {
            background: var(--bg-2);
            color: var(--gray);
        }

        .step-label {
            font-size: 0.82rem;
            font-weight: 600;
        }

        .step.done .step-label {
            color: var(--success);
        }

        .step.active .step-label {
            color: var(--primary);
        }

        .step.pending .step-label {
            color: var(--gray-light);
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: var(--border);
            margin: 0 12px;
            min-width: 40px;
        }

        .step-line.done {
            background: var(--success);
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 24px;
            align-items: flex-start;
        }

        @media(max-width: 900px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .checkout-steps {
                padding: 14px 16px;
                gap: 0;
            }

            .step-label {
                display: none;
            }

            .checkout-form-body {
                padding: 18px 16px;
            }

            .checkout-header h1 {
                font-size: 1.3rem;
            }
        }

        /* FORM CARD */
        .checkout-form-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .checkout-form-header {
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .checkout-form-header .header-icon {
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

        .checkout-form-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
        }

        .checkout-form-header p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .checkout-form-body {
            padding: 28px;
        }

        .address-textarea {
            width: 100%;
            padding: 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            resize: none;
            transition: var(--transition);
            line-height: 1.6;
        }

        .address-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .secure-notice {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.82rem;
            color: #166534;
            margin-bottom: 20px;
        }

        .secure-notice i {
            color: var(--success);
            font-size: 1rem;
        }

        .place-order-btn {
            width: 100%;
            padding: 16px;
            font-size: 1rem;
            font-weight: 800;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
        }

        .place-order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99, 102, 241, 0.45);
        }

        /* ORDER SUMMARY */
        .order-summary-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            position: sticky;
            top: 88px;
        }

        .order-summary-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--dark);
        }

        .order-summary-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
        }

        .order-summary-body {
            padding: 20px 24px;
        }

        .order-item-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .order-item-row:last-of-type {
            border-bottom: none;
        }

        .order-item-img {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: var(--bg-2);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .order-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-img i {
            color: #c7d2fe;
            font-size: 1.2rem;
        }

        .order-item-info {
            flex: 1;
            min-width: 0;
        }

        .order-item-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-item-meta {
            font-size: 0.75rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .order-item-price {
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--dark);
            flex-shrink: 0;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.1rem;
            font-weight: 900;
            color: var(--dark);
            border-top: 2px solid var(--border);
            padding-top: 16px;
            margin-top: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="checkout-header">
        <h1>Checkout</h1>
        <p>Complete your order in just a few steps</p>
    </div>

    <div class="checkout-steps">
        <div class="step done">
            <div class="step-circle"><i class="fa-solid fa-check"></i></div>
            <span class="step-label">Cart</span>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <div class="step-circle">2</div>
            <span class="step-label">Shipping</span>
        </div>
        <div class="step-line"></div>
        <div class="step pending">
            <div class="step-circle">3</div>
            <span class="step-label">Confirm</span>
        </div>
    </div>

    <div class="checkout-grid">
        <div class="checkout-form-card">
            <div class="checkout-form-header">
                <div class="header-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                    <h2>Shipping Address</h2>
                    <p>Where should we deliver your order?</p>
                </div>
            </div>
            <div class="checkout-form-body">
                <div class="secure-notice">
                    <i class="fa-solid fa-shield-halved"></i>
                    This is a simulated checkout — no real payment is processed.
                </div>
                <form method="POST" action="/orders">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Full Shipping Address</label>
                        <textarea name="shipping_address" class="address-textarea" rows="5"
                            placeholder="123 Main Street&#10;City, State 12345&#10;Country" required>{{ old('shipping_address') }}</textarea>
                        <div class="form-hint">Include street, city, state/province, ZIP code, and country.</div>
                    </div>
                    <button type="submit" class="place-order-btn">
                        <i class="fa-solid fa-check-circle"></i> Place Order
                    </button>
                </form>
            </div>
        </div>

        <div class="order-summary-card">
            <div class="order-summary-header">
                <h2><i class="fa-solid fa-receipt"></i> Order Summary</h2>
            </div>
            <div class="order-summary-body">
                @foreach ($items as $item)
                    <div class="order-item-row">
                        <div class="order-item-img">
                            @if ($item->product->primaryImage)
                                <img src="{{ Storage::url($item->product->primaryImage->path) }}" alt="">
                            @else
                                <i class="fa-solid fa-shirt"></i>
                            @endif
                        </div>
                        <div class="order-item-info">
                            <div class="order-item-name">{{ $item->product->name }}</div>
                            <div class="order-item-meta">{{ $item->size }} · {{ $item->color }} · ×{{ $item->quantity }}
                            </div>
                        </div>
                        <div class="order-item-price">${{ number_format($item->product->price * $item->quantity, 2) }}</div>
                    </div>
                @endforeach
                <div class="order-total-row">
                    <span>Total</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
