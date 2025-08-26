<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schools = School::all();
        return view('schools.index', compact('schools'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('schools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npsn' => 'required|string|max:20|unique:schools',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'principal_name' => 'required|string|max:255',
            'principal_nip' => 'required|string|max:20',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stamp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = time() . '_logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/schools'), $logoName);
            $data['logo'] = 'uploads/schools/' . $logoName;
        }

        // Handle stamp upload
        if ($request->hasFile('stamp')) {
            $stamp = $request->file('stamp');
            $stampName = time() . '_stamp.' . $stamp->getClientOriginalExtension();
            $stamp->move(public_path('uploads/schools'), $stampName);
            $data['stamp'] = 'uploads/schools/' . $stampName;
        }

        School::create($data);

        return redirect()->route('schools.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(School $school)
    {
        return view('schools.show', compact('school'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school)
    {
        return view('schools.edit', compact('school'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, School $school)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npsn' => 'required|string|max:20|unique:schools,npsn,' . $school->id,
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'principal_name' => 'required|string|max:255',
            'principal_nip' => 'required|string|max:20',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stamp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($school->logo && file_exists(public_path($school->logo))) {
                unlink(public_path($school->logo));
            }
            
            $logo = $request->file('logo');
            $logoName = time() . '_logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/schools'), $logoName);
            $data['logo'] = 'uploads/schools/' . $logoName;
        }

        // Handle stamp upload
        if ($request->hasFile('stamp')) {
            // Delete old stamp if exists
            if ($school->stamp && file_exists(public_path($school->stamp))) {
                unlink(public_path($school->stamp));
            }
            
            $stamp = $request->file('stamp');
            $stampName = time() . '_stamp.' . $stamp->getClientOriginalExtension();
            $stamp->move(public_path('uploads/schools'), $stampName);
            $data['stamp'] = 'uploads/schools/' . $stampName;
        }

        $school->update($data);

        return redirect()->route('schools.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school)
    {
        // Delete logo if exists
        if ($school->logo && file_exists(public_path($school->logo))) {
            unlink(public_path($school->logo));
        }

        // Delete stamp if exists
        if ($school->stamp && file_exists(public_path($school->stamp))) {
            unlink(public_path($school->stamp));
        }

        $school->delete();

        return redirect()->route('schools.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }
}
