<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingLead;
use Illuminate\Http\Request;

class AdminLandingLeadController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $leads = LandingLead::with('landingPage')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => LandingLead::count(),
            'new' => LandingLead::where('status', LandingLead::STATUS_NEW)->count(),
            'contacted' => LandingLead::where('status', LandingLead::STATUS_CONTACTED)->count(),
            'completed' => LandingLead::where('status', LandingLead::STATUS_COMPLETED)->count(),
            'cancelled' => LandingLead::where('status', LandingLead::STATUS_CANCELLED)->count(),
        ];

        return view('mdadmin.landing-leads.index', [
            'leads' => $leads,
            'stats' => $stats,
            'status' => $status,
            'statuses' => LandingLead::statuses(),
        ]);
    }

    public function update(Request $request, LandingLead $landingLead)
    {
        $data = $request->validate([
            'status' => 'required|in:new,contacted,completed,cancelled',
        ]);

        $landingLead->update(['status' => $data['status']]);

        return redirect()
            ->route('mdadmin.landing-leads.index')
            ->with('success', 'სტატუსი განახლდა.');
    }

    public function destroy(LandingLead $landingLead)
    {
        $landingLead->delete();

        return redirect()
            ->route('mdadmin.landing-leads.index')
            ->with('success', 'მოთხოვნა წაიშალა.');
    }
}
