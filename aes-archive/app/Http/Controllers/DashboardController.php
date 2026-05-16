<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LoginLog;
use App\Models\ProjectRecord;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        ProjectRecord::query()
            ->whereDate('end_date', '<=', now()->addDays(7))
            ->get()
            ->each(function (ProjectRecord $project): void {
                $state = $project->end_date->isPast() ? 'تجاوز تاريخ الانتهاء' : 'اقترب تاريخ الانتهاء';

                AppNotification::firstOrCreate(
                    [
                        'type' => 'deadline',
                        'project_record_id' => $project->id,
                    ],
                    [
                        'title' => $state,
                        'body' => "المشروع {$project->project_name} تاريخ انتهائه {$project->end_date->format('Y-m-d')}.",
                    ]
                );
            });

        return view('dashboard', [
            'projectsCount' => ProjectRecord::count(),
            'imagesCount' => ProjectRecord::withCount('images')->get()->sum('images_count'),
            'recentLogins' => LoginLog::latest('logged_in_at')->take(8)->get(),
            'notifications' => AppNotification::latest()->take(10)->get(),
            'deadlineProjects' => ProjectRecord::whereDate('end_date', '<=', now()->addDays(7))
                ->orderBy('end_date')
                ->take(8)
                ->get(),
        ]);
    }
}
