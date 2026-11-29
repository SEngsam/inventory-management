<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ __('View Purchase') }}</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Purchases') }}</a></li>
                <li class="breadcrumb-item active"> {{ __('View Purchase') }}</li>
            </ol>
        </div>
    </div>
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="card-title mb-0">{{ __('Purchase #') }}{{ $purchase->reference_no }}</h5>
            <a href="{{ route('purchases.index') }}" class="btn btn-light">{{ __('← Back') }}</a>
        </div>

        <div class="card-body">
            <h6 class="mb-2">{{ __('Supplier Info') }}</h6>
            <p><strong>{{ __('Name:') }}</strong> {{ $purchase->supplier->name ?? __('N/A') }}</p>
            <p><strong>{{ __('Company:') }}</strong> {{ $purchase->supplier->company }}</p>
            <p><strong>{{ __('Phone:') }}</strong> {{ $purchase->supplier->phone }}</p>
            <p><strong>{{ __('Email:') }}</strong> {{ $purchase->supplier->email }}</p>

            <hr class="my-3" />

            <h6>{{ __('Items') }}</h6>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Qty') }}</th>
                        <th>{{ __('Unit Cost') }}</th>
                        <th>{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->name ?? __('N/A') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_cost, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="mt-3"><strong>{{ __('Status:') }}</strong>
                <span
                    class="badge bg-{{ $purchase->status === 'received' ? 'success' : ($purchase->status === 'pending' ? 'warning' : 'info') }}">
                    {{ __(ucfirst($purchase->status)) }}
                </span>
            </p>

            <p><strong>{{ __('Note:') }}</strong> {{ $purchase->note }}</p>
        </div>
    </div>

</div>
