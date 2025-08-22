<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActionHistory;

class ActionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ActionHistory::query();

        // Search berdasarkan user_name atau description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter module
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        //Filter Action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Pagination, misal per halaman 10 data
        $histories = $query->orderBy('created_at', 'desc')->paginate(10);

        // Ambil semua module unik untuk filter
        $modules = ActionHistory::select('module')->distinct()->pluck('module');
        $actions = ActionHistory::select('action')->distinct()->pluck('action');

        // Return view + data + persist query string (search/module) di pagination
        return view('trailLog', compact('histories', 'modules', 'actions' ))
            ->with('search', $request->search)
            ->with('module', $request->module)
            ->with('action', $request->action);
    }
}
