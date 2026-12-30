<?php

namespace App\Http\Controllers;

use App\Models\SkillType;

class HomeController extends Controller
{
    public function index()
    {
        // Skill dikelompokkan per tipe untuk bagian "Skills" di halaman portofolio.
        $skillTypes = SkillType::with(['skills' => fn ($query) => $query->orderBy('title')])
            ->has('skills')
            ->orderBy('name')
            ->get();

        return view('home.index', compact('skillTypes'));
    }

    public function contact()
    {
        return view('contact-us.index');
    }
}
