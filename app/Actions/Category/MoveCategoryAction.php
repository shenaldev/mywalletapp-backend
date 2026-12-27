<?php

namespace App\Actions\Category;

use App\Data\MoveCategoryData;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class MoveCategoryAction
{
    /**
     * Swap the primary category with the one above or below it. All primary categories are
     * renumbered from 1, so gaps and duplicate positions get cleaned up.
     */
    public function handle(Category $category, MoveCategoryData $data): void
    {
        DB::transaction(function () use ($category, $data): void {
            $categories = Category::query()
                ->where('primary', true)
                ->ordered()
                ->lockForUpdate()
                ->get()
                ->all();

            $from = array_search($category->id, array_column($categories, 'id'), true);

            if ($from === false) {
                return;
            }

            $to = $data->direction === 'up' ? $from - 1 : $from + 1;

            if (isset($categories[$to])) {
                [$categories[$from], $categories[$to]] = [$categories[$to], $categories[$from]];
            }

            foreach ($categories as $index => $item) {
                $item->update(['sort_order' => $index + 1]);
            }
        });
    }
}
