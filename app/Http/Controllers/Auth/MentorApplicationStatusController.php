<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResubmitMentorCvRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MentorApplicationStatusController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $mentorProfile = $request->user()->mentorProfile;

        abort_if($mentorProfile === null, 404);

        if ($mentorProfile->status === 'approved') {
            return redirect()->route('mentor.dashboard');
        }

        return view('mentor.status-pengajuan', [
            'mentorProfile' => $mentorProfile,
        ]);
    }

    public function resubmit(ResubmitMentorCvRequest $request): RedirectResponse
    {
        $mentorProfile = $request->user()->mentorProfile;

        abort_if($mentorProfile === null, 404);

        $newCvPath = $request->file('revisi_cv')->store('mentor-cvs', 'local');

        if ($newCvPath === false) {
            return back()->withInput()->withErrors([
                'revisi_cv' => 'CV revisi tidak dapat disimpan. Silakan coba lagi.',
            ]);
        }

        $oldCvPath = $mentorProfile->cv_path;

        try {
            DB::transaction(function () use ($mentorProfile, $newCvPath): void {
                $mentorProfile->update([
                    'cv_path' => $newCvPath,
                    'status' => 'pending',
                    'rejection_reason' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($newCvPath);

            throw $exception;
        }

        if ($oldCvPath !== null) {
            Storage::disk('local')->delete($oldCvPath);
        }

        return redirect()->route('mentor.status')->with(
            'status',
            'CV revisi berhasil dikirim. Status pengajuan kembali menunggu verifikasi.'
        );
    }
}
