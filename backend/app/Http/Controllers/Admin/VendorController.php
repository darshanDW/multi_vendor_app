<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    // List all vendors
    public function index()
    {
        return response()->json(Vendor::all());
    }

    // Approve a vendor
    public function approve($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->status = 'approved';
            $vendor->save();
            \Log::info('Vendor approved', ['id' => $id]);
            return response()->json(['message' => 'Vendor approved']);
        } catch (\Exception $e) {
            \Log::error('Vendor approve error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Reject a vendor
    public function reject($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->status = 'rejected';
        $vendor->save();
        return response()->json(['message' => 'Vendor rejected']);
    }
}