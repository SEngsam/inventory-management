<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ __('Create Sale Return') }}</h4>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">{{ __('Sale Return Form') }}</h5>
        </div>

        <div class="card-body">
            @include('partials.flash')

            <form wire:submit.prevent="save">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>{{ __('Reference No') }}</label>
                        <input type="text" class="form-control" wire:model="reference_no" readonly>
                    </div>

                    <div class="col-md-6">
                        <label>{{ __('Return Date') }}</label>
                        <input type="date" class="form-control" wire:model="return_date">
                        @error('return_date') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label>{{ __('Select Sale') }}</label>
                    <select class="form-select" wire:model="sale_id">
                        <option value="">{{ __('-- Select Sale --') }}</option>
                        @foreach ($sales as $sale)
                            <option value="{{ $sale->id }}">
                                {{ $sale->reference_no }} - {{ $sale->customer->name ?? __('No Customer') }}
                            </option>
                        @endforeach
                    </select>
                    @error('sale_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <hr>

                <h6 class="fw-semibold mb-3">{{ __('Return Items') }}</h6>

                @error('items') <div class="alert alert-danger">{{ $message }}</div> @enderror

                @foreach ($items as $index => $item)
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-5">
                            <label>{{ __('Product') }}</label>
                            <input type="text" class="form-control" value="{{ $item['product_name'] }}" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>{{ __('Quantity') }}</label>
                            <input type="number" min="0" max="{{ $item['max_quantity'] }}" class="form-control" wire:model="items.{{ $index }}.quantity">
                            <small class="text-muted">{{ __('Up to :max', ['max' => $item['max_quantity']]) }}</small>
                            @error("items.$index.quantity") <span class="text-danger d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-3">
                            <label>{{ __('Unit Price') }}</label>
                            <input type="text" class="form-control" value="{{ number_format($item['unit_price'], 2) }}" readonly>
                        </div>
                    </div>
                @endforeach

                <div class="mb-3">
                    <label>{{ __('Note') }}</label>
                    <textarea class="form-control" wire:model.defer="note" rows="3"></textarea>
                </div>

                <div class="text-end">
                    <button class="btn btn-success" type="submit">{{ __('Save Return') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
