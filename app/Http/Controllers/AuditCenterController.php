<?php

namespace App\Http\Controllers;

use App\Services\DataAuditService;

class AuditCenterController extends Controller
{
    public function index(DataAuditService $auditService)
    {
        $report = $auditService->run(auth()->user());

        return view('audit.index', [
            'summary'  => $report['summary'],
            'findings' => $report['findings'],
        ]);
    }
}
