<?php

namespace App\Http\Controllers;

use App\Enums\EquipmentKind;
use App\Models\Equipment;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Tool;
use App\Models\Work;
use App\Support\CategoryTree;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Works shown per gallery tab on the home page. */
    private const GALLERY_LIMIT = 6;

    public function __invoke(Request $request, CategoryTree $tree): View
    {
        $profile = Profile::current();
        $skills = Skill::all();

        // One tab per top-level category that has published work.
        $gallery = $tree->roots()
            ->map(fn ($root) => [
                'category' => $root,
                'works' => Work::published()
                    ->whereIn('category_id', $tree->subtreeIds($root->id))
                    ->with(['media', 'category'])
                    ->showcase()
                    ->limit(self::GALLERY_LIMIT)
                    ->get(),
            ])
            ->filter(fn ($tab) => $tab['works']->isNotEmpty())
            ->values();

        $seo = Seo::make()
            ->description($profile->bio)
            ->schema(
                StructuredData::person($profile, $skills),
                StructuredData::professionalService($profile),
            );

        return view('pages.home', [
            'seo' => $seo,
            'profile' => $profile,
            'skills' => $skills,
            'tools' => Tool::with('media')->get(),
            'equipment' => Equipment::with('media')->get()->groupBy(fn ($item) => $item->kind->value),
            'equipmentKinds' => EquipmentKind::cases(),
            'experiences' => Experience::with('media')->get(),
            'gallery' => $gallery,
            'tree' => $tree,
            'requestedWork' => $request->integer('work') ? Work::published()->find($request->integer('work')) : null,
        ]);
    }
}
