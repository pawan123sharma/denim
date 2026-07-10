@extends('layouts.app')
@section('title', ($product ? 'Edit' : 'New') . ' Product — Admin')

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

        .form-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: flex-start;
        }

        @media(max-width: 900px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .form-section-body {
                padding: 16px;
            }

            .admin-tabs {
                overflow-x: auto;
            }
        }

        background: var(--white);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        margin-bottom: 20px;
        }

        .form-section-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg);
        }

        .form-section-header .section-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .form-section-header h3 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
        }

        .form-section-body {
            padding: 24px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 20px;
        }

        @media(max-width: 600px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        /* CHIP SELECTOR */
        .chip-selector {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip-input {
            display: none;
        }

        .chip-label {
            padding: 7px 15px;
            border: 2px solid var(--border);
            border-radius: 9px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            color: var(--dark-3);
            user-select: none;
        }

        .chip-label:hover {
            border-color: #a5b4fc;
            color: var(--primary);
        }

        .chip-input:checked+.chip-label {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* TOGGLE */
        .toggle-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
        }

        .toggle-info h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
        }

        .toggle-info p {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 2px;
        }

        .toggle-switch {
            position: relative;
            width: 48px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: var(--border);
            border-radius: 26px;
            transition: var(--transition);
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fff;
            left: 3px;
            top: 3px;
            transition: var(--transition);
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .toggle-switch input:checked+.toggle-slider {
            background: var(--primary);
        }

        .toggle-switch input:checked+.toggle-slider::before {
            transform: translateX(22px);
        }

        /* IMAGE UPLOAD */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 32px 20px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            background: var(--bg);
            position: relative;
        }

        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .upload-zone input {
            display: none;
        }

        .upload-zone-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .upload-zone h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .upload-zone p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .upload-zone .browse-link {
            color: var(--primary);
            font-weight: 700;
        }

        .preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .preview-item {
            position: relative;
        }

        .preview-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--border);
        }

        .preview-item .del-btn {
            position: absolute;
            top: -6px;
            right: -6px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--danger);
            color: #fff;
            border: 2px solid #fff;
            font-size: 0.65rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .preview-item .del-btn:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        /* SIDEBAR */
        .sidebar-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .sidebar-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: var(--bg);
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--dark-3);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sidebar-card-body {
            padding: 20px;
        }

        .publish-btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .publish-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
        }

        .cancel-btn {
            width: 100%;
            padding: 11px;
            background: var(--white);
            color: var(--dark-3);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .cancel-btn:hover {
            background: var(--bg-2);
        }

        .price-preview {
            background: linear-gradient(135deg, #0f172a, #1e1b4b);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 16px;
        }

        .price-preview-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 6px;
        }

        .price-preview-val {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div class="admin-tabs">
        <a href="/admin/products" class="admin-tab active"><i class="fa-solid fa-box"></i> Products</a>
        <a href="/admin/orders" class="admin-tab"><i class="fa-solid fa-receipt"></i> Orders</a>
    </div>

    <a href="/admin/products" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Products</a>

    <div class="page-header">
        <div class="page-header-left">
            <h1>{{ $product ? 'Edit Product' : 'New Product' }}</h1>
            <p>{{ $product ? 'Update product details and inventory' : 'Add a new product to your catalog' }}</p>
        </div>
    </div>

    <form method="POST" action="{{ $product ? '/admin/products/' . $product->id : '/admin/products' }}"
        enctype="multipart/form-data" id="product-form">
        @csrf
        @if ($product)
            @method('PUT')
        @endif

        <div class="form-layout">
            {{-- LEFT --}}
            <div>
                {{-- BASIC INFO --}}
                <div class="form-section">
                    <div class="form-section-header">
                        <div class="section-icon"><i class="fa-solid fa-tag"></i></div>
                        <h3>Basic Information</h3>
                    </div>
                    <div class="form-section-body">
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $product?->name) }}" placeholder="e.g. Classic Slim Fit Jeans"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe the product in detail...">{{ old('description', $product?->description) }}</textarea>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-control" required>
                                    @foreach (['Jeans', 'Jackets', 'Shirts', 'Shorts', 'Skirts', 'Other'] as $cat)
                                        <option value="{{ $cat }}"
                                            {{ old('category', $product?->category) === $cat ? 'selected' : '' }}>
                                            {{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" min="0"
                                    value="{{ old('stock', $product?->stock ?? 0) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- VARIANTS --}}
                <div class="form-section">
                    <div class="form-section-header">
                        <div class="section-icon"><i class="fa-solid fa-swatchbook"></i></div>
                        <h3>Sizes & Colors</h3>
                    </div>
                    <div class="form-section-body">
                        <div class="form-group">
                            <label class="form-label">Available Sizes</label>
                            <div class="chip-selector">
                                @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', '26', '28', '30', '32', '34', '36', '38'] as $size)
                                    <input type="checkbox" class="chip-input" id="sz-{{ $size }}" name="sizes[]"
                                        value="{{ $size }}"
                                        {{ in_array($size, old('sizes', $product?->sizes ?? [])) ? 'checked' : '' }}>
                                    <label class="chip-label" for="sz-{{ $size }}">{{ $size }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Colors <span
                                    style="color:var(--gray-light);font-weight:400;text-transform:none">(comma-separated)</span></label>
                            <input type="text" id="colors-text" class="form-control"
                                value="{{ old('colors_raw', $product ? implode(', ', $product->colors) : '') }}"
                                placeholder="e.g. Black, Indigo Blue, Light Wash">
                            <div class="form-hint">Separate multiple colors with commas</div>
                            <div id="colors-hidden"></div>
                        </div>
                    </div>
                </div>

                {{-- IMAGES --}}
                <div class="form-section">
                    <div class="form-section-header">
                        <div class="section-icon"><i class="fa-solid fa-images"></i></div>
                        <h3>Product Images</h3>
                    </div>
                    <div class="form-section-body">
                        <div class="upload-zone" id="upload-zone">
                            <input type="file" id="img-input" name="images[]" multiple accept="image/*">
                            <div class="upload-zone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <h4>Drop images here or <span class="browse-link">browse</span></h4>
                            <p>JPG, PNG, WebP — max 2MB each</p>
                        </div>
                        <div class="preview-grid" id="new-previews"></div>

                        @if ($product && $product->images->isNotEmpty())
                            <div style="margin-top:20px">
                                <div
                                    style="font-size:0.75rem;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px">
                                    Current Images
                                </div>
                                <div class="preview-grid">
                                    @foreach ($product->images as $img)
                                        <div class="preview-item" id="eimg-{{ $img->id }}">
                                            <img src="{{ Storage::url($img->path) }}" alt="">
                                            <button type="button" class="del-btn"
                                                onclick="deleteImg({{ $img->id }}, {{ $product->id }})">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <div>
                {{-- PRICE --}}
                <div class="sidebar-card">
                    <div class="sidebar-card-header"><i class="fa-solid fa-dollar-sign"></i> Pricing</div>
                    <div class="sidebar-card-body">
                        <div class="price-preview">
                            <div class="price-preview-label">Price Preview</div>
                            <div class="price-preview-val" id="price-preview">$0.00</div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Price (USD)</label>
                            <input type="number" name="price" id="price-input" class="form-control" step="0.01"
                                min="0" value="{{ old('price', $product?->price) }}" placeholder="0.00" required>
                        </div>
                    </div>
                </div>

                {{-- VISIBILITY --}}
                <div class="sidebar-card">
                    <div class="sidebar-card-header"><i class="fa-solid fa-eye"></i> Visibility</div>
                    <div class="sidebar-card-body">
                        <div class="toggle-wrap">
                            <div class="toggle-info">
                                <h4>Active in Shop</h4>
                                <p>Visible to customers</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                    {{ old('is_active', $product?->is_active ?? true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- PUBLISH --}}
                <div class="sidebar-card">
                    <div class="sidebar-card-header"><i class="fa-solid fa-rocket"></i> Publish</div>
                    <div class="sidebar-card-body">
                        <button type="submit" class="publish-btn">
                            <i class="fa-solid fa-{{ $product ? 'floppy-disk' : 'plus' }}"></i>
                            {{ $product ? 'Save Changes' : 'Create Product' }}
                        </button>
                        <a href="/admin/products" class="cancel-btn">
                            <i class="fa-solid fa-xmark"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(function() {
            // Price preview
            function updatePrice() {
                const v = parseFloat($('#price-input').val()) || 0;
                $('#price-preview').text('$' + v.toFixed(2));
            }
            $('#price-input').on('input', updatePrice);
            updatePrice();

            // Upload zone click
            $('#upload-zone').on('click', function() {
                $('#img-input').click();
            });

            // Drag & drop
            $('#upload-zone').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('drag-over');
            }).on('dragleave drop', function(e) {
                e.preventDefault();
                $(this).removeClass('drag-over');
                if (e.type === 'drop') {
                    $('#img-input')[0].files = e.originalEvent.dataTransfer.files;
                    $('#img-input').trigger('change');
                }
            });

            // Preview new images
            $('#img-input').on('change', function() {
                $('#new-previews').empty();
                $.each(this.files, function(i, file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#new-previews').append(
                            '<div class="preview-item"><img src="' + e.target.result +
                            '"></div>'
                        );
                    };
                    reader.readAsDataURL(file);
                });
            });

            // Sync colors on submit
            $('#product-form').on('submit', function() {
                $('#colors-hidden').empty();
                $('#colors-text').val().split(',').forEach(function(c) {
                    const v = c.trim();
                    if (v) $('#colors-hidden').append(
                        '<input type="hidden" name="colors[]" value="' + v + '">');
                });
            });
        });

        function deleteImg(imgId, productId) {
            if (!confirm('Remove this image?')) return;
            $.ajax({
                url: '/admin/products/' + productId + '/images/' + imgId,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    _method: 'DELETE'
                },
                success: function() {
                    $('#eimg-' + imgId).fadeOut(300, function() {
                        $(this).remove();
                    });
                }
            });
        }
    </script>
@endpush
