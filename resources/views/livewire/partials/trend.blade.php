@if ($change === null)
    <span class="text-muted fs-13">{{ __('No earlier data') }}</span>
@else
    @php($good = $change == 0 || ($change > 0) === $upIsGood)
    <span class="{{ $good ? 'text-success' : 'text-danger' }} d-inline-flex align-items-center fs-13"
        title="{{ __('Compared with the previous :days days', ['days' => \App\Services\DashboardMetrics::TREND_DAYS]) }}">
        <bdi dir="ltr">{{ $change > 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($change, 1), '0'), '.') }}%</bdi>
        <i data-feather="{{ $change >= 0 ? 'trending-up' : 'trending-down' }}" class="ms-1" style="height: 18px; width: 18px;"></i>
    </span>
@endif
