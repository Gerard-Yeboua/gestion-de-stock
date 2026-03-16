<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user:id,name,role');

        if ($request->filled('user_id'))  $query->where('user_id', $request->user_id);
        if ($request->filled('action'))   $query->where('action', $request->action);
        if ($request->filled('module'))   $query->where('module', $request->module);
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(
                fn($q) =>
                $q->where('description', 'like', "%{$s}%")
                    ->orWhere('module', 'like', "%{$s}%")
                    ->orWhere('ip_address', 'like', "%{$s}%")
            );
        }

        $logs    = $query->latest()->paginate(25)->withQueryString();
        $users   = User::select('id', 'name', 'role')->orderBy('name')->get();
        $actions = ['login', 'logout', 'create', 'update', 'delete', 'view'];
        $modules = ActivityLog::distinct()->pluck('module')->sort()->values();

        $stats = [
            'total'       => ActivityLog::count(),
            'today'       => ActivityLog::whereDate('created_at', today())->count(),
            'this_week'   => ActivityLog::whereBetween('created_at', [now()->startOfWeek(), now()])->count(),
            'connections' => ActivityLog::where('action', 'login')->whereDate('created_at', today())->count(),
        ];

        return view('admin.activity-logs.index', compact('logs', 'users', 'actions', 'modules', 'stats'));
    }

    public function destroy($id)
    {
        ActivityLog::findOrFail($id)->delete();
        return back()->with('success', 'Log supprimé.');
    }

    public function destroyAll()
    {
        ActivityLog::truncate();
        return back()->with('success', 'Tous les logs ont été supprimés.');
    }
}
