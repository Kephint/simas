<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['student', 'creator'])->orderByDesc('payment_date');

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->integer('student_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_type')) {
            $query->where('payment_type', 'like', '%'.$request->input('payment_type').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->input('date_to'));
        }

        $payments = $query->get();
        $students = Student::where('is_active', true)->orderBy('name')->get();

        return view('payments.index', [
            'payments' => $payments,
            'students' => $students,
            'filters' => $request->only(['student_id','status','payment_type','date_from','date_to'])
        ]);
    }

    public function print(Request $request)
    {
        $query = Payment::with(['student', 'creator'])->orderByDesc('payment_date');

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->integer('student_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_type')) {
            $query->where('payment_type', 'like', '%'.$request->input('payment_type').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->input('date_to'));
        }

        $payments = $query->get();
        $generatedAt = now();

        return view('payments.print', compact('payments', 'generatedAt'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Payment::with(['student', 'creator'])->orderByDesc('payment_date');

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->integer('student_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('payment_type')) {
            $query->where('payment_type', 'like', '%'.$request->input('payment_type').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->input('date_to'));
        }

        $filename = 'payments_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal','Siswa','Jenis','Metode','Nomor Kwitansi','Jumlah','Status','Dibuat Oleh']);
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $p) {
                    fputcsv($handle, [
                        optional($p->payment_date)->format('Y-m-d'),
                        optional($p->student)->name,
                        $p->payment_type,
                        $p->payment_method,
                        $p->receipt_number,
                        number_format((float) $p->amount, 2, '.', ''),
                        $p->status,
                        optional($p->creator)->name,
                    ]);
                }
            });
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function create()
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        return view('payments.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'payment_type' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:100',
            'receipt_number' => 'required|string|max:100|unique:payments,receipt_number',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $data = $validated;
        $data['created_by'] = Auth::id();

        Payment::create($data);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['student', 'creator']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        return view('payments.edit', compact('payment', 'students'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'payment_type' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:100',
            'receipt_number' => 'required|string|max:100|unique:payments,receipt_number,' . $payment->id,
            'description' => 'nullable|string',
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
}
