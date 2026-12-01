<?php

namespace App\Support;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * In-memory view of the (small) category tree: resolves URL paths and
 * ancestry without extra queries. Bound as a singleton and rebuilt from cache.
 */
final class CategoryTree
{
    /** @var Collection<int, Category> */
    private Collection $categories;

    /** @var array<int, string> */
    private array $paths = [];

    public function __construct()
    {
        $this->categories = Cache::rememberForever(
            SiteCache::CATEGORIES,
            fn () => Category::with('media')->orderBy('sort')->get(),
        )->keyBy('id');

        foreach ($this->categories as $category) {
            $this->paths[$category->id] = $this->buildPath($category);
        }
    }

    public function find(?int $id): ?Category
    {
        return $id ? $this->categories->get($id) : null;
    }

    public function findByPath(string $path): ?Category
    {
        $id = array_search(trim($path, '/'), $this->paths, true);

        return $id === false ? null : $this->categories->get($id);
    }

    public function path(int $id): string
    {
        return $this->paths[$id] ?? '';
    }

    /** @return Collection<int, Category> */
    public function roots(): Collection
    {
        return $this->children(null);
    }

    /** @return Collection<int, Category> */
    public function children(?int $parentId): Collection
    {
        return $this->categories->where('parent_id', $parentId)->values();
    }

    /** @return Collection<int, Category> Root first, the category itself last. */
    public function lineage(Category $category): Collection
    {
        $lineage = collect();

        for ($node = $category; $node; $node = $this->find($node->parent_id)) {
            $lineage->prepend($node);
        }

        return $lineage;
    }

    /** @return list<int> The category and all of its descendants. */
    public function subtreeIds(int $id): array
    {
        $ids = [$id];

        foreach ($this->children($id) as $child) {
            array_push($ids, ...$this->subtreeIds($child->id));
        }

        return $ids;
    }

    /** @return Collection<int, Category> Every category paired with its depth, in display order. */
    public function flatten(?int $parentId = null, int $depth = 0): Collection
    {
        return $this->children($parentId)->flatMap(fn (Category $category) => collect([
            ['category' => $category, 'depth' => $depth],
        ])->concat($this->flatten($category->id, $depth + 1)));
    }

    private function buildPath(Category $category): string
    {
        $parent = $this->find($category->parent_id);

        return $parent ? $this->buildPath($parent).'/'.$category->slug : $category->slug;
    }
}
