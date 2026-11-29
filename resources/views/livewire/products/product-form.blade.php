<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ $productId ? __('Edit Product') : __('Add Product') }}</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Products') }}</a></li>
                <li class="breadcrumb-item active">{{ $productId ? __('Edit Product') : __('Add Product') }}</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $productId ? __('Edit Product') : __('Add Product') }}</h5>
                </div>

                <div class="card-body">
                    @if (session()->has('message'))
                        <div class="alert alert-success">{{ session('message') }}</div>
                    @endif

                    <form wire:submit.prevent="save" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-6">
                                {{-- Product Name --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Product Name') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" wire:model.defer="name">
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- SKU --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('SKU') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" wire:model.defer="sku">
                                    @error('sku') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Product Image --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Product Image') }}</label><br>

                                    @if ($image && !$new_product_image)
                                        <img src="{{ asset('storage/' . $image) }}" width="100" class="mb-2"><br>
                                    @endif

                                    <input type="file" wire:model="new_product_image">
                                    <div wire:loading wire:target="new_product_image" class="text-muted mt-1">{{ __('Uploading...') }}</div>
                                    @error('new_product_image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Category --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Category') }} <span class="text-danger">*</span></label>
                                    <select class="form-select" wire:model.defer="category_id">
                                        <option value="">{{ __('-- Select Category --') }}</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Brand --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Brand') }}</label>
                                    <select class="form-select" wire:model.defer="brand_id">
                                        <option value="">{{ __('-- Select Brand --') }}</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('brand_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Stock Quantity --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Stock Quantity') }}</label>
                                    <input type="number" min="0" class="form-control" wire:model.defer="stock_quantity">
                                    @error('stock_quantity') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Threshold Stock --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Low Stock Threshold') }}</label>
                                    <input type="number" min="0" class="form-control" wire:model.defer="threshold_stock">
                                    <small class="text-muted">{{ __('Alert when stock is equal or below this number.') }}</small><br>
                                    @error('threshold_stock') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-lg-6">
                                {{-- Tax Value --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Tax Value') }}</label>
                                    <input type="number" min="0" step="0.01" class="form-control" wire:model.defer="tax_value">
                                    @error('tax_value') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Tax Type --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Tax Type') }}</label>
                                    <select class="form-select" wire:model.defer="tax_type">
                                        <option value="percent">{{ __('Percent') }}</option>
                                        <option value="fixed">{{ __('Fixed') }}</option>
                                    </select>
                                    @error('tax_type') <span class="text-danger">{{ $message }}</span> @enderror
                                    <small class="text-muted">
                                        {{ __('Percent = % of line subtotal, Fixed = fixed per item.') }}
                                    </small>
                                </div>

                                {{-- Price --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Price') }} <span class="text-danger">*</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control" wire:model.defer="price">
                                    @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Warranty --}}
                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" wire:model.defer="has_warranty" id="has_warranty">
                                    <label class="form-check-label" for="has_warranty">{{ __('Has Warranty') }}</label>
                                </div>

                                {{-- Warranty Period Days (shown only when has_warranty) --}}
                                @if($has_warranty)
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Warranty Period (Days)') }}</label>
                                        <input type="number" min="1" class="form-control" wire:model.defer="warranty_period_days">
                                        @error('warranty_period_days') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                {{-- Description --}}
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Description') }}</label>
                                    <textarea class="form-control" rows="3" wire:model.defer="description"></textarea>
                                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                {{-- Has IMEI Checkbox --}}
                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" wire:model.defer="has_imei" id="has_imei">
                                    <label class="form-check-label" for="has_imei">{{ __('Has IMEI / Serial Number') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success me-2">
                                {{ $productId ? __('Update') : __('Create') }}
                            </button>
                            <a href="{{ route('products.list') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
