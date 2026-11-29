<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardMetrics
{
    public const TREND_DAYS = 30;

    public const CHART_MONTHS = 6;

    /**
     * Daily values for the last TREND_DAYS days, oldest first.
     *
     * @return array{sales: list<float>, returns: list<float>, units: list<int>, customers: list<int>}
     */
    public function sparklines(): array
    {
        [$from, $to] = $this->currentPeriod();
        $days = $this->days($from, $to);

        $sales = $this->dailySales($from, $to);
        $returns = $this->dailyReturns($from, $to);
        $customers = $this->dailyNewCustomers($from, $to);

        return [
            'sales' => $days->map(fn (string $day) => round((float) ($sales[$day]->total ?? 0), 2))->all(),
            'returns' => $days->map(fn (string $day) => round((float) ($returns[$day] ?? 0), 2))->all(),
            'units' => $days->map(fn (string $day) => (int) ($sales[$day]->units ?? 0))->all(),
            'customers' => $days->map(fn (string $day) => (int) ($customers[$day] ?? 0))->all(),
        ];
    }

    /**
     * Percentage change of the last TREND_DAYS days against the TREND_DAYS before,
     * or null when there is nothing to compare with.
     *
     * @return array{sales: ?float, returns: ?float}
     */
    public function changes(): array
    {
        [$from, $to] = $this->currentPeriod();
        [$previousFrom, $previousTo] = [$from->copy()->subDays(self::TREND_DAYS), $from->copy()->subDay()];

        return [
            'sales' => $this->percentChange(
                $this->dailySales($previousFrom, $previousTo)->sum('total'),
                $this->dailySales($from, $to)->sum('total'),
            ),
            'returns' => $this->percentChange(
                $this->dailyReturns($previousFrom, $previousTo)->sum(),
                $this->dailyReturns($from, $to)->sum(),
            ),
        ];
    }

    public function newCustomers(): int
    {
        return $this->dailyNewCustomers(...$this->currentPeriod())->sum();
    }

    public function lowStockProducts(): int
    {
        return Product::whereColumn('stock_quantity', '<=', 'threshold_stock')->count();
    }

    /**
     * Completed sales revenue for each of the last CHART_MONTHS months, including the current one.
     *
     * @return array{labels: list<string>, values: list<float>}
     */
    public function monthlySales(): array
    {
        $from = now()->startOfMonth()->subMonths(self::CHART_MONTHS - 1);
        $to = now()->endOfDay();

        $totals = $this->dailySales($from, $to)
            ->groupBy(fn ($row) => substr((string) $row->day, 0, 7))
            ->map(fn (Collection $rows) => $rows->sum('total'));

        $months = collect(range(0, self::CHART_MONTHS - 1))->map(fn (int $offset) => $from->copy()->addMonths($offset));

        return [
            'labels' => $months->map(fn (Carbon $month) => $month->translatedFormat('M Y'))->all(),
            'values' => $months->map(fn (Carbon $month) => round((float) ($totals[$month->format('Y-m')] ?? 0), 2))->all(),
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function currentPeriod(): array
    {
        return [now()->startOfDay()->subDays(self::TREND_DAYS - 1), now()->endOfDay()];
    }

    /**
     * @return Collection<int, string>
     */
    private function days(Carbon $from, Carbon $to): Collection
    {
        return collect(range(0, (int) $from->diffInDays($to)))
            ->map(fn (int $offset) => $from->copy()->addDays($offset)->toDateString());
    }

    /**
     * @return Collection<string, \stdClass>
     */
    private function dailySales(Carbon $from, Carbon $to): Collection
    {
        return DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereDate('sales.sale_date', '>=', $from->toDateString())
            ->whereDate('sales.sale_date', '<=', $to->toDateString())
            ->selectRaw('sales.sale_date as day, SUM(sale_items.total) as total, SUM(sale_items.quantity) as units')
            ->groupBy('sales.sale_date')
            ->get()
            ->keyBy(fn ($row) => substr((string) $row->day, 0, 10));
    }

    /**
     * @return Collection<string, float>
     */
    private function dailyReturns(Carbon $from, Carbon $to): Collection
    {
        return DB::table('sale_returns')
            ->whereDate('return_date', '>=', $from->toDateString())
            ->whereDate('return_date', '<=', $to->toDateString())
            ->selectRaw('return_date as day, SUM(total) as total')
            ->groupBy('return_date')
            ->get()
            ->mapWithKeys(fn ($row) => [substr((string) $row->day, 0, 10) => (float) $row->total]);
    }

    /**
     * @return Collection<string, int>
     */
    private function dailyNewCustomers(Carbon $from, Carbon $to): Collection
    {
        return DB::table('customers')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->mapWithKeys(fn ($row) => [substr((string) $row->day, 0, 10) => (int) $row->total]);
    }

    private function percentChange(float|int $previous, float|int $current): ?float
    {
        if ((float) $previous === 0.0) {
            return null;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }
}
