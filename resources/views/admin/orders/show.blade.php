@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' — Admin')

@section('styles')
    <style>
        .admin-tabs {
            display: flex;
            gap: 4px;
            margin-bottom: 28px;
            background: var(--white);
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            padding: 5px;
            width: fit-content;
        }

        .admin-tab {
            padding: 8px 20px;
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .admin-tab:hover {
            color: var(--dark);
            background: var(--bg);
        }

        .admin-tab.active {
            background: var(--dark);
            color: #fff;
        }

        .order-detail-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: flex-start;
        }

        @media(max-width: 900px) {
            .order-detail-grid {
                grid-template-columns: 1fr;
            }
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
            background: var(--bg);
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
            width: 60px;
            height: 60px;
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
            font-size: 1.4rem;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 0.9rem;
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
            font-size: 0.95rem;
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
        .info-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .info-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: var(--dark);
            font-size: 0.875rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-card-body {
            padding: 20px;
        }

        .info-row {
            margin-bottom: 16px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-row .label {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 5px;
        }

        .info-row .value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
        }

        .info-row .sub {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .info-row .address-text {
            font-size: 0.875rem;
            color: var(--dark-2);
            line-height: 1.6;
            font-weight: 400;
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .customer-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            font-size: 1rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .customer-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .customer-email {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* STATUS UPDATE */
        .status-update-section {
            padding: 20px;
        }

        .status-update-section label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: block;
            margin-bottom: 8px;
        }

        .status-select-full {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background: var(--white);
            margin-bottom: 10px;
            transition: var(--transition);
        }

        .status-select-full:focus {
            outline: none;
            border-color: var(--primary);
        }

        .update-status-btn {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .update-status-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.35);
        }

        #status-feedback {
            font-size: 0.82rem;
            font-weight: 600;
            text-align: center;
            margin-top: 8px;
            min-height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        #status-feedback.success {
            color: var(--success);
        }

        #status-feedback.error {
            color: var(--danger);
        }
    </style>
@endsection

@section('content')
    <div class="admin-tabs">
        <a href="/admin/products" class="admin-tab"><i class="fa-solid fa-box"></i> Products</a>
        <a href="/admin/orders" class="admin-tab active"><i class="fa-solid fa-receipt"></i> Orders</a>
    </div>

    <a href="/admin/orders" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>

    <div class="page-header">
        <div class="page-header-left">
            <h1>Order #{{ $order->id }}</h1>
            <p>{{ $order->created_at->format('F d, Y at g:i A') }}</p>
        </div>
        <span class="badge badge-{{ strtolower($order->status) }}" id="status-badge"
            style="font-size:0.85rem;padding:8px 16px;">{{ $order->status }}</span>
    </div>

    <div class="order-detail-grid">
        {{-- ITEMS --}}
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
                            <span class="item-tag">${{ number_format($item->price, 2) }} each</span>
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

        {{-- SIDEBAR --}}
        <div>
            {{-- CUSTOMER --}}
            <div class="info-card">
                <div class="info-card-header"><i class="fa-solid fa-user"></i> Customer</div>
                <div class="info-card-body">
                    <div class="customer-info">
                        <div class="customer-avatar">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                        <div>
                            <div class="customer-name">{{ $order->user->name }}</div>
                            <div class="customer-email">{{ $order->user->email }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ORDER INFO --}}
            <div class="info-card">
                <div class="info-card-header"><i class="fa-solid fa-circle-info"></i> Order Info</div>
                <div class="info-card-body">
                    <div class="info-row">
                        <div class="label">Order Date</div>
                        <div class="value">{{ $order->created_at->format('M d, Y') }}</div>
                        <div class="sub">{{ $order->created_at->format('g:i A') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="label">Shipping Address</div>
                        <div class="address-text">{{ $order->shipping_address }}</div>
                    </div>
                    <div class="info-row">
                        <div class="label">Payment</div>
                        <div class="value" style="color:var(--success)"><i class="fa-solid fa-check-circle"></i> Simulated
                        </div>
                    </div>
                </div>
            </div>

            {{-- STATUS UPDATE --}}
            <div class="info-card">
                <div class="info-card-header"><i class="fa-solid fa-pen-to-square"></i> Update Status</div>
                <div class="status-update-section">
                    <label>New Status</label>
                    <select class="status-select-full" id="status-select">
                        @foreach (['Pending', 'Shipped', 'Delivered', 'Cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                                {{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="update-status-btn" id="update-btn" data-order="{{ $order->id }}">
                        <i class="fa-solid fa-floppy-disk"></i> Update Status
                    </button>
                    <div id="status-feedback"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const csrf = $('meta[name="csrf-token"]').attr('content');
            const badgeClasses = {
                Pending: 'badge-pending',
                Shipped: 'badge-shipped',
                Delivered: 'badge-delivered',
                Cancelled: 'badge-cancelled'
            };

            $('#update-btn').on('click', function() {
                const orderId = $(this).data('order');
                const status = $('#status-select').val();
                const $btn = $(this);
                const $fb = $('#status-feedback');

                $btn.prop('disabled', true).html(
                    '<i class="fa-solid fa-circle-notch fa-spin"></i> Updating...');

                $.ajax({
                    url: '/admin/orders/' + orderId + '/status',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf
                    },
                    data: {
                        _method: 'PATCH',
                        status: status
                    },
                    success: function() {
                        $btn.prop('disabled', false).html(
                            '<i class="fa-solid fa-floppy-disk"></i> Update Status');
                        $fb.attr('class', 'success').html(
                            '<i class="fa-solid fa-circle-check"></i> Status updated to ' +
                            status);
                        setTimeout(() => $fb.html('').attr('class', ''), 3000);

                        // Update badge
                        $('#status-badge')
                            .attr('class', 'badge ' + badgeClasses[status])
                            .css({
                                fontSize: '0.85rem',
                                padding: '8px 16px'
                            })
                            .text(status);
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(
                            '<i class="fa-solid fa-floppy-disk"></i> Update Status');
                        $fb.attr('class', 'error').html(
                            '<i class="fa-solid fa-circle-exclamation"></i> Failed. Try again.'
                            );
                    }
                });
            });
        });
    </script>
@endpush
