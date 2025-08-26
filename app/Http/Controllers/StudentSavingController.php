<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentSaving;
use App\Models\Student;

class StudentSavingController extends Controller
{
    public function index()
    {
        $savings = StudentSaving::with(['student', 'creator'])->orderByDesc('transaction_date')->get();
        return view('student-savings.index', compact('savings'));
    }

    public function create()
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        return view('student-savings.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $data = $validated;
        $data['created_by'] = auth()->id();

        StudentSaving::create($data);

        return redirect()->route('student-savings.index')->with('success', 'Transaksi tabungan berhasil ditambahkan.');
    }

    public function show(StudentSaving $studentSaving)
    {
        $studentSaving->load(['student', 'creator']);
        return view('student-savings.show', compact('studentSaving'));
    }

    public function edit(StudentSaving $studentSaving)
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        return view('student-savings.edit', compact('studentSaving', 'students'));
    }

    public function update(Request $request, StudentSaving $studentSaving)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $studentSaving->update($validated);

        return redirect()->route('student-savings.index')->with('success', 'Transaksi tabungan berhasil diperbarui.');
    }

    public function destroy(StudentSaving $studentSaving)
    {
        $studentSaving->delete();
        return redirect()->route('student-savings.index')->with('success', 'Transaksi tabungan berhasil dihapus.');
    }
}
