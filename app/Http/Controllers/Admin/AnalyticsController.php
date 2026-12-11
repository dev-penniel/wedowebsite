<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Analytics\AnalyticsReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $range = (string) $request->query('range', '30d');
        $granularity = $request->query('granularity');
        $from = $request->query('from');
        $to = $request->query('to');

        $report = AnalyticsReport::make($range, $granularity, $from, $to)->build();

        return view('admin.analytics', [
            'report' => $report,
            'range' => $range,
            'granularity' => $report['granularity'],
            'from' => $report['from'],
            'to' => $report['to'],
        ]);
    }
}
