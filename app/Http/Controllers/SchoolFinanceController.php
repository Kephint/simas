<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolFinance;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SchoolFinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolFinance::with('creator')->orderByDesc('transaction_date');

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->input('transaction_type'));
        }
        if ($request->filled('category')) {
            $query->where('category', 'like', '%'.$request->input('category').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->input('date_to'));
        }

        $finances = $query->get();

        $totalIncome = (clone $query)->where('transaction_type', 'income')->sum('amount');
        $totalExpense = (clone $query)->where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        return view('school-finances.index', [
            'finances' => $finances,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'filters' => $request->only(['transaction_type','category','date_from','date_to'])
        ]);
    }

    public function print(Request $request)
    {
        $query = SchoolFinance::with('creator')->orderByDesc('transaction_date');

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->input('transaction_type'));
        }
        if ($request->filled('category')) {
            $query->where('category', 'like', '%'.$request->input('category').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->input('date_to'));
        }

        $finances = $query->get();
        $totalIncome = (clone $query)->where('transaction_type', 'income')->sum('amount');
        $totalExpense = (clone $query)->where('transaction_type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $generatedAt = now();

        return view('school-finances.print', compact('finances','totalIncome','totalExpense','balance','generatedAt'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = SchoolFinance::with('creator')->orderByDesc('transaction_date');

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->input('transaction_type'));
        }
        if ($request->filled('category')) {
            $query->where('category', 'like', '%'.$request->input('category').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->input('date_to'));
        }

        $filename = 'school_finances_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal','Tipe','Kategori','Jumlah','No. Bukti','Keterangan','Dibuat Oleh']);
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $f) {
                    fputcsv($handle, [
                        optional($f->transaction_date)->format('Y-m-d'),
                        $f->transaction_type,
                        $f->category,
                        number_format((float) $f->amount, 2, '.', ''),
                        $f->receipt_number,
                        $f->description,
                        optional($f->creator)->name,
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
        return view('school-finances.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'receipt_number' => 'nullable|string|max:100',
        ]);

        $data = $validated;
        $data['created_by'] = Auth::id();

        SchoolFinance::create($data);

        return redirect()->route('school-finances.index')->with('success', 'Transaksi keuangan berhasil ditambahkan.');
    }

    public function show(SchoolFinance $schoolFinance)
    {
        $schoolFinance->load('creator');
        return view('school-finances.show', compact('schoolFinance'));
    }

    public function edit(SchoolFinance $schoolFinance)
    {
        return view('school-finances.edit', compact('schoolFinance'));
    }

    public function update(Request $request, SchoolFinance $schoolFinance)
    {
        $validated = $request->validate([
            'transaction_type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'receipt_number' => 'nullable|string|max:100',
        ]);

        $schoolFinance->update($validated);

        return redirect()->route('school-finances.index')->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy(SchoolFinance $schoolFinance)
    {
        $schoolFinance->delete();
        return redirect()->route('school-finances.index')->with('success', 'Transaksi keuangan berhasil dihapus.');
    }
}
