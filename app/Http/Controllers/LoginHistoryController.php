<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginHistory;
use App\Models\User;

class LoginHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginHistory::with('user')->orderByDesc('login_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%'.$request->input('ip_address').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('login_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('login_at', '<=', $request->input('date_to'));
        }

        $histories = $query->get();
        $users = User::orderBy('name')->get();

        return view('login-histories.index', [
            'histories' => $histories,
            'users' => $users,
            'filters' => $request->only(['user_id','ip_address','date_from','date_to'])
        ]);
    }

    public function print(Request $request)
    {
        $query = LoginHistory::with('user')->orderByDesc('login_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%'.$request->input('ip_address').'%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('login_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('login_at', '<=', $request->input('date_to'));
        }

        $histories = $query->get();
        $generatedAt = now();

        return view('login-histories.print', compact('histories','generatedAt'));
    }
}
