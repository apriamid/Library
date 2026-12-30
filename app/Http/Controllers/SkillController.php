<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $skills = Skill::with('skillType')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('skills.index', compact('skills', 'search'));
    }

    public function create()
    {
        $skillTypes = SkillType::orderBy('name')->get();

        return view('skills.form', compact('skillTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skill_type_id' => 'required|integer|exists:skill_types,id',
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['image'] = $request->file('image')->store('skills', 'public');

        Skill::create($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        $skillTypes = SkillType::orderBy('name')->get();

        return view('skills.form', compact('skill', 'skillTypes'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'skill_type_id' => 'required|integer|exists:skill_types,id',
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($skill);
            $validated['image'] = $request->file('image')->store('skills', 'public');
        } else {
            unset($validated['image']); // jangan menimpa gambar lama dengan null
        }

        $skill->update($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil diupdate.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $this->deleteImage($skill);
        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill berhasil dihapus.');
    }

    private function deleteImage(Skill $skill): void
    {
        if ($skill->image && Storage::disk('public')->exists($skill->image)) {
            Storage::disk('public')->delete($skill->image);
        }
    }
}
