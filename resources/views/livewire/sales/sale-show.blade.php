<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ __('Sale details') }}</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="{{ route('sales.index') }}">{{ __('Sales') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Sale details') }}</li>
            </ol>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="panel-body">
                        <div class="clearfix">
                            @include('partials.company-brand')
                            <div class="float-end text-end">
                                <h4 class="fs-18">
                                    <bdi>{{ $sale->reference_no }}</bdi><br>
                                    <strong class="fs-15 fw-normal">{{ __('Sale Reference') }}</strong>
                                </h4>
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="float-start mt-3">
                                    @include('partials.company-address')
                                </div>
                                <div class="float-end mt-3 text-end">
                                    <p class="mb-0"><strong>{{ __('Sale Date:') }}</strong>
                                        {{ \Carbon\Carbon::parse($sale->sale_date)->translatedFormat('d F Y') }}</p>
                                    <p class="mt-2 mb-0"><strong>{{ __('Status:') }}</strong>
                                        <span
                                            class="badge bg-{{ match ($sale->status) { 'completed' => 'success', 'cancelled' => 'secondary', default => 'warning' } }}">
                                            {{ __(ucfirst($sale->status)) }}
                                        </span>
                                    </p>
                                    <p class="mt-2 mb-0"><strong>{{ __('Order ID:') }}</strong> #{{ $sale->id }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Sale Items Table --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive rounded-2">
                                    <table class="table mt-4 mb-4 table-centered border">
                                        <thead class="rounded-2">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('Product') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Quantity') }}</th>
                                                <th>{{ __('Unit Price') }}</th>
                                                <th>{{ __('Total') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sale->items as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->product?->name ?? '-' }}</td>
                                                    <td>{{ $item->product?->description ?? '-' }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                                    <td>${{ number_format($item->quantity * $item->unit_price, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr>
                                                <td colspan="4"></td>
                                                <td colspan="2">
                                                    <table class="table table-sm text-nowrap mb-0 table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <p class="mb-0 fs-14">{{ __('Total:') }}</p>
                                                                </td>
                                                                <td>
                                                                    <p class="mb-0 fw-medium fs-16 text-success">
                                                                        ${{ number_format($sale->items->sum(fn ($item) => $item->quantity * $item->unit_price), 2) }}
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-print-none">
                            <div class="float-end">
                                <a href="javascript:window.print()" class="btn btn-dark border-0">
                                    <i class="mdi mdi-printer me-1"></i> {{ __('Print') }}
                                </a>
                                <a href="{{ route('sales.index') }}" class="btn btn-primary">{{ __('Back to List') }}</a>
                            </div>
                            <div class="clearfix"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
