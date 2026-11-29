<div>
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">{{ __('Invoices') }}</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Invoices') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Invoice Details') }}</li>
            </ol>
        </div>
    </div>

    @php
        $badge = match ($invoice->status) {
            'paid' => 'success',
            'issued' => 'primary',
            'draft' => 'secondary',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    @endphp

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="panel-body">

                        <div class="clearfix">
                            <div class="float-start d-flex justify-content-center">
                                <img src="{{ asset('assets/images/logo-sm.png') }}" class="me-2" alt="{{ __('logo') }}"
                                    height="24">
                                <h4 class="mb-0 caption fw-semibold fs-18">Tapeli</h4>
                            </div>

                            <div class="float-end text-end">
                                <h4 class="fs-18 mb-1">
                                    {{ __('Invoice #') }}{{ $invoice->invoice_number }}
                                </h4>
                                <div class="text-muted">{{ __('Invoice Number') }}</div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="float-start mt-3">
                                    <address class="mb-0">
                                        <strong>{{ $invoice->customer?->name ?? __('N/A') }}</strong><br>
                                        {{ $invoice->customer?->address ?? __('No address available') }}<br>
                                        <abbr title="{{ __('Phone') }}">P:</abbr> {{ $invoice->customer?->phone ?? __('N/A') }}
                                    </address>
                                </div>

                                <div class="float-end mt-3 text-end">
                                    <p class="mb-0">
                                        <strong>{{ __('Issued Date:') }} </strong>
                                        {{ $invoice->issued_at ? \Carbon\Carbon::parse($invoice->issued_at)->translatedFormat('d M Y') : '—' }}
                                    </p>

                                    <p class="mt-2 mb-0">
                                        <strong>{{ __('Status:') }} </strong>
                                        <span
                                            class="badge bg-{{ $badge }}">{{ __(ucfirst($invoice->status)) }}</span>
                                    </p>

                                    <p class="mt-2 mb-0">
                                        <strong>{{ __('Invoice ID:') }} </strong> #{{ $invoice->id }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive rounded-2">
                                    <table class="table mt-4 mb-4 table-centered border">
                                        <thead class="table-light rounded-2">
                                            <tr>
                                                <th style="width:60px">#</th>
                                                <th>{{ __('Item') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th style="width:120px">{{ __('Quantity') }}</th>
                                                <th style="width:140px">{{ __('Unit Cost') }}</th>
                                                <th style="width:140px">{{ __('Tax') }}</th>
                                                <th style="width:160px">{{ __('Line Total') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse ($invoice->items as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->product?->name ?? '—' }}</td>
                                                    <td>{{ $item->product?->description ?? '—' }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                                                    <td>${{ number_format((float) $item->line_tax, 2) }}</td>
                                                    <td>${{ number_format((float) $item->line_total, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        {{ __('No items found for this invoice.') }}
                                                    </td>
                                                </tr>
                                            @endforelse

                                            <tr>
                                                <td colspan="5"></td>
                                                <td colspan="2">
                                                    <table class="table table-sm text-nowrap mb-0 table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <td>{{ __('Sub-total :') }}</td>
                                                                <td class="fw-medium fs-15 text-end">
                                                                    ${{ number_format((float) $invoice->subtotal, 2) }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>{{ __('Tax :') }}</td>
                                                                <td class="fw-medium fs-15 text-end">
                                                                    ${{ number_format((float) $invoice->tax_total, 2) }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>{{ __('Discount :') }}</td>
                                                                <td class="fw-medium fs-15 text-end">
                                                                    ${{ number_format((float) $invoice->discount_total, 2) }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td class="fw-bold">{{ __('Total Due :') }}</td>
                                                                <td class="fw-bold fs-16 text-success text-end">
                                                                    ${{ number_format((float) $invoice->total, 2) }}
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

                        <div class="d-print-none">
                            <div class="float-end d-flex gap-2">

                                <a href="{{ route('export', ['format' => 'pdf', 'type' => 'invoice', 'id' => $invoice->id]) }}"
                                    class="btn btn-dark border-0" target="_blank">
                                    <i class="mdi mdi-printer me-1"></i>{{ __('PDF') }}
                                </a>

                                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
                                    {{ __('Back') }}
                                </a>
                            </div>

                            <div class="clearfix"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
