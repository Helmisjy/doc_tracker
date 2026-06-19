<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Models\PurchaseRequest;
use App\Models\Vendor;
use App\Services\VendorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    protected VendorService $service;

    public function __construct(VendorService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of vendors
     */
    public function index()
    {
        $vendors = $this->service->getAll(20);
        $total_amount = PurchaseRequest::sum('amount');

        return view('vendors.index', compact('vendors', 'total_amount'));
    }

    /**
     * Show the form for creating a new vendor
     */
    public function create(Request $request)
    {
       $vendors = Vendor::query()
        ->when($request->search, function ($query) use ($request) {
            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        })
        ->get();



        return view('vendors.create', compact('vendors'));
    }

    /**
     * Store a newly created vendor in database
     */
    public function store(StoreVendorRequest $request)
    {
        try {
            $vendor = $this->service->create($request->validated());
            
            return redirect()->route('vendors.show', $vendor)
                ->with('success', 'Vendor created successfully!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to create vendor. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified vendor
     */
    public function show(Vendor $vendor)
    {

        $transactions = PurchaseRequest::with([
            'purchaseOrders',
            'invoices'
        ])
        ->where('vendor_id', $vendor->id)
        ->latest()
        ->paginate(10);

        $total_amount = PurchaseRequest::where('vendor_id', $vendor->id)
                       ->sum('amount');

        $vendor = $this->service->getWithRelations($vendor);

        return view('vendors.show', compact('vendor', 'transactions', 'total_amount'));
    }

    /**
     * Show the form for editing the specified vendor
     */
    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified vendor in database
     */
    public function update(StoreVendorRequest $request, Vendor $vendor)
    {
        try {
            $this->service->update($vendor, $request->validated());
            
            return redirect()->route('vendors.show', $vendor)
                ->with('success', 'Vendor updated successfully!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to update vendor. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified vendor from database
     */
    public function destroy(Vendor $vendor)
    {
        try {
            $this->service->delete($vendor);
            
            return redirect()->route('vendors.index')
                ->with('success', 'Vendor deleted successfully!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete vendor. Please try again.');
        }
    }

    // public function search(Request $request)
    // {
    //     $search = $request->get('q');

    //     return Vendor::query()
    //         ->select(
    //             'id',
    //             'vendor_code',
    //             'name'
    //         )
    //         ->when(
    //             $search,
    //             function ($query) use ($search) {

    //                 $query->where(
    //                     'name',
    //                     'like',
    //                     "%{$search}%"
    //                 )
    //                 ->orWhere(
    //                     'vendor_code',
    //                     'like',
    //                     "%{$search}%"
    //                 );
    //             }
    //         )
    //         ->orderBy('name')
    //         ->limit(20)
    //         ->get();
    // }
}
