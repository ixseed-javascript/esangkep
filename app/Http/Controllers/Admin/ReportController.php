<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\Aspiration;
use App\Models\Decision;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->string('from')->trim()->value();
        $to = $request->string('to')->trim()->value();

        $aspirationQuery = Aspiration::query();
        $meetingQuery = Meeting::query();
        $decisionQuery = Decision::query();
        $actionQuery = ActionItem::query();

        if ($from) {
            $aspirationQuery->whereDate('created_at', '>=', $from);
            $meetingQuery->whereDate('meeting_date', '>=', $from);
            $decisionQuery->whereDate('decision_date', '>=', $from);
            $actionQuery->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $aspirationQuery->whereDate('created_at', '<=', $to);
            $meetingQuery->whereDate('meeting_date', '<=', $to);
            $decisionQuery->whereDate('decision_date', '<=', $to);
            $actionQuery->whereDate('created_at', '<=', $to);
        }

        $aspirationByStatus = (clone $aspirationQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $meetingByStatus = (clone $meetingQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $decisionByVisibility = (clone $decisionQuery)
            ->selectRaw('visibility, count(*) as total')
            ->groupBy('visibility')
            ->pluck('total', 'visibility')
            ->toArray();

        $actionByStatus = (clone $actionQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $summary = [
            'aspirations_total' => array_sum($aspirationByStatus),
            'meetings_total' => array_sum($meetingByStatus),
            'decisions_total' => array_sum($decisionByVisibility),
            'actions_total' => array_sum($actionByStatus),
            'avg_progress' => (int) round((clone $actionQuery)->avg('progress_percentage') ?? 0),
        ];

        return view('admin.reports.index', compact(
            'from',
            'to',
            'summary',
            'aspirationByStatus',
            'meetingByStatus',
            'decisionByVisibility',
            'actionByStatus'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $type = $request->string('type')->value() ?: 'aspirations';
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($type) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'aspirations') {
                fputcsv($handle, ['ID', 'Judul', 'Pengusul', 'Kategori', 'Status', 'Tanggal Pengajuan']);
                Aspiration::with(['user', 'category'])->orderByDesc('created_at')->chunk(100, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->title,
                            $row->user?->name ?? '-',
                            $row->category?->name ?? '-',
                            $row->statusLabel(),
                            $row->created_at?->format('Y-m-d H:i'),
                        ]);
                    }
                });
            } elseif ($type === 'meetings') {
                fputcsv($handle, ['ID', 'Judul Sangkep', 'Tanggal', 'Waktu', 'Lokasi', 'Jenis', 'Status']);
                Meeting::orderByDesc('meeting_date')->chunk(100, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->title,
                            $row->meeting_date?->format('Y-m-d'),
                            $row->start_time,
                            $row->location,
                            $row->typeLabel(),
                            $row->statusLabel(),
                        ]);
                    }
                });
            } else {
                fputcsv($handle, ['ID', 'Keputusan', 'Rencana Tindak Lanjut', 'Penanggung Jawab', 'Batas Waktu', 'Progres (%)', 'Status']);
                ActionItem::with(['decision', 'assignee'])->orderBy('due_date')->chunk(100, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->decision?->title ?? '-',
                            $row->title,
                            $row->assignee?->name ?? '-',
                            $row->due_date?->format('Y-m-d') ?? '-',
                            $row->progress_percentage,
                            $row->statusLabel(),
                        ]);
                    }
                });
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
