<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LetterClassification;

class LetterClassificationController extends Controller
{
    public function index()
    {
        $letterClassifications = LetterClassification::orderBy('name')->get();
        return view('letter-classifications.index', compact('letterClassifications'));
    }

    public function create()
    {
        return view('letter-classifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:letter_classifications,code',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        LetterClassification::create($validated);

        return redirect()->route('letter-classifications.index')->with('success', 'Klasifikasi surat ditambahkan.');
    }

    public function show(LetterClassification $letterClassification)
    {
        $letterClassification->load(['incomingLetters', 'outgoingLetters']);
        return view('letter-classifications.show', compact('letterClassification'));
    }

    public function edit(LetterClassification $letterClassification)
    {
        return view('letter-classifications.edit', compact('letterClassification'));
    }

    public function update(Request $request, LetterClassification $letterClassification)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:letter_classifications,code,' . $letterClassification->id,
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $letterClassification->update($validated);

        return redirect()->route('letter-classifications.index')->with('success', 'Klasifikasi surat diperbarui.');
    }

    public function destroy(LetterClassification $letterClassification)
    {
        $letterClassification->delete();
        return redirect()->route('letter-classifications.index')->with('success', 'Klasifikasi surat dihapus.');
    }
}
