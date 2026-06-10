<?php

namespace App\Http\Controllers;

use App\Models\SettingOption;
use Illuminate\Http\Request;

class SettingOptionController extends Controller
{
    public function index(Request $request)
    {
        $categories = SettingOption::categories();
        $active = $request->get('category', array_key_first($categories));

        if (!array_key_exists($active, $categories)) {
            $active = array_key_first($categories);
        }

        $options = SettingOption::where('category', $active)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $isEmpty = $options->isEmpty();

        return view('settings.options.index', compact('categories', 'active', 'options', 'isEmpty'));
    }

    public function store(Request $request)
    {
        $categories = array_keys(SettingOption::categories());

        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', $categories),
            'value' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        SettingOption::create([
            'category' => $validated['category'],
            'value' => $validated['value'],
            'label' => $validated['label'] ?? null,
            'sort_order' => $validated['sort_order'] ?? (SettingOption::where('category', $validated['category'])->max('sort_order') + 1),
            'is_active' => true,
        ]);

        return redirect()->route('settings.options.index', ['category' => $validated['category']])
            ->with('success', 'Option added successfully.');
    }

    public function update(Request $request, SettingOption $option)
    {
        $validated = $request->validate([
            'value' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $option->update([
            'value' => $validated['value'],
            'label' => $validated['label'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $option->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('settings.options.index', ['category' => $option->category])
            ->with('success', 'Option updated successfully.');
    }

    public function destroy(SettingOption $option)
    {
        $category = $option->category;
        $option->delete();

        return redirect()->route('settings.options.index', ['category' => $category])
            ->with('success', 'Option deleted successfully.');
    }

    /** Seed the table with the current USData defaults for a category (one-click "load defaults"). */
    public function seedDefaults(Request $request)
    {
        $category = $request->get('category');
        $categories = SettingOption::categories();

        if (!array_key_exists($category, $categories)) {
            return back()->with('error', 'Unknown category.');
        }

        if (SettingOption::where('category', $category)->exists()) {
            return back()->with('error', 'This category already has options. Remove them first if you want to reseed.');
        }

        $defaults = SettingOption::valuesFor($category);
        $hasLabel = $categories[$category]['has_label'];
        $order = 0;

        foreach ($defaults as $key => $val) {
            SettingOption::create([
                'category' => $category,
                'value' => $hasLabel ? $key : $val,
                'label' => $hasLabel ? $val : null,
                'sort_order' => $order++,
                'is_active' => true,
            ]);
        }

        return redirect()->route('settings.options.index', ['category' => $category])
            ->with('success', 'Default options loaded.');
    }
}
