<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0"> {{ $purchaseId ? __('Edit Purchase') : __('Add Purchase') }} </h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="{{ route('purchases.index') }}">{{ __('Purchases') }}</a></li>
                <li class="breadcrumb-item active"> {{ $purchaseId ? __('Edit Purchase') : __('Add Purchase') }} </li>
            </ol>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $purchaseId ? __('Edit Purchase') : __('Add Purchase') }}</h5>
            </div>
            <div class="card-body">

                @if (session()->has('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form wire:submit.prevent="save">

                    <!-- Supplier -->
                    <div class="mb-3">
                        <label for="supplier_id" class="form-label">{{ __('Supplier') }}</label>
                        <select id="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror"
                            wire:model="supplier_id">
                            <option value="">{{ __('-- Select Supplier --') }}</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Purchase Date and Reference -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="purchase_date" class="form-label">{{ __('Purchase Date') }}</label>
                            <input type="date" id="purchase_date"
                                class="form-control @error('purchase_date') is-invalid @enderror"
                                wire:model.defer="purchase_date">
                            @error('purchase_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="reference_no" class="form-label">{{ __('Reference No.') }}</label>
                            <input type="text" id="reference_no"
                                class="form-control @error('reference_no') is-invalid @enderror"
                                wire:model.defer="reference_no">
                            @error('reference_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-uppercase fw-semibold">{{ __('Items') }}</h6>

                    @if ($errors->has('items'))
                        <div class="alert alert-danger">{{ $errors->first('items') }}</div>
                    @endif

                    @foreach ($items as $index => $item)
                        <div class="row align-items-end mb-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ __('Product') }}</label>
                                <select class="form-select @error("items.$index.product_id") is-invalid @enderror"
                                    wire:model="items.{{ $index }}.product_id">
                                    <option value="">{{ __('-- Select Product --') }}</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                                @error("items.$index.product_id")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">{{ __('Quantity') }}</label>
                                <input type="number" min="1"
                                    class="form-control @error("items.$index.quantity") is-invalid @enderror"
                                    wire:model.lazy="items.{{ $index }}.quantity">
                                @error("items.$index.quantity")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">{{ __('Unit Cost') }}</label>
                                <input type="number" step="0.01" min="0"
                                    class="form-control @error("items.$index.unit_cost") is-invalid @enderror"
                                    wire:model.lazy="items.{{ $index }}.unit_cost">
                                @error("items.$index.unit_cost")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">{{ __('Total') }}</label>
                                <input type="text" class="form-control bg-light" readonly
                                    value="{{ number_format(($item['quantity'] ?? 0) * ($item['unit_cost'] ?? 0), 2) }}">
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger btn-sm"
                                    wire:click="removeItem({{ $index }})" title="{{ __('Remove Item') }}">
                                    <i class="mdi mdi-trash-can-outline"></i> {{ __('Remove') }}
                                </button>
                            </div>
                        </div>
                    @endforeach

                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm" wire:click="addItem">
                            <i class="mdi mdi-plus"></i> {{ __('Add Item') }}
                        </button>
                    </div>

                    <hr>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="mdi mdi-content-save"></i> {{ __('Save Purchase') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
