<div>

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ __('Dashboard') }}</h4>
        </div>
    </div>

    <!-- start row -->
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="row g-3">

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-14 mb-1">{{ __('Total Products') }}</div>
                            </div>

                            <div class="d-flex align-items-baseline mb-2">
                                <div class="fs-22 mb-0 me-2 fw-semibold text-black">{{ $productCount }}</div>
                                <div class="me-auto">
                                    <a href="{{ route('products.list') }}"
                                        class="{{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }} fs-13">
                                        {{ __(':count low on stock', ['count' => $lowStockCount]) }}
                                    </a>
                                </div>
                            </div>
                            <div id="spark-units" class="apex-charts" wire:ignore></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-14 mb-1">{{ __('Total Customers') }}</div>
                            </div>

                            <div class="d-flex align-items-baseline mb-2">
                                <div class="fs-22 mb-0 me-2 fw-semibold text-black">{{ $customerCount }}</div>
                                <div class="me-auto">
                                    <span class="text-primary fs-13">
                                        <bdi dir="ltr">+{{ $newCustomers }}</bdi>
                                        {{ __('new in :days days', ['days' => \App\Services\DashboardMetrics::TREND_DAYS]) }}
                                    </span>
                                </div>
                            </div>
                            <div id="spark-customers" class="apex-charts" wire:ignore></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-14 mb-1">{{ __('Total Sales') }}</div>
                            </div>

                            <div class="d-flex align-items-baseline mb-2">
                                <div class="fs-22 mb-0 me-2 fw-semibold text-black">${{ number_format($salesTotal, 2) }}
                                </div>
                                <div class="me-auto">
                                    @include('livewire.partials.trend', ['change' => $changes['sales'], 'upIsGood' => true])
                                </div>
                            </div>
                            <div id="spark-sales" class="apex-charts" wire:ignore></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-14 mb-1">{{ __('Total Returns') }}</div>
                            </div>

                            <div class="d-flex align-items-baseline mb-2">
                                <div class="fs-22 mb-0 me-2 fw-semibold text-black">
                                    ${{ number_format($returnsTotal, 2) }}</div>
                                <div class="me-auto">
                                    @include('livewire.partials.trend', ['change' => $changes['returns'], 'upIsGood' => false])
                                </div>
                            </div>
                            <div id="spark-returns" class="apex-charts" wire:ignore></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- end sales -->
    </div> <!-- end row -->

    <!-- Start Monthly Sales -->
    <div class="row">
        <div class="col-md-6 col-xl-8">
            <div class="card">

                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                            <i data-feather="bar-chart" class="widgets-icons"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ __('Monthly Sales') }}</h5>
                    </div>
                </div>

                <div class="card-body">
                    <div id="monthly-sales" class="apex-charts" wire:ignore></div>
                </div>

            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card overflow-hidden">

                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                            <i data-feather="shopping-cart" class="widgets-icons"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ __('Top Selling Products') }}</h5>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-traffic mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('Product') }}</th>
                                    <th>{{ __('Sales') }}</th>
                                    <th colspan="2">{{ __('Share') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $maxQuantity = collect($topSellingProducts)->max('quantity') ?: 1;
                                @endphp
                                @foreach ($topSellingProducts as $product)
                                    @php
                                        $percentage = round(($product['quantity'] / $maxQuantity) * 100, 2);
                                    @endphp
                                    <tr>
                                        <td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;"
                                            title="{{ $product['name'] }}">
                                            {{ $product['name'] }}
                                        </td>
                                        <td>{{ $product['quantity'] }}</td>
                                        <td class="w-50">
                                            <div class="progress progress-md mt-0">
                                                <div class="progress-bar bg-primary"
                                                    style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <!-- End Monthly Sales -->

    <div class="row">
        <div class="col-md-6 col-xl-6">
            <div class="card overflow-hidden">

                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                            <i data-feather="rotate-ccw" class="widgets-icons"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ __('Recent Returns') }}</h5>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-traffic mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('Reference No') }}</th>
                                    <th>{{ __('Return Date') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Total Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentReturns as $return)
                                    <tr>
                                        <td>{{ $return->reference_no }}</td>
                                        <td>{{ $return->return_date->format('Y-m-d') }}</td>
                                        <td>{{ $return->customer?->name ?? __('N/A') }}</td>
                                        <td>${{ number_format($return->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ __('No recent returns found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-6">
            <div class="card overflow-hidden">

                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                            <i data-feather="dollar-sign" class="widgets-icons"></i>
                        </div>
                        <h5 class="card-title mb-0">{{ __('Recent Sales') }}</h5>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-traffic mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('Ref No') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th class="text-end">{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSales as $sale)
                                    <tr>
                                        <td>
                                            <a href="{{ route('sales.show', $sale->id) }}" class="text-primary">
                                                {{ $sale->reference_no }}
                                            </a>
                                        </td>
                                        <td>{{ $sale->customer?->name ?? __('Walk-in') }}</td>
                                        <td>{{ $sale->sale_date->translatedFormat('d M Y') }}</td>
                                        <td class="text-end">
                                            ${{ number_format($sale->items->sum('total'), 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">{{ __('No recent sales found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
        </div>
    </div>
    @push('script')
        <script>
            window.dashboardData = {{ \Illuminate\Support\Js::from([
                'monthlySales' => $monthlySales,
                'sparklines' => $sparklines,
                'labels' => ['revenue' => __('Revenue')],
            ]) }};
        </script>
        @vite(['resources/js/dashboard.js'])
    @endpush
