<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function save(User $admin, array $data, ?Category $category = null): void
    {
        DB::transaction(function () use ($admin, $data, $category): void {
            $category = $category ? Category::query()->lockForUpdate()->findOrFail($category->id) : new Category;
            $before = $category->exists ? $category->only(['name', 'slug', 'active']) : null;
            $category->fill($data)->save();
            DB::table('activity_logs')->insert([
                'actor_id' => $admin->id, 'action' => $before === null ? 'category.created' : 'category.updated',
                'resource_type' => 'category', 'resource_id' => $category->id,
                'before_values' => $before === null ? null : json_encode($before, JSON_THROW_ON_ERROR),
                'after_values' => json_encode($category->only(['name', 'slug', 'active']), JSON_THROW_ON_ERROR),
                'result' => 'succeeded', 'occurred_at' => now(),
            ]);
        });
    }
}
