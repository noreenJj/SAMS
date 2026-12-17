<?php

namespace App\Http\Controllers\SAC;


use App\Http\Controllers\Controller;
use App\Models\SAC\AwardCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AwardCategoryController extends Controller
{
    // Display award categories
    public function index()
    {
        $categories = AwardCategory::orderBy('category_name')->get();

        return view('SAC.award-categories.index', compact('categories'));
    }

    // Store a new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                'unique:awardcategories,category_name',
            ],
        ]);

        AwardCategory::create($validated);

        return redirect()
            ->route('sac.award-categories.index')
            ->with('success', 'Award category added successfully.');
    }

    // Display category for editing
    public function edit($id)
    {
        $category = AwardCategory::findOrFail($id);
        $categories = AwardCategory::orderBy('category_name')->get();

        return view(
            'SAC.award-categories.index',
            compact('category', 'categories')
        );
    }

    // Update category
    public function update(Request $request, $id)
    {
        $category = AwardCategory::findOrFail($id);

        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('awardcategories', 'category_name')
                    ->ignore($category->award_category_id, 'award_category_id'),
            ],
        ]);

        $category->update($validated);

        return redirect()
            ->route('sac.award-categories.index')
            ->with('success', 'Award category updated successfully.');
    }

    // Delete category
    public function destroy($id)
    {
        $category = AwardCategory::findOrFail($id);

        // Check whether the category is already used by an award
        $isUsed = DB::table('awards')
            ->where('award_category_id', $category->award_category_id)
            ->exists();

        if ($isUsed) {
            return redirect()
                ->route('sac.award-categories.index')
                ->with('error', 'This category cannot be deleted because it is already assigned to an award.');
        }

        $category->delete();

        return redirect()
            ->route('sac.award-categories.index')
            ->with('success', 'Award category deleted successfully.');
    }
}