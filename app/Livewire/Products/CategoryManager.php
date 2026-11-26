<?php

namespace App\Livewire\Products;

use App\Models\Category;
use Livewire\Component;

class CategoryManager extends Component
{
    public $categories;

    public $category_id;

    public $isEdit = false;

    public $name;

    public $code;

    public $selectedCategories = [];

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $this->categories = Category::all();
    }

    public function save()
    {
        $this->authorize(...$this->category_id ? ['update', Category::findOrFail($this->category_id)] : ['create', Category::class]);

        $isUpdating = (bool) $this->category_id;

        $this->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:categories,code,'.$this->category_id,
        ]);

        Category::updateOrCreate(
            ['id' => $this->category_id],
            [
                'name' => $this->name,
                'code' => $this->code,
            ]
        );

        $this->reset(['name', 'code', 'category_id', 'isEdit']);
        $this->loadCategories();
        $this->dispatch('hide-category-modal');

        session()->flash(
            'message',
            $isUpdating
                ? __('messages.category.updated')
                : __('messages.category.created')
        );
    }

    public function deleteSelected()
    {
        if (count($this->selectedCategories) > 0) {
            $categories = Category::whereIn('id', $this->selectedCategories)->get();
            $categories->each(fn (Category $category) => $this->authorize('delete', $category));
            Category::whereKey($categories->modelKeys())->delete();
            $this->selectedCategories = [];
            $this->loadCategories();
            session()->flash('message', __('messages.category.bulk_deleted'));
        }
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('update', $category);

        $this->category_id = $category->id;
        $this->name = $category->name;
        $this->code = $category->code;
        $this->isEdit = true;

        $this->dispatch('show-category-modal');
    }

    public function resetForm()
    {
        $this->reset(['name', 'code', 'category_id', 'isEdit']);
    }

    public function render()
    {
        return view('livewire.products.category-manager', [
            'categories' => $this->categories,
        ]);
    }
}
