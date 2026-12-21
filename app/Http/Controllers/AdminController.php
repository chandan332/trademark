<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // 1. Display Dashboard, Charts & Leads List
    public function index()
    {
        // Summary Metrics
        $totalLeads = Lead::count();
        $todayLeads = Lead::whereDate('created_at', today())->count();
        $pendingLeads = Lead::where('is_contacted', false)->count();

        // Chart Data 1: Leads by State (Top 5)
        $leadsByState = Lead::select('state', DB::raw('count(*) as total'))
            ->groupBy('state')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'state');

        // Chart Data 2: Submissions Over the Last 7 Days
        $leadsByDate = Lead::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        // Paginated Leads Table
        $leads = Lead::latest()->paginate(10);

        // ADD THIS: Fetch all admin users
        $users = User::latest()->get();

        return view('admin.dashboard', compact(
            'totalLeads',
            'todayLeads',
            'pendingLeads',
            'leadsByState',
            'leadsByDate',
            'leads',
            'users'
        ));
    }

    // 2. Create Lead Manually
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'state' => 'required|string|max:255',
        ]);

        Lead::create($validated);
        return back()->with('success', 'New lead added successfully!');
    }

    // 3. Update Existing Lead
    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'state' => 'required|string|max:255',
        ]);

        $lead->update($validated);
        return back()->with('success', 'Lead updated successfully!');
    }

    public function toggleContactStatus(Lead $lead)
    {
        $lead->update([
            'is_contacted' => !$lead->is_contacted
        ]);

        return back()->with('success', 'Lead status updated successfully!');
    }

    // 4. Delete Lead
    public function destroy(Lead $lead)
    {
        $lead->delete();
        return back()->with('success', 'Lead deleted successfully!');
    }

    // 5. Create New Admin User
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'New admin user created successfully!');
    }

    // 6. Delete Admin User
    public function destroyUser(User $user)
    {
        // Prevent deleting yourself while logged in
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account while logged in!');
        }

        $user->delete();
        return back()->with('success', 'Admin user removed successfully!');
    }
}
