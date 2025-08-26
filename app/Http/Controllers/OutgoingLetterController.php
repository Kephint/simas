<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OutgoingLetter;
use App\Models\LetterClassification;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;

class OutgoingLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = OutgoingLetter::with(['classification', 'creator'])->orderByDesc('letter_date');

        if ($request->filled('classification_id')) {
            $query->where('classification_id', $request->integer('classification_id'));
        }
        if ($request->filled('letter_number')) {
            $query->where('letter_number', 'like', '%'.$request->input('letter_number').'%');
        }
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%'.$request->input('subject').'%');
        }
        if ($request->filled('recipient_name')) {
            $query->where('recipient_name', 'like', '%'.$request->input('recipient_name').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('letter_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('letter_date', '<=', $request->input('date_to'));
        }

        $outgoingLetters = $query->get();
        $classifications = LetterClassification::where('is_active', true)->orderBy('name')->get();

        return view('outgoing-letters.index', [
            'outgoingLetters' => $outgoingLetters,
            'classifications' => $classifications,
            'filters' => $request->only(['classification_id','letter_number','subject','recipient_name','date_from','date_to'])
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = OutgoingLetter::with(['classification', 'creator'])->orderByDesc('letter_date');

        if ($request->filled('classification_id')) {
            $query->where('classification_id', $request->integer('classification_id'));
        }
        if ($request->filled('letter_number')) {
            $query->where('letter_number', 'like', '%'.$request->input('letter_number').'%');
        }
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%'.$request->input('subject').'%');
        }
        if ($request->filled('recipient_name')) {
            $query->where('recipient_name', 'like', '%'.$request->input('recipient_name').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('letter_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('letter_date', '<=', $request->input('date_to'));
        }

        $filename = 'outgoing_letters_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal','No. Surat','Penerima','Alamat','Perihal','Klasifikasi','Dibuat Oleh']);
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $l) {
                    fputcsv($handle, [
                        optional($l->letter_date)->format('Y-m-d'),
                        $l->letter_number,
                        $l->recipient_name,
                        $l->recipient_address,
                        $l->subject,
                        optional($l->classification)->name,
                        optional($l->creator)->name,
                    ]);
                }
            });
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function print(Request $request)
    {
        $query = OutgoingLetter::with(['classification', 'creator'])->orderByDesc('letter_date');

        if ($request->filled('classification_id')) {
            $query->where('classification_id', $request->integer('classification_id'));
        }
        if ($request->filled('letter_number')) {
            $query->where('letter_number', 'like', '%'.$request->input('letter_number').'%');
        }
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%'.$request->input('subject').'%');
        }
        if ($request->filled('recipient_name')) {
            $query->where('recipient_name', 'like', '%'.$request->input('recipient_name').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('letter_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('letter_date', '<=', $request->input('date_to'));
        }

        $outgoingLetters = $query->get();
        $generatedAt = now();

        return view('outgoing-letters.print', compact('outgoingLetters','generatedAt'));
    }

    public function create()
    {
        $classifications = LetterClassification::where('is_active', true)->orderBy('name')->get();
        return view('outgoing-letters.create', compact('classifications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter_number' => 'nullable|string|max:100',
            'letter_date' => 'required|date',
            'recipient_name' => 'required|string|max:255',
            'recipient_address' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'classification_id' => 'required|exists:letter_classifications,id',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        $data = $validated;
        $data['created_by'] = Auth::id();

        // Auto-generate number if empty
        if (empty($data['letter_number'])) {
            $dateForSeq = isset($data['letter_date']) ? date('Y-m-d', strtotime($data['letter_date'])) : date('Y-m-d');
            $data['letter_number'] = $this->generateLetterNumber('outgoing', $dateForSeq);
        }

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('uploads/letters/outgoing', 'public');
            $data['file_path'] = 'storage/' . $path;
        }

        OutgoingLetter::create($data);

        return redirect()->route('outgoing-letters.index')->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    public function show(OutgoingLetter $outgoingLetter)
    {
        $outgoingLetter->load(['classification', 'creator']);
        return view('outgoing-letters.show', compact('outgoingLetter'));
    }

    public function edit(OutgoingLetter $outgoingLetter)
    {
        $classifications = LetterClassification::where('is_active', true)->orderBy('name')->get();
        return view('outgoing-letters.edit', compact('outgoingLetter', 'classifications'));
    }

    public function update(Request $request, OutgoingLetter $outgoingLetter)
    {
        $validated = $request->validate([
            'letter_number' => 'required|string|max:100',
            'letter_date' => 'required|date',
            'recipient_name' => 'required|string|max:255',
            'recipient_address' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'classification_id' => 'required|exists:letter_classifications,id',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        $data = $validated;

        if ($request->hasFile('file')) {
            if ($outgoingLetter->file_path) {
                $old = str_replace('storage/', '', $outgoingLetter->file_path);
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('file')->store('uploads/letters/outgoing', 'public');
            $data['file_path'] = 'storage/' . $path;
        }

        $outgoingLetter->update($data);

        return redirect()->route('outgoing-letters.index')->with('success', 'Surat keluar berhasil diperbarui.');
    }

    public function destroy(OutgoingLetter $outgoingLetter)
    {
        if ($outgoingLetter->file_path) {
            $old = str_replace('storage/', '', $outgoingLetter->file_path);
            Storage::disk('public')->delete($old);
        }
        $outgoingLetter->delete();
        return redirect()->route('outgoing-letters.index')->with('success', 'Surat keluar berhasil dihapus.');
    }

    protected function generateLetterNumber(string $channel, string $dateYmd): string
    {
        $prefix = Setting::get('letter_prefix', 'SMK/ADM');
        $reset = Setting::get('letter_reset', 'year'); // month|year|never

        $timestamp = strtotime($dateYmd) ?: time();
        $year = date('Y', $timestamp);
        $yearMonth = date('Y-m', $timestamp);

        if ($reset === 'month') {
            $scope = $channel . '_' . $yearMonth; // e.g., outgoing_2025-08
            $periodPart = $yearMonth;
        } elseif ($reset === 'year') {
            $scope = $channel . '_' . $year; // e.g., outgoing_2025
            $periodPart = $year;
        } else { // never
            $scope = $channel . '_global';
            $periodPart = '';
        }

        $key = 'letter_seq_' . $scope;
        $current = (int) (Setting::get($key, 0));
        $next = $current + 1;
        Setting::put($key, (string) $next);

        $seq = str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        return $periodPart !== ''
            ? $prefix . '/' . $seq . '/' . $periodPart
            : $prefix . '/' . $seq;
    }
}

            Storage::disk('public')->delete($old);
        }
        $outgoingLetter->delete();
        return redirect()->route('outgoing-letters.index')->with('success', 'Surat keluar berhasil dihapus.');
    }

    protected function generateLetterNumber(string $channel, string $dateYmd): string
    {
        $prefix = Setting::get('letter_prefix', 'SMK/ADM');
        $reset = Setting::get('letter_reset', 'year'); // month|year|never

        $timestamp = strtotime($dateYmd) ?: time();
        $year = date('Y', $timestamp);
        $yearMonth = date('Y-m', $timestamp);

        if ($reset === 'month') {
            $scope = $channel . '_' . $yearMonth; // e.g., outgoing_2025-08
            $periodPart = $yearMonth;
        } elseif ($reset === 'year') {
            $scope = $channel . '_' . $year; // e.g., outgoing_2025
            $periodPart = $year;
        } else { // never
            $scope = $channel . '_global';
            $periodPart = '';
        }

        $key = 'letter_seq_' . $scope;
        $current = (int) (Setting::get($key, 0));
        $next = $current + 1;
        Setting::put($key, (string) $next);

        $seq = str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        return $periodPart !== ''
            ? $prefix . '/' . $seq . '/' . $periodPart
            : $prefix . '/' . $seq;
    }
}
