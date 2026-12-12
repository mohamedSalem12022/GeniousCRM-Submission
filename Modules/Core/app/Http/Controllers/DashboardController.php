<?php

/**
 * DashboardController
 *
 * Renders the admin/manager/sales dashboard home page.
 * Passes real summary statistics (contacts, leads, deals, tasks) to the Inertia view.
 *
 * Module  : Core
 * Package : Modules\Core\Http\Controllers
 * Author  : Xgenious (https://xgenious.com)
 * License : MIT
 */

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Contact\Models\Contact;
use Modules\Deal\Models\Deal;
use Modules\Lead\Models\Lead;
use Modules\Task\Models\Task;

class DashboardController extends Controller
{
    /**
     * Render the main dashboard with live summary stat cards.
     */
    public function index(Request $request): Response
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay()->toDateString();
        $endOfWindow = $today->copy()->addDays(8)->toDateString();

        $leads = Lead::whereNotIn('status', ['converted', 'lost'])
            ->selectRaw('COUNT(*) AS active, COUNT(CASE WHEN follow_up_date < ? THEN 1 END) AS due', [$tomorrow])
            ->first();

        $deals = Deal::whereNotIn('stage', ['won', 'lost'])
            ->selectRaw(
                'COUNT(*) AS active, COUNT(CASE WHEN expected_closing_date >= ? AND expected_closing_date < ? THEN 1 END) AS closing',
                [$today->toDateString(), $endOfWindow],
            )
            ->first();

        $stats = [
            'contacts'          => Contact::count(),
            'leads'             => (int) $leads->active,
            'deals'             => (int) $deals->active,
            'tasks'             => Task::whereIn('status', ['pending', 'in_progress'])->count(),
            'follow_up_due'     => (int) $leads->due,
            'closing_this_week' => (int) $deals->closing,
        ];

        return Inertia::render('Core/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
