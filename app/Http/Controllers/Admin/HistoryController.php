<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExecutionHistory;
use App\Models\Prompt;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $prompts = Prompt::where('history_enabled', true)->orderBy('name')->get();
        return view('history.index', compact('prompts'));
    }

    public function download(Request $request)
    {
        $data = $request->validate([
            'prompt_id' => ['required','integer','exists:prompts,id'],
            'from' => ['required','date'],
            'to' => ['required','date','after_or_equal:from'],
        ]);

        $from = Carbon::parse($data['from'])->startOfDay();
        $to = Carbon::parse($data['to'])->endOfDay();

        $rows = ExecutionHistory::with('prompt')
            ->where('prompt_id', $data['prompt_id'])
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'asc')
            ->get(['created_at','requester_ip','error_code','input_text','output_text']);

        $filename = 'aca_history_'.$data['prompt_id'].'_'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        $response = new StreamedResponse(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['日時','リクエストIP','エラーコード','原文','戻り値']);
            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->created_at,
                    $r->requester_ip,
                    $r->error_code,
                    $r->input_text,
                    $r->output_text,
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$filename\"");

        return $response;
    }
}
