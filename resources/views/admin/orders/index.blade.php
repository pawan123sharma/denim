@extends('layouts.app')
@section('title', 'Orders — Admin')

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

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        @media(max-width: 900px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .customer-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .customer-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            font-size: 0.85rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .customer-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.875rem;
        }

        .customer-email {
            font-size: 0.75rem;
            color: var(--gray-light);
        }

        /* INLINE STATUS */
        .status-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-select {
            padding: 6px 10px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.8rem;
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            background: var(--white);
            cursor: pointer;
            transition: var(--transition);
        }

        .status-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .status-save-btn {
            padding: 6px 12px;
            background: var(--primary-light);
            color: var(--primary-dark);
            border: none;
            border-radius: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .status-save-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        .status-saved-msg {
            font-size: 0.75rem;
            color: var(--success);
            font-weight: 700;
            display: none;
            align-items: center;
            gap: 4px;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 0.78rem;
            font-weight: 700;
            background: var(--bg-2);
            color: var(--dark-3);
            transition: var(--transition);
        }

        .view-btn:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .table-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            background: var(--bg);
        }
    </style>
@endsection

@section('content')
    <div class="admin-tabs">
        <a href="/admin/products" class="admin-tab"><i class="fa-solid fa-box"></i> Products</a>
        <a href="/admin/orders" class="admin-tab active"><i class="fa-solid fa-receipt"></i> Orders</a>
    </div>

    {{-- STATS --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-receipt"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Order::count() }}</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Order::where('status', 'Pending')->count() }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-truck"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Order::where('status', 'Shipped')->count() }}</div>
                <div class="stat-label">Shipped</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Order::where('status', 'Delivered')->count() }}</div>
                <div class="stat-label">Delivered</div>
            </div>
        </div>
    </div>

    <div class="page-header">
        <div class="page-header-left">
            <h1>Orders</h1>
            <p>Manage and update customer orders</p>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <div style="font-weight:800;color:var(--dark)">#{{ $order->id }}</div>
                                <div style="font-size:0.75rem;color:var(--gray-light)">{{ $order->items->count() }} item(s)
                                </div>
                            </td>
                            <td>
                                <div class="customer-cell">
                                    <div class="customer-avatar">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="customer-name">{{ $order->user->name }}</div>
                                        <div class="customer-email">{{ $order->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><strong style="font-size:0.95rem">${{ number_format($order->total, 2) }}</strong></td>
                            <td>
                                <div style="font-size:0.875rem;color:var(--dark-2)">
                                    {{ $order->created_at->format('M d, Y') }}</div>
                                <div style="font-size:0.75rem;color:var(--gray-light)">
                                    {{ $order->created_at->format('g:i A') }}</div>
                            </td>
                            <td>
                                <div class="status-cell" data-order="{{ $order->id }}">
                                    <select class="status-select">
                                        @foreach (['Pending', 'Shipped', 'Delivered', 'Cancelled'] as $s)
                                            <option value="{{ $s }}"
                                                {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <button class="status-save-btn"><i class="fa-solid fa-check"></i> Save</button>
                                    <span class="status-saved-msg"><i class="fa-solid fa-circle-check"></i> Saved!</span>
                                </div>
                            </td>
                            <td style="text-align:right">
                                <a href="/admin/orders/{{ $order->id }}" class="view-btn">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:60px;color:var(--gray-light)">
                                <i class="fa-solid fa-receipt"
                                    style="font-size:2rem;display:block;margin-bottom:12px;color:var(--border)"></i>
                                No orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $orders->links() }}</div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const csrf = $('meta[name="csrf-token"]').attr('content');

            $(document).on('click', '.status-save-btn', function() {
                const $cell = $(this).closest('.status-cell');
                const orderId = $cell.data('order');
                const status = $cell.find('.status-select').val();
                const $btn = $(this);
                const $msg = $cell.find('.status-saved-msg');

                $btn.prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin"></i>');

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
                            '<i class="fa-solid fa-check"></i> Save');
                        $msg.css('display', 'inline-flex').delay(2500).fadeOut(400);
                    },
                    error: function() {
                        $btn.prop('disabled', false).html(
                            '<i class="fa-solid fa-check"></i> Save');
                        alert('Failed to update status.');
                    }
                });
            });
        });
    </script>
@endpush
