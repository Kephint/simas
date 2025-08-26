<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyGroup;
use App\Models\AcademicYear;

class StudyGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studyGroups = StudyGroup::with(['academicYear', 'students'])->orderBy('name')->get();
        return view('study-groups.index', compact('studyGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderBy('name')->get();
        return view('study-groups.create', compact('academicYears'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:study_groups,code',
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade_level' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        StudyGroup::create($validated);

        return redirect()->route('study-groups.index')->with('success', 'Rombongan belajar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudyGroup $studyGroup)
    {
        $studyGroup->load(['academicYear', 'students']);
        return view('study-groups.show', compact('studyGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudyGroup $studyGroup)
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderBy('name')->get();
        return view('study-groups.edit', compact('studyGroup', 'academicYears'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudyGroup $studyGroup)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:study_groups,code,' . $studyGroup->id,
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade_level' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $studyGroup->update($validated);

        return redirect()->route('study-groups.index')->with('success', 'Rombongan belajar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudyGroup $studyGroup)
    {
        $studyGroup->delete();

        return redirect()->route('study-groups.index')->with('success', 'Rombongan belajar berhasil dihapus.');
    }
}
