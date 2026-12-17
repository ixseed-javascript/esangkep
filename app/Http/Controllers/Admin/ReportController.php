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

        $aspirationQuery = $this->applyDateFilter(Aspiration::query(), 'created_at', $from, $to);
        $meetingQuery = $this->applyDateFilter(Meeting::query(), 'meeting_date', $from, $to);
        $decisionQuery = $this->applyDateFilter(Decision::query(), 'decision_date', $from, $to);
        $actionQuery = $this->applyDateFilter(ActionItem::query(), 'created_at', $from, $to);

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
        $from = $request->string('from')->trim()->value();
        $to = $request->string('to')->trim()->value();
        $delimiter = ';';
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($type, $from, $to, $delimiter) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'aspirations') {
                fputcsv($handle, ['ID', 'Judul', 'Pengusul', 'Kategori', 'Status', 'Tanggal Pengajuan'], $delimiter);
                $query = $this->applyDateFilter(
                    Aspiration::with(['user', 'category'])->orderByDesc('created_at'),
                    'created_at',
                    $from,
                    $to
                );
                $query->chunk(100, function ($rows) use ($handle, $delimiter) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->title,
                            $row->user?->name ?? '-',
                            $row->category?->name ?? '-',
                            $row->statusLabel(),
                            $row->created_at?->format('Y-m-d H:i'),
                        ], $delimiter);
                    }
                });
            } elseif ($type === 'meetings') {
                fputcsv($handle, ['ID', 'Judul Sangkep', 'Tanggal', 'Waktu', 'Lokasi', 'Jenis', 'Status'], $delimiter);
                $query = $this->applyDateFilter(
                    Meeting::orderByDesc('meeting_date'),
                    'meeting_date',
                    $from,
                    $to
                );
                $query->chunk(100, function ($rows) use ($handle, $delimiter) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->title,
                            $row->meeting_date?->format('Y-m-d'),
                            $row->start_time,
                            $row->location,
                            $row->typeLabel(),
                            $row->statusLabel(),
                        ], $delimiter);
                    }
                });
            } else {
                fputcsv($handle, ['ID', 'Keputusan', 'Rencana Tindak Lanjut', 'Penanggung Jawab', 'Batas Waktu', 'Progres (%)', 'Status'], $delimiter);
                $query = $this->applyDateFilter(
                    ActionItem::with(['decision', 'assignee'])->orderBy('due_date'),
                    'created_at',
                    $from,
                    $to
                );
                $query->chunk(100, function ($rows) use ($handle, $delimiter) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->decision?->title ?? '-',
                            $row->title,
                            $row->assignee?->name ?? '-',
                            $row->due_date?->format('Y-m-d') ?? '-',
                            $row->progress_percentage,
                            $row->statusLabel(),
                        ], $delimiter);
                    }
                });
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyDateFilter($query, string $column, ?string $from, ?string $to)
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }

        return $query;
    }
}
