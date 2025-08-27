<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoterRequest;
use App\Mail\VoterRegistrationMail;
use App\Models\ActivityLog;
use App\Models\Voter;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VoterController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        try {
            $query = Auth::user()->voters()->with('user');

            // District filter
            if ($request->filled('district')) {
                $query->where('district', $request->district);
            }

            // State filter
            if ($request->filled('state')) {
                $query->where('state', $request->state);
            }

            // Date range filter
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $voters = $query->latest()->paginate(10);
            
            // Get unique districts and states for filter dropdowns
            $districts = Auth::user()->voters()->distinct()->pluck('district');
            $states = Auth::user()->voters()->distinct()->pluck('state');

            return view('voter.index', compact('voters', 'districts', 'states'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error loading voters: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('voter.create');
    }

    public function store(StoreVoterRequest $request)
    {
        try {
            // Calculate age and validate
            $age = now()->parse($request->date_of_birth)->age;
            
            if ($age < 18) {
                return response()->json([
                    'success' => false,
                    'message' => 'Voter must be at least 18 years old to register.',
                    'errors' => ['date_of_birth' => ['Voter must be at least 18 years old.']]
                ], 422);
            }

            $voter = Voter::create([
                'user_id' => Auth::id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'address' => $request->address,
                'taluk' => $request->taluk,
                'district' => $request->district,
                'state' => $request->state,
                'age' => $age,
            ]);

            // Send registration notification email
            Mail::to($request->email)->send(new VoterRegistrationMail($voter));

            // Log activity
            ActivityLog::logActivity(Auth::id(), 'voter_registration', [
                'voter_id' => $voter->id,
                'register_id' => $voter->register_id
            ]);

            // return response()->json([
            //     'success' => true,
            //     'message' => 'Voter registered successfully! Registration ID: ' . $voter->register_id,
            //     'redirect' => route('voters.show', $voter->slug)
            // ]);
            return redirect()->route('voters.show', $voter->slug)->with('success', 'Voter registered successfully! Registration ID: ' . $voter->register_id);


        } catch (\Exception $e) {
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Registration failed: ' . $e->getMessage()
            // ], 500);
            return redirect()->back()->with('error', 'Registration failed: ' . $e->getMessage());

        }
    }

    public function show(Voter $voter)
    {
        try {
            $this->authorize('view', $voter);
            return view('voter.show', compact('voter'));
        } catch (\Exception $e) {
            return redirect()->route('voters.index')->with('error', 'Error viewing voter: ' . $e->getMessage());
        }
    }

    public function edit(Voter $voter)
    {
        try {
            $this->authorize('update', $voter);
            return view('voter.edit', compact('voter'));
        } catch (\Exception $e) {
            return redirect()->route('voters.index')->with('error', 'Error editing voter: ' . $e->getMessage());
        }
    }

    public function update(StoreVoterRequest $request, Voter $voter)
    {
        try {
            $this->authorize('update', $voter);

            // Calculate age and validate
            $age = Carbon::parse($request->date_of_birth)->age;
            
            if ($age < 18) {
                
                return redirect()->back()->with('error', 'Voter must be at least 18 years old.');
            }

            $voter->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'address' => $request->address,
                'taluk' => $request->taluk,
                'district' => $request->district,
                'state' => $request->state,
                'age' => $age,
            ]);

            return redirect()->route('voters.show', $voter->slug)->with('success', 'Voter updated successfully!');

        } catch (\Exception $e) {     
            return redirect()->back()->with('error',  'Update failed: ' . $e->getMessage());

        }
    }

    public function destroy(Voter $voter)
    {
        try {
            $this->authorize('delete', $voter);
            $voter->delete();     
            return redirect()->back()->with('success',  'Voter deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error',  'Delete failed: ' . $e->getMessage());
        }
    }

    public function toggleAttendance(Voter $voter)
    {
        try {
            $this->authorize('update', $voter);
            
            $voter->update([
                'is_attended' => !$voter->is_attended
            ]);
      
            // return response()->json([
            //     'success' => true,
            //     'message' => 'Attendance updated successfully!',
            //     'is_attended' => $voter->is_attended
            // ]);
            return redirect()->back()->with('success', 'Attendance updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Attendance update failed: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $query = Auth::user()->voters();

            // Apply same filters as index
            if ($request->filled('district')) {
                $query->where('district', $request->district);
            }

            if ($request->filled('state')) {
                $query->where('state', $request->state);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $voters = $query->get();

            $filename = 'voters_export_' . date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($voters) {
                $file = fopen('php://output', 'w');
                
                // Headers
                fputcsv($file, [
                    'Register ID', 'First Name', 'Last Name', 'Date of Birth', 
                    'Age', 'Mobile', 'Email', 'Address', 'Taluk', 
                    'District', 'State', 'Attended', 'Registration Date'
                ]);

                // Data
                foreach ($voters as $voter) {
                    fputcsv($file, [
                        $voter->register_id,
                        $voter->first_name,
                        $voter->last_name,
                        $voter->formatted_date_of_birth,
                        $voter->age,
                        $voter->mobile,
                        $voter->email,
                        $voter->address,
                        $voter->taluk,
                        $voter->district,
                        $voter->state,
                        $voter->is_attended ? 'Yes' : 'No',
                        $voter->formatted_created_at,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
}
