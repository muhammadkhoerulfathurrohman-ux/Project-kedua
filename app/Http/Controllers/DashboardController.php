<?php

namespace App\Http\Controllers;

use App\Models\CounselingRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'siswa') {
            $requests = CounselingRequest::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.student', compact('user', 'requests'));
        }

        if ($user->role === 'guru_bk') {
            $pending = CounselingRequest::where('status', 'pending')->latest()->get();
            $answered = CounselingRequest::where('status', 'answered')->latest()->take(5)->get();

            return view('dashboard.counselor', compact('user', 'pending', 'answered'));
        }

        if ($user->role === 'admin') {
            $stats = [
                'students' => User::where('role', 'siswa')->count(),
                'counselors' => User::where('role', 'guru_bk')->count(),
                'requests' => CounselingRequest::count(),
            ];
            $recent = CounselingRequest::latest()->take(5)->get();

            return view('dashboard.admin', compact('user', 'stats', 'recent'));
        }

        abort(403, 'Role tidak dikenali.');
    }
}
