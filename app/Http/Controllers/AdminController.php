<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;

class AdminController extends Controller
{
    public function index()
    {
        $totalComplaints = Complaint::count();
        $openComplaints = Complaint::where('status', 'open')->count();
        $resolvedComplaints = Complaint::where('status', 'resolved')->count();
        $recentComplaints = Complaint::orderBy('created_at', 'desc')->take(5)->get();
        $allComplaints = Complaint::all();

        return view('admin.admin', compact(
            'totalComplaints', 
            'openComplaints', 
            'resolvedComplaints', 
            'recentComplaints',
            'allComplaints'
        ));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $complaint->update(['status' => $request->status]);
        
        return response()->json(['success' => true]);
    }

    public function search(Request $request)
    {
        $complaint = Complaint::find($request->id);
        
        return response()->json(['complaint' => $complaint]);
    }
}
