<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequestRequest;
use App\Models\PurchaseRequest;
use App\Models\Vendor;
use App\Services\PurchaseRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PurchaseRequestController extends Controller
{
    protected PurchaseRequestService $service;

    public function __construct(PurchaseRequestService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $widgets = [
            'total' => PurchaseRequest::count(),
            'draft' => PurchaseRequest::where('status', 'draft')->count(),
            'waiting_po' => PurchaseRequest::where('status', 'waiting_po')->count(),
            'completed' => PurchaseRequest::where('status', 'completed')->count(),
        ];

        // Search function
        $requests = PurchaseRequest::query()
        ->with([
            'vendor',
            'user'
        ])
        ->when(
            $request->search,
            function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->where(
                        'request_no',
                        'like',
                        '%' . $request->search . '%'
                    )

                    ->orWhereHas(
                        'vendor',
                        function ($vendor) use ($request) {

                            $vendor->where(
                                'name',
                                'like',
                                '%' . $request->search . '%'
                            );
                        }
                    );

                });

            }
        )
        ->latest()
        ->paginate(20)
        ->withQueryString();
        
        return view('purchase_requests.index', compact('requests', 'widgets'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();

        $paymentTerms = [
            'Advance Payment',
            '30 Days',
            '60 Days',
            '50% DP – 50% before goods and invoice delivery',
        ];

        return view('purchase_requests.create', compact('vendors', 'paymentTerms'));
    }

    public function store(StorePurchaseRequestRequest $request)
    {
        try {

            $purchaseRequest = $this->service->create(
                $request->validated()
            );

            return redirect()
                ->route(
                    'purchase-requests.show',
                    $purchaseRequest
                )
                ->with(
                    'success',
                    'Purchase Request created successfully.'
                );

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    // public function store(StorePurchaseRequestRequest $request)
    // {

    //     PurchaseRequest::create([
    //         'request_no' => PurchaseRequestService::generate(),
    //         'user_id' => auth()->id(),
    //         'vendor_id' => $request->vendor_id,
    //         'period' => $request->period,
    //         'location' => $request->location,
    //         'remarks' => $request->remarks,
    //         'top' => $request->top,
    //         'status' => 'draft',
    //     ]);

    //     $this->service->create($request->validated());
    //     return redirect()->route('purchase-requests.index');
    // }

    public function show(PurchaseRequest $purchaseRequest)
    {

        $purchaseRequest->load([
            'vendor',
            'invoices',
            'purchaseOrders',
            'activities.actor',
        ]);

        return view('purchase_requests.show', ['purchaseRequest' => $purchaseRequest]);
    }

    public function edit(PurchaseRequest $purchaseRequest)
    {
        return view('purchase_requests.edit', ['purchaseRequest' => $purchaseRequest]);
    }

    public function update(StorePurchaseRequestRequest $request, PurchaseRequest $purchaseRequest)
    {
        $this->service->update($purchaseRequest, $request->validated());
        return redirect()->route('purchase-requests.show', $purchaseRequest);
    }

    public function destroy(PurchaseRequest $purchaseRequest)
    {
        $this->service->delete($purchaseRequest);
        return redirect()->route('purchase-requests.index');
    }

    public function documents(PurchaseRequest $purchaseRequest)
    {

        // dd([
        //     'pr' => $purchaseRequest->id,
        //     'invoice_count' => $purchaseRequest->invoices()->count(),
        //     'po_count' => $purchaseRequest->purchaseOrders()->count(),
        // ]);

        return response()->json([

            'invoice' =>
                $purchaseRequest->invoices
                    ->map(fn($invoice) => [

                        'name' =>
                            $invoice->original_filename,

                        'url' =>
                            Storage::url(
                                $invoice->file_path
                            )

                    ]),

            'po' =>
                $purchaseRequest->purchaseOrders
                    ->map(fn($po) => [

                        'name' =>
                            basename(
                                $po->file_path
                            ),

                        'url' =>
                            Storage::url(
                                $po->file_path
                            )

                    ]),
        ]);
    }

    
}
