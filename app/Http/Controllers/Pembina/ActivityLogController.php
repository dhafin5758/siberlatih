<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $action = $request->query('action');
        $action = is_string($action) && isset(ActivityLog::ACTION_LABELS[$action]) ? $action : null;

        $logs = ActivityLog::query()->with('user:id,name,role')
            ->when($action, fn ($query) => $query->where('action', $action))
            ->latest()->orderByDesc('id')
            ->paginate(20)->appends(['action' => $action]);

        return view('pembina.activity-logs.index', [
            'logs' => $logs,
            'action' => $action,
            'actionLabels' => ActivityLog::ACTION_LABELS,
        ]);
    }
}
