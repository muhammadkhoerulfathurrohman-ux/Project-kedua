<?php

namespace App\Http\Controllers;

use App\Mail\CounselingReply;
use App\Mail\NewCounselingRequest;
use App\Models\CounselingRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CounselingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'siswa') {
            $requests = CounselingRequest::where('user_id', $user->id)
                ->latest()
                ->get();

            return view('counseling.student', compact('requests'));
        }

        if ($user->role === 'guru_bk') {
            $pending = CounselingRequest::where('status', 'pending')->latest()->get();
            $answered = CounselingRequest::where('status', 'answered')->latest()->get();

            return view('counseling.counselor', compact('pending', 'answered'));
        }

        abort(403, 'Akses tidak diizinkan.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'description' => 'required|string|min:20',
        ]);

        $counseling = CounselingRequest::create([
            'user_id' => auth()->id(),
            'topic' => $request->topic,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        $gurus = User::where('role', 'guru_bk')->get();
        foreach ($gurus as $guru) {
            Mail::to($guru->email)->send(new NewCounselingRequest($counseling));
        }

        return redirect()->route('counseling.index')->with('success', 'Permintaan konseling berhasil dikirim. Kami akan segera merespons.');
    }

    public function reply(Request $request, CounselingRequest $counseling)
    {
        $request->validate([
            'reply' => 'required|string|min:10',
        ]);

        $counseling->update([
            'counselor_reply' => $request->reply,
            'status' => 'answered',
            'replied_at' => now(),
        ]);

        Mail::to($counseling->student->email)->send(new CounselingReply($counseling));

        return redirect()->route('counseling.index')->with('success', 'Balasan konseling berhasil disimpan.');
    }
}
