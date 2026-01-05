<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategoryService
{



    public function getAllCategories()
    {
        return Category::orderBy('name', 'asc')->get();
    }

    public function getCategoryIncome()
    {
        return Category::where('type', 'income')->orderBy('name', 'asc')->get();
    }
    public function getCategoryExpense()
    {
        return Category::where('type', 'expense')->orderBy('name', 'asc')->get();
    }

    public function createCategory(array $data)
    {
        // check if category with same name and type exists
        $exists = Category::where('name', $data['name'])
            ->where('type', $data['type'])
            ->exists();

        if ($exists) {
            throw new \InvalidArgumentException('Category with the same name and type already exists');
        }
        return DB::transaction(function () use ($data) {
            return Category::create($data);
        });
    }


    public function updateCategory(Category $category, array $data)
    {
        // check if category with same name and type exists excluding current category
        $exists = Category::where('name', $data['name'])
            ->where('type', $data['type'])
            ->where('id', '!=', $category->id)
            ->exists();

        if ($exists) {
            throw new \InvalidArgumentException('Category with the same name and type already exists');
        }

        return DB::transaction(function () use ($category, $data) {
            $category->update($data);
            return $category;
        });
    }


    public function deleteCategory(Category $category)
    {
        return DB::transaction(function () use ($category) {
            // Check if category has transactions
            if ($category->transactions()->count() > 0) {
                throw new \Exception('Cannot delete category with existing transactions');
            }

            return $category->delete();
        });
    }
}

