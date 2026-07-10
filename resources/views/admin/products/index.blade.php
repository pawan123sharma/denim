@extends('layouts.app')
@section('title', 'Products — Admin')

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
            cursor: pointer;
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

        @media(max-width: 480px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .admin-tabs {
                overflow-x: auto;
            }
        }

        .product-thumb-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-thumb {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f0f4ff, #e8eeff);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-thumb i {
            color: #c7d2fe;
            font-size: 1.2rem;
        }

        .product-thumb-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .product-thumb-id {
            font-size: 0.75rem;
            color: var(--gray-light);
        }

        .stock-val {
            font-weight: 700;
        }

        .stock-ok {
            color: var(--success);
        }

        .stock-low {
            color: var(--warning);
        }

        .stock-out {
            color: var(--danger);
        }

        .table-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
        }

        .action-btn-edit {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .action-btn-edit:hover {
            background: var(--primary);
            color: #fff;
        }

        .action-btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-btn-delete:hover {
            background: var(--danger);
            color: #fff;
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
        <a href="/admin/products" class="admin-tab active"><i class="fa-solid fa-box"></i> Products</a>
        <a href="/admin/orders" class="admin-tab"><i class="fa-solid fa-receipt"></i> Orders</a>
    </div>

    {{-- STATS --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-box"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Product::count() }}</div>
                <div class="stat-label">Total Products</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Product::where('is_active', true)->count() }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Product::where('stock', '<=', 5)->where('stock', '>', 0)->count() }}
                </div>
                <div class="stat-label">Low Stock</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-ban"></i></div>
            <div>
                <div class="stat-value">{{ \App\Models\Product::where('stock', 0)->count() }}</div>
                <div class="stat-label">Out of Stock</div>
            </div>
        </div>
    </div>

    <div class="page-header">
        <div class="page-header-left">
            <h1>Products</h1>
            <p>Manage your denim product catalog</p>
        </div>
        <a href="/admin/products/create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add Product
        </a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="product-thumb-cell">
                                    <div class="product-thumb">
                                        @if ($product->primaryImage)
                                            <img src="{{ Storage::url($product->primaryImage->path) }}" alt="">
                                        @else
                                            <i class="fa-solid fa-shirt"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="product-thumb-name">{{ $product->name }}</div>
                                        <div class="product-thumb-id">#{{ $product->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-category">{{ $product->category }}</span></td>
                            <td><strong style="font-size:0.95rem">${{ number_format($product->price, 2) }}</strong></td>
                            <td>
                                <span
                                    class="stock-val {{ $product->stock > 10 ? 'stock-ok' : ($product->stock > 0 ? 'stock-low' : 'stock-out') }}">
                                    @if ($product->stock === 0)
                                        <i class="fa-solid fa-ban"></i>
                                    @elseif($product->stock <= 10)
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    @else
                                        <i class="fa-solid fa-check"></i>
                                    @endif
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="/admin/products/{{ $product->id }}/edit" class="action-btn action-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form method="POST" action="/admin/products/{{ $product->id }}"
                                        onsubmit="return confirm('Delete \'{{ addslashes($product->name) }}\'?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn action-btn-delete">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:60px;color:var(--gray-light)">
                                <i class="fa-solid fa-box-open"
                                    style="font-size:2rem;display:block;margin-bottom:12px;color:var(--border)"></i>
                                No products yet. <a href="/admin/products/create"
                                    style="color:var(--primary);font-weight:600">Add your first product</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $products->links() }}</div>
    </div>
@endsection
