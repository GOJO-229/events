<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AuditLogController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->canAccessAuditLogs(), 403, 'Accès réservé aux administrateurs.');

        // Récupérer les logs Laravel (storage/logs/laravel.log)
        $logPath = storage_path('logs/laravel.log');
        $logs = [];

        if (file_exists($logPath)) {
            $logContent = file_get_contents($logPath);
            // Parser les logs Laravel et masquer les lignes de stack trace ou détails supplémentaires
            $lines = explode("\n", $logContent);
            $logs = array_reverse(array_filter($lines, function ($line) {
                $trimmed = trim($line);
                return $trimmed !== '' && preg_match('/^\[\d{4}-\d{2}-\d{2}/', $trimmed);
            }));
        }

        return view('dashboard.audit-logs.index', compact('logs'));
    }
}