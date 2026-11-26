<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public $selectedCustomers = [];

    public $selectAll = false;

    public function mount(): void {}

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->selectAll = false;
        $this->selectedCustomers = [];
    }

    protected function customersQuery()
    {
        return Customer::query()
            ->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('company', 'like', '%'.$this->search.'%');
            })
            ->latest();
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedCustomers = $this->customersQuery()
                ->paginate(10)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedCustomers = [];
        }
    }

    public function deleteCustomer(): void
    {

        if (! empty($this->selectedCustomers)) {
            $customers = Customer::whereIn('id', $this->selectedCustomers)->get();
            $customers->each(fn (Customer $customer) => $this->authorize('delete', $customer));
            Customer::whereKey($customers->modelKeys())->delete();

            session()->flash('message', __('messages.customer.bulk_deleted'));
            $this->selectedCustomers = [];
            $this->selectAll = false;
            $this->resetPage();
        }
    }

    public function delete($customerId): void
    {

        $customer = Customer::find($customerId);
        if ($customer) {
            $this->authorize('delete', $customer);
            $customer->delete();
            session()->flash('message', __('messages.customer.deleted'));
        }

        $this->resetPage();
    }

    public function render()
    {
        $customers = $this->customersQuery()->paginate(10);

        return view('livewire.customers.customer-list', compact('customers'));
    }
}
