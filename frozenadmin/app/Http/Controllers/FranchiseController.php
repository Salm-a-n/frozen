<?php

namespace App\Http\Controllers;

use App\Models\Franchise;
use Illuminate\Http\Request;

class FranchiseController extends Controller
{
    /**
     * Display all franchise applications with search and pagination
     */
    public function viewFranchise(Request $request)
    {
        $search = $request->input('search', '');
        
        $query = Franchise::query();

        // Apply search filter
        if ($search) {
            $query->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%")
                  ->orWhere('preferred_location', 'LIKE', "%{$search}%");
        }

        // Paginate results
        $franchise = $query->orderBy('created_at', 'DESC')
                          ->paginate(15);

        return view('franchise.view-franchise', [
            'franchise' => $franchise,
            'search' => $search
        ]);
    }

    /**
     * Display single franchise details
     */
    public function singleFranchise($id)
    {
        $franchise = Franchise::findOrFail($id);
        
        return view('franchise.single-franchise', [
            'franchise' => $franchise
        ]);
    }

    /**
     * Delete franchise record (soft delete)
     */
    public function deleteFranchise($id)
    {
        try {
            $franchise = Franchise::findOrFail($id);
            $franchise->delete();

            return redirect()->back()
                          ->with('success', 'Franchise application deleted successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                          ->with('error', 'Error deleting franchise: ' . $e->getMessage());
        }
    }

    /**
     * Restore soft-deleted franchise record
     */
    public function restoreFranchise($id)
    {
        try {
            $franchise = Franchise::onlyTrashed()->findOrFail($id);
            $franchise->restore();

            return redirect()->back()
                          ->with('success', 'Franchise application restored successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                          ->with('error', 'Error restoring franchise: ' . $e->getMessage());
        }
    }

    /**
     * Export franchise data to CSV
     */
    public function exportCsv()
    {
        $franchises = Franchise::all();
        
        // Remove 'Status' from CSV header
        $csv = "Full Name,Email,Phone,City,Country,Budget,Ownership Type,Preferred Location,Store Size,Timeline,Date\n";
        
        foreach ($franchises as $franchise) {
            // Remove status from CSV data
            $csv .= "\"{$franchise->full_name}\",\"{$franchise->email}\",\"{$franchise->phone}\",\"{$franchise->city}\",\"{$franchise->country}\",\"{$franchise->budget}\",\"{$franchise->ownership_type}\",\"{$franchise->preferred_location}\",\"{$franchise->store_size}\",\"{$franchise->timeline}\",\"{$franchise->created_at->format('M d, Y')}\"\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="franchises_' . now()->format('Y-m-d') . '.csv"'
        ]);
    }
}