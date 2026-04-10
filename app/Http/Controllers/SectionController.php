<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::with('parent')
            ->orderByRaw('parent_id IS NULL DESC')
            ->orderBy('id')
            ->get();
        $allSections = Section::all(); // For parent dropdown
        $sectionsTree = $this->buildTree($sections);
        $sectionsJson = $sections->toJson();
        return view('section.create', compact('sections', 'allSections', 'sectionsTree', 'sectionsJson'));
    }

    private function buildTree($sections)
    {
        $tree = [];
        $sectionsById = $sections->keyBy('id');

        foreach ($sections as $section) {
            $section->children = collect();
        }

        foreach ($sections as $section) {
            if ($section->parent_id === null) {
                $tree[] = $section;
            } else {
                $parent = $sectionsById[$section->parent_id] ?? null;
                if ($parent) {
                    $parent->children->push($section);
                }
            }
        }

        return collect($tree);
    }
    // 🔹 Store (Create)
    public function store(Request $request)
    {
        $data = $request->validate([
            'section_name_bn' => 'required|string|max:255',
            'section_name_en' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:sections,id',
        ]);

        Section::create($data);

        return back()->with('success', 'Section সফলভাবে সংরক্ষণ করা হয়েছে');
    }
    public function edit(Section $section)
    {
        $allSections = Section::all(); // For parent dropdown
        $sections = Section::with('parent')->get();
        $sectionsTree = $this->buildTree($sections);
        return view('section.update', compact('section', 'allSections', 'sectionsTree'));
    }
    // 🔹 Update
    public function update(Request $request, Section $section)
    {
        $data = $request->validate([
            'section_name_bn' => 'required|string|max:255',
            'section_name_en' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:sections,id',
        ]);

        $section->update($data);

        return back()->with('success', 'Section সফলভাবে আপডেট করা হয়েছে');
    }

    // 🔹 Delete
    public function destroy(Section $section)
    {
        $section->delete();

        return back()->with('success', 'Section সফলভাবে ডিলিট করা হয়েছে');
    }
}
