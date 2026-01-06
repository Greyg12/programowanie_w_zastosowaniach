<?php

namespace App\Http\Controllers;

use App\Models\WorkHour;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkHourController extends Controller
{
    /**
     * Display a listing of work hours
     */
    public function index(Request $request)
    {
        $query = WorkHour::with(['user', 'addedBy']);

        if (Auth::user()->isEmployee()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('month')) {
            $date = \Carbon\Carbon::parse($request->month);
            $query->whereYear('work_date', $date->year)
                  ->whereMonth('work_date', $date->month);
        }

        $workHours = $query->orderBy('work_date', 'desc')->paginate(20);

        $users = User::where('role', 'employee')
                    ->orderBy('name')
                    ->get();

        return view('work-hours.index', compact('workHours', 'users'));
    }

    /**
     * Show the form for creating a new work hour entry
     */
    public function create()
    {
        $users = User::where('is_active', true)
                    ->where('role', 'employee')
                    ->orderBy('name')
                    ->get();
        
        return view('work-hours.create', compact('users'));
    }

    /**
     * Store a newly created work hour entry
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date', 'regex:/^\d{4}-\d{2}-\d{2}$/'],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:24', 'regex:/^\d+(\.\d{1,2})?$/'],
            'description' => ['nullable', 'string', 'max:500', 'regex:/^[a-zA-Z0-9ąćęłńóśźżĄĆĘŁŃÓŚŹŻ\s\.,\-\/()]+$/u'],
        ]);

        $exists = WorkHour::where('user_id', $validated['user_id'])
                          ->where('work_date', $validated['work_date'])
                          ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Godziny pracy dla tego pracownika w tym dniu już istnieją!');
        }

        WorkHour::create([
            'user_id' => $validated['user_id'],
            'added_by' => Auth::id(),
            'work_date' => $validated['work_date'],
            'hours' => $validated['hours'],
            'description' => $validated['description'] ?? null,
            'status' => 'approved',
        ]);

        return redirect()->route('work-hours.index')->with('success', 'Godziny pracy zostały dodane!');
    }

    /**
     * Display the specified work hour entry
     */
    public function show(WorkHour $workHour)
    {
        $workHour->load(['user', 'addedBy', 'comments.user']);
        
        return view('work-hours.show', compact('workHour'));
    }

    /**
     * Show the form for editing the specified work hour entry
     */
    public function edit(WorkHour $workHour)
    {
        $users = User::where('is_active', true)
                    ->where('role', 'employee')
                    ->orderBy('name')
                    ->get();
        
        return view('work-hours.edit', compact('workHour', 'users'));
    }

    /**
     * Update the specified work hour entry
     */
    public function update(Request $request, WorkHour $workHour)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date', 'regex:/^\d{4}-\d{2}-\d{2}$/'],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:24', 'regex:/^\d+(\.\d{1,2})?$/'],
            'description' => ['nullable', 'string', 'max:500', 'regex:/^[a-zA-Z0-9ąćęłńóśźżĄĆĘŁŃÓŚŹŻ\s\.,\-\/()]+$/u'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $workHour->update($validated);

        return redirect()->route('work-hours.index')->with('success', 'Godziny pracy zostały zaktualizowane!');
    }

    /**
     * Remove the specified work hour entry
     */
    public function destroy(WorkHour $workHour)
    {
        $workHour->delete();

        return redirect()->route('work-hours.index')->with('success', 'Wpis został usunięty!');
    }

    /**
     * Show monthly summary for a user
     */
    public function monthlySummary(Request $request)
    {
        $userId = $request->input('user_id', Auth::id());
        $date = $request->input('month') ? \Carbon\Carbon::parse($request->input('month')) : now();

        $user = User::findOrFail($userId);
        
        $workHours = WorkHour::where('user_id', $userId)
                            ->whereYear('work_date', $date->year)
                            ->whereMonth('work_date', $date->month)
                            ->orderBy('work_date', 'desc')
                            ->get();

        $totalHours = $workHours->sum('hours');

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('work-hours.monthly-summary', compact('user', 'workHours', 'totalHours', 'date', 'users'));
    }
}
