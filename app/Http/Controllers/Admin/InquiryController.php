<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->value();

        $inquiries = Inquiry::query()
            ->when(in_array($status, Inquiry::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'currentStatus' => $status,
            'counts' => Inquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        return view('admin.inquiries.show', ['inquiry' => $inquiry]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Inquiry::STATUSES)],
        ]);

        $inquiry->update($validated);

        return back()->with('success', 'Status updated.');
    }

    /**
     * Stream every inquiry as a CSV download.
     */
    public function export(): StreamedResponse
    {
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="inquiries.csv"'];

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Company', 'Budget', 'Timeline', 'Services', 'Message', 'Source', 'Status', 'Received']);

            Inquiry::latest()->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $inquiry) {
                    fputcsv($out, [
                        $inquiry->id, $inquiry->name, $inquiry->email, $inquiry->phone, $inquiry->company,
                        $inquiry->budget, $inquiry->timeline, implode('; ', $inquiry->services ?? []),
                        $inquiry->message, $inquiry->source_page, $inquiry->status,
                        $inquiry->created_at->toDateTimeString(),
                    ]);
                }
            });

            fclose($out);
        }, 'inquiries.csv', $headers);
    }
}
