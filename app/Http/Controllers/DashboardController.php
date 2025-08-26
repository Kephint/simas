<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\IncomingLetter;
use App\Models\OutgoingLetter;
use App\Models\LetterClassification;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\StudyGroup;
use App\Models\SchoolFinance;
use App\Models\Announcement;
use App\Models\LoginHistory;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30d'); // today, 7d, 30d, all
        [$fromDate, $toDate] = $this->resolvePeriod($period);

        $incomingQuery = IncomingLetter::query();
        $outgoingQuery = OutgoingLetter::query();
        $financeIncomeQuery = SchoolFinance::where('transaction_type', 'income');
        $financeExpenseQuery = SchoolFinance::where('transaction_type', 'expense');

        if ($fromDate) {
            $incomingQuery->whereDate('letter_date', '>=', $fromDate);
            $outgoingQuery->whereDate('letter_date', '>=', $fromDate);
            $financeIncomeQuery->whereDate('transaction_date', '>=', $fromDate);
            $financeExpenseQuery->whereDate('transaction_date', '>=', $fromDate);
        }
        if ($toDate) {
            $incomingQuery->whereDate('letter_date', '<=', $toDate);
            $outgoingQuery->whereDate('letter_date', '<=', $toDate);
            $financeIncomeQuery->whereDate('transaction_date', '<=', $toDate);
            $financeExpenseQuery->whereDate('transaction_date', '<=', $toDate);
        }

        $trend = $this->buildFinanceTrend($fromDate, $toDate, $period);

        $data = [
            'period' => $period,
            'totalIncomingLetters' => $incomingQuery->count(),
            'totalOutgoingLetters' => $outgoingQuery->count(),
            'totalClassifications' => LetterClassification::count(),
            'totalUsers' => User::count(),
            'totalTeachers' => Teacher::count(),
            'totalEducationStaff' => 0,
            'totalStudents' => Student::count(),
            'totalStudyGroups' => StudyGroup::count(),
            'totalIncome' => (float) $financeIncomeQuery->sum('amount'),
            'totalExpenses' => (float) $financeExpenseQuery->sum('amount'),
            'balance' => (float) $financeIncomeQuery->clone()->sum('amount') - (float) $financeExpenseQuery->clone()->sum('amount'),
            'latestAnnouncement' => Announcement::where('is_active', true)->latest()->first(),
            'loginHistory' => LoginHistory::with('user')->latest()->first(),
            'recentActivities' => $this->getRecentActivities(),
            'trendLabels' => $trend['labels'],
            'trendIncome' => $trend['income'],
            'trendExpense' => $trend['expense'],
        ];

        return view('dashboard', $data);
    }

    private function resolvePeriod(string $period): array
    {
        $to = Carbon::today();
        return match ($period) {
            'today' => [Carbon::today(), Carbon::today()],
            '7d' => [Carbon::today()->subDays(6), $to],
            '30d' => [Carbon::today()->subDays(29), $to],
            'all' => [null, null],
            default => [Carbon::today()->subDays(29), $to],
        };
    }

    private function buildFinanceTrend($fromDate, $toDate, string $period): array
    {
        // Default to 30 days window when 'all'
        if ($period === 'all') {
            $toDate = Carbon::today();
            $fromDate = Carbon::today()->subDays(29);
        }
        if (!$fromDate || !$toDate) {
            // Fallback safety
            $toDate = Carbon::today();
            $fromDate = Carbon::today()->subDays(29);
        }

        $labels = [];
        $incomeSeries = [];
        $expenseSeries = [];

        $cursor = $fromDate->copy();
        while ($cursor->lte($toDate)) {
            $labels[] = $cursor->format('d/m');
            $incomeSeries[] = (float) SchoolFinance::where('transaction_type', 'income')
                ->whereDate('transaction_date', $cursor)->sum('amount');
            $expenseSeries[] = (float) SchoolFinance::where('transaction_type', 'expense')
                ->whereDate('transaction_date', $cursor)->sum('amount');
            $cursor->addDay();
        }

        return [
            'labels' => $labels,
            'income' => $incomeSeries,
            'expense' => $expenseSeries,
        ];
    }

    private function getRecentActivities(): array
    {
        $items = [];

        IncomingLetter::orderByDesc('created_at')->limit(5)->get()->each(function ($x) use (&$items) {
            $items[] = [
                'type' => 'incoming',
                'when' => $x->created_at,
                'title' => 'Surat Masuk',
                'desc' => $x->letter_number.' - '.$x->subject,
                'url' => route('incoming-letters.show', $x),
            ];
        });

        OutgoingLetter::orderByDesc('created_at')->limit(5)->get()->each(function ($x) use (&$items) {
            $items[] = [
                'type' => 'outgoing',
                'when' => $x->created_at,
                'title' => 'Surat Keluar',
                'desc' => $x->letter_number.' - '.$x->subject,
                'url' => route('outgoing-letters.show', $x),
            ];
        });

        SchoolFinance::orderByDesc('created_at')->limit(5)->get()->each(function ($x) use (&$items) {
            $items[] = [
                'type' => 'finance',
                'when' => $x->created_at,
                'title' => $x->transaction_type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                'desc' => $x->category.' - Rp '.number_format((float) $x->amount, 0, ',', '.'),
                'url' => route('school-finances.show', $x),
            ];
        });

        usort($items, fn($a,$b) => $b['when'] <=> $a['when']);
        return array_slice($items, 0, 5);
    }
}
