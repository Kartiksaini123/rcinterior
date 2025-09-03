<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\QuotationItem;
use Illuminate\Http\Request;
use Flasher\Laravel\Facade\Flasher;
use TCPDF;
use App\Models\WebsiteSetting;
use App\Models\FinancialTerm;
use App\Models\ProjectExecutionTerm;
use App\Models\ScopeMaterialTerm;
use App\Models\WarrantyLegalTerm;
use App\Models\ForceMajeureTerm;
use App\Models\ImportantNotice;
use App\Models\ProjectType;
use App\Models\Item;

class ClientController extends Controller
{
    /**
     * Store new client + project details
     */
public function store(Request $request)
{
    $request->validate([
        'client_name'  => 'required|string|max:255',
        'phone'        => 'required|string|max:20',
        'address'      => 'nullable|string|max:500',
        'project_type' => 'required|string|max:255',
        'duration'     => 'required|string|max:100',

        'item'   => 'nullable|array',
        'item.*' => 'nullable|string|max:255',
        'notes'  => 'nullable|array',
        'unit'   => 'nullable|array',
        'qty'    => 'nullable|array',
        'rate'   => 'nullable|array',
    ]);

    // Save client
    $client = Client::create($request->only([
        'client_name', 'phone', 'address', 'project_type', 'duration'
    ]));

    // Save quotation items
    if (!empty($request->item) && is_array($request->item)) {
        foreach ($request->item as $i => $name) {
            $qty   = $request->qty[$i] ?? 0;
            $rate  = $request->rate[$i] ?? 0;
            $total = $qty * $rate;

            $client->quotationItems()->create([
                'item_name'   => $name,
                'custom_item' => $request->custom_item[$i] ?? null,
                'notes'       => $request->notes[$i] ?? null,
                'unit'        => $request->unit[$i] ?? null,
                'quantity'    => $qty,
                'rate'        => $rate,
                'total'       => $total,
            ]);
        }
    }

   return redirect()
    ->route('clients.preview', ['id' => $client->id])
    ->with('success', 'Client & quotation saved successfully!');
}

    /**
     * Preview quotation
     */
 public function preview($id)
    {
        // Global terms & settings
        $settings             = WebsiteSetting::first();
        $FinancialTerm        = FinancialTerm::first();
        $ProjectExecutionTerm = ProjectExecutionTerm::first();
        $ScopeMaterialTerm    = ScopeMaterialTerm::first();
        $WarrantyLegalTerm    = WarrantyLegalTerm::first();
        $ForceMajeureTerm     = ForceMajeureTerm::first();
        $ImportantNotice      = ImportantNotice::first();

        // Fetch client
        $client = Client::findOrFail($id);

        // Fetch only valid quotation items (skip empty)
        $items = QuotationItem::where('client_id', $client->id)
            ->where(function ($q) {
                $q->whereNotNull('item_name')
                  ->orWhere('quantity', '>', 0)
                  ->orWhere('rate', '>', 0);
            })
            ->get();

        // Calculate grand total
        $grandTotal = $items->sum('total');

        return view('clients.preview', compact(
            'client',
            'settings',
            'FinancialTerm',
            'ProjectExecutionTerm',
            'ScopeMaterialTerm',
            'WarrantyLegalTerm',
            'ForceMajeureTerm',
            'ImportantNotice',
            'items',
            'grandTotal'
        ));
    }




    /**
     * Print view
     */
    public function print($id)
    {
        $client = Client::with('quotationItems')->findOrFail($id);
        return view('clients.print', compact('client'));
    }

    /**
     * Download PDF
     */
    public function downloadPdf($clientId)
    {
        $client = Client::findOrFail($clientId);

        $pdf = new TCPDF();
        $pdf->SetCreator('Laravel');
        $pdf->SetAuthor('Your Company');
        $pdf->SetTitle('Client Quotation');
        $pdf->SetSubject('Quotation');
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 12);

        $html = view('clients.preview', compact('client'))->render();
        $pdf->writeHTML($html, true, false, true, false, '');

        $filename = 'client-quotation-' . $client->id . '.pdf';
        return $pdf->Output($filename, 'I');
    }

    
}
