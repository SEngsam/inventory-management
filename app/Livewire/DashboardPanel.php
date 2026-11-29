<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Services\DashboardMetrics;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DashboardPanel extends Component
{
    public int $productCount = 0;

    public int $invoiceCount = 0;

    public int $customerCount = 0;

    public float $salesTotal = 0;

    public float $returnsTotal = 0;

    public $recentSales;

    public $monthlySales = [];

    public $topSellingProducts;

    public $recentReturns;

    public int $lowStockCount = 0;

    public int $newCustomers = 0;

    /** @var array{sales: ?float, returns: ?float} */
    public array $changes = ['sales' => null, 'returns' => null];

    /** @var array{sales: list<float>, returns: list<float>, units: list<int>, customers: list<int>} */
    public array $sparklines = ['sales' => [], 'returns' => [], 'units' => [], 'customers' => []];

    public function mount(DashboardMetrics $metrics)
    {

        $this->productCount = Product::count();
        $this->invoiceCount = Invoice::count();
        $this->customerCount = Customer::count();
        $this->salesTotal = (float) SaleItem::whereHas('sale', fn ($query) => $query->where('status', Sale::STATUS_COMPLETED))->sum('total');
        $this->returnsTotal = SaleReturnItem::sum('total');

        $this->monthlySales = $metrics->monthlySales();
        $this->lowStockCount = $metrics->lowStockProducts();
        $this->newCustomers = $metrics->newCustomers();
        $this->changes = $metrics->changes();
        $this->sparklines = $metrics->sparklines();

        $this->topSellingProducts = DB::table('sale_items')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->selectRaw('products.name, SUM(sale_items.quantity) as quantity')
            ->groupBy('sale_items.product_id', 'products.name')
            ->orderByDesc('quantity')
            ->limit(7)
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'quantity' => (int) $row->quantity])
            ->all();

        $this->recentSales = Sale::with('customer')
            ->latest('sale_date')
            ->take(10)
            ->get();

        $this->recentReturns = SaleReturn::with('customer')
            ->latest('return_date')
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard-panel');
    }
}
