<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard)
    {
    }

    public function index(Request $request)
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('from');
        $dateTo = $request->query('to');

        if ($period === 'custom' && (!$dateFrom || !$dateTo)) {
            $period = 'month';
        }

        $tiles = $this->dashboard->getTiles($period, $dateFrom, $dateTo);
        $signups = $this->dashboard->getSignupChartData($period, $dateFrom, $dateTo);
        $donations = $this->dashboard->getDonationChartData($period, $dateFrom, $dateTo);
        $activity = $this->dashboard->getActivityChartData($period, $dateFrom, $dateTo);
        $recent = $this->dashboard->getRecentActivity(10);

        return view('cms.dashboard', compact(
            'period',
            'dateFrom',
            'dateTo',
            'tiles',
            'signups',
            'donations',
            'activity',
            'recent'
        ));
    }
}
