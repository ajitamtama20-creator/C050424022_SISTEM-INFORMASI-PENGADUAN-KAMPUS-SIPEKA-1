<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Report;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (! auth()->user() || ! auth()->user()->is_admin) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalAdmin = User::where('is_admin', 1)->count();
        $totalTechnician = User::where('is_admin', 0)->count();
        $totalUsers = User::count();
        $totalTickets = Report::count();

        $latest = Report::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalAdmin','totalTechnician','totalUsers','totalTickets','latest'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Pending,Proses,Selesai']);
        $r = Report::findOrFail($id);
        $r->status = $request->status;
        $r->save();
        return redirect()->back()->with('success','Status updated');
    }

    public function respond(\App\Http\Requests\RespondRequest $request, $id)
    {
        $data = $request->validated();
        $r = Report::findOrFail($id);
        $r->response = $data['response'];
        if (! empty($data['status'])) {
            $r->status = $data['status'];
        }
        $r->save();
        return redirect()->back()->with('success','Tanggapan terkirim');
    }

    // Additional admin pages (simple stubs)
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users_create');
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'is_admin' => 'nullable',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        return redirect()->route('admin.users')->with('success', 'User created');
    }

    public function destroyUser($id)
    {
        $u = User::findOrFail($id);
        $u->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted');
    }

    public function tickets()
    {
        $tickets = Report::all();
        return view('admin.tickets', compact('tickets'));
    }

    public function createTicket()
    {
        return view('admin.tickets_create');
    }

    public function storeTicket(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'nim' => 'nullable|string',
            'category' => 'nullable|string',
            'content' => 'required|string',
        ]);

        Report::create($data);

        return redirect()->route('admin.tickets')->with('success', 'Ticket created');
    }

    public function destroyTicket($id)
    {
        $r = Report::findOrFail($id);
        $r->delete();
        return redirect()->route('admin.tickets')->with('success', 'Ticket deleted');
    }

    public function reports()
    {
        $reports = Report::all();
        return view('admin.reports', compact('reports'));
    }

    public function createReport()
    {
        return view('admin.reports_create');
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'nim' => 'nullable|string',
            'category' => 'nullable|string',
            'content' => 'required|string',
        ]);

        Report::create($data);

        return redirect()->route('admin.reports')->with('success', 'Report created');
    }

    public function destroyReport($id)
    {
        $r = Report::findOrFail($id);
        $r->delete();
        return redirect()->route('admin.reports')->with('success', 'Report deleted');
    }

    public function changePassword()
    {
        return view('admin.password');
    }
}
