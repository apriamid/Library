<?php

namespace App\Http\Controllers;

use App\Models\SkillType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SkillTypeController extends Controller
{
    public function index()
    {
        $skillTypes = SkillType::withCount('skills')->orderBy('name')->get();

        return view('skill-types.index', compact('skillTypes'));
    }

    public function create()
    {
        return view('skill-types.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skill_types,name',
            'description' => 'required|string|max:255',
        ]);

        SkillType::create($validated);

        return redirect()->route('skill-types.index')->with('success', 'Tipe skill berhasil ditambahkan.');
    }

    public function edit(SkillType $skillType)
    {
        return view('skill-types.form', compact('skillType'));
    }

    public function update(Request $request, SkillType $skillType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skill_types,name,'.$skillType->id,
            'description' => 'required|string|max:255',
        ]);

        $skillType->update($validated);

        return redirect()->route('skill-types.index')->with('success', 'Tipe skill berhasil diupdate.');
    }

    public function destroy(SkillType $skillType): RedirectResponse
    {
        
        if ($skillType->skills()->exists()) {
            return redirect()->route('skill-types.index')
                ->with('error', 'Tipe skill tidak bisa dihapus karena masih dipakai oleh skill.');
        }

        $skillType->delete();

        return redirect()->route('skill-types.index')->with('success', 'Tipe skill berhasil dihapus.');
    }
}
