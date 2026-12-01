<?php

namespace App\Http\Controllers;

use App\Enums\WorkKind;
use App\Models\Category;
use App\Models\Work;
use App\Support\CategoryTree;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(private CategoryTree $tree) {}

    public function index(Request $request): View
    {
        $kind = $request->enum('kind', WorkKind::class);

        $works = Work::published()
            ->when($kind, fn ($query) => $query->where('kind', $kind))
            ->with(['media', 'category'])
            ->showcase()
            ->paginate(config('site.per_page'))
            ->withQueryString();

        $seo = Seo::make(__('site.portfolio.title'))
            ->description(__('site.portfolio.description'))
            ->schema(StructuredData::breadcrumbs($this->trail()));

        return view('pages.portfolio', [
            'seo' => $seo,
            'works' => $works,
            'kind' => $kind,
            'categories' => $this->tree->roots(),
            'breadcrumbs' => $this->trail(),
        ]);
    }

    /** A path resolves to a category, or to a work inside its parent category. */
    public function show(Request $request, string $path): View
    {
        if ($category = $this->tree->findByPath($path)) {
            return $this->category($request, $category);
        }

        $category = $this->tree->findByPath(dirname($path)) ?? abort(404);

        $work = Work::where('category_id', $category->id)
            ->where('slug', basename($path))
            ->when(! $request->user(), fn ($query) => $query->published()) // the logged-in admin can preview drafts
            ->firstOrFail();

        return $this->work($work, $category);
    }

    private function category(Request $request, Category $category): View
    {
        $kind = $request->enum('kind', WorkKind::class);

        $works = Work::published()
            ->whereIn('category_id', $this->tree->subtreeIds($category->id))
            ->when($kind, fn ($query) => $query->where('kind', $kind))
            ->with(['media', 'category'])
            ->showcase()
            ->paginate(config('site.per_page'))
            ->withQueryString();

        $breadcrumbs = $this->trail($category);

        $seo = Seo::make($category->seo_title ?: $category->name)
            ->description($category->seo_description ?: $category->intro)
            ->image($category->getFirstMediaUrl('cover', 'lg'))
            ->schema(
                StructuredData::breadcrumbs($breadcrumbs),
                StructuredData::collection($category, $works->getCollection()),
            );

        if ($kind) {
            $seo->canonical = $category->url();
        }

        return view('pages.category', [
            'seo' => $seo,
            'category' => $category,
            'works' => $works,
            'kind' => $kind,
            'siblings' => $this->tree->children($category->parent_id),
            'children' => $this->tree->children($category->id),
            'related' => $this->tree->roots()->where('id', '!=', $this->tree->lineage($category)->first()->id),
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    private function work(Work $work, Category $category): View
    {
        $work->load('media')->setRelation('category', $category);

        $published = Work::published()->where('category_id', $category->id);

        $related = (clone $published)->whereKeyNot($work->id)
            ->with(['media', 'category'])->showcase()->limit(4)->get();

        $previous = (clone $published)->where('published_at', '<', $work->published_at ?? now())
            ->orderByDesc('published_at')->with('category')->first();

        $next = (clone $published)->where('published_at', '>', $work->published_at ?? now())
            ->orderBy('published_at')->with('category')->first();

        $breadcrumbs = [...$this->trail($category), [$work->title, $work->url()]];

        $seo = Seo::make($work->seo_title ?: $work->title)
            ->description($work->seo_description ?: $work->description)
            ->image($work->cover()?->getUrl('lg') ?: $work->video()?->posterUrl())
            ->type($work->video() ? 'video.other' : 'article')
            ->schema(StructuredData::breadcrumbs($breadcrumbs), StructuredData::work($work));

        if (! $work->isPublished()) {
            $seo->noindex();
        }

        return view('pages.work', compact('seo', 'work', 'related', 'previous', 'next', 'breadcrumbs'));
    }

    /** @return list<array{0: string, 1: string}> */
    private function trail(?Category $category = null): array
    {
        $trail = [
            [__('site.nav.home'), localized_route('home')],
            [__('site.portfolio.title'), localized_route('portfolio')],
        ];

        if ($category) {
            foreach ($this->tree->lineage($category) as $node) {
                $trail[] = [$node->name, $node->url()];
            }
        }

        return $trail;
    }
}
