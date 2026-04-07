<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function index(Request $request) {
        $query = Enquiry::orderBy('created_at', 'desc');
        if ($request->status) $query->where('status', $request->status);
        $enquiries = $query->paginate(15);
        $counts = [
            'all' => Enquiry::count(),
            'new' => Enquiry::where('status','new')->count(),
            'in_progress' => Enquiry::where('status','in_progress')->count(),
            'resolved' => Enquiry::where('status','resolved')->count(),
            'spam' => Enquiry::where('status','spam')->count(),
        ];
        return view('admin.enquiries.index', compact('enquiries', 'counts'));
    }

    public function show(Enquiry $enquiry) {
        if ($enquiry->status === 'new') {
            $enquiry->update(['status' => 'in_progress']);
        }
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry) {
        $request->validate(['status' => 'required|in:new,in_progress,resolved,spam']);
        $enquiry->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);
        return back()->with('success', 'Enquiry updated!');
    }

    public function destroy(Enquiry $enquiry) {
        $enquiry->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted!');
    }
}
