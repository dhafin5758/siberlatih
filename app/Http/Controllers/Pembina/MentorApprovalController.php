<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\ReviewMentorRequest;
use App\Models\MentorProfile;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MentorApprovalController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) && isset(MentorProfile::STATUS_LABELS[$status]) ? $status : null;

        $profiles = MentorProfile::query()->with('user:id,name,email')
            ->whereHas('user', fn ($query) => $query->where('role', 'mentor'))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()->orderByDesc('user_id')
            ->paginate(15)->appends(['status' => $status]);

        return view('pembina.mentor.index', [
            'profiles' => $profiles,
            'status' => $status,
            'statusLabels' => MentorProfile::STATUS_LABELS,
        ]);
    }

    public function show(MentorProfile $mentorProfile): View
    {
        $mentorProfile->load(['user:id,name,email,role', 'reviewer:id,name']);
        abort_unless($mentorProfile->user->role === 'mentor', 404);

        return view('pembina.mentor.show', [
            'profile' => $mentorProfile,
            'statusLabels' => MentorProfile::STATUS_LABELS,
            'hasCv' => $this->availableCvPath($mentorProfile) !== null,
        ]);
    }

    public function downloadCv(MentorProfile $mentorProfile): StreamedResponse
    {
        abort_unless($mentorProfile->user->role === 'mentor', 404);
        $path = $this->availableCvPath($mentorProfile);
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, 'CV-mentor-'.$mentorProfile->getKey().'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function update(ReviewMentorRequest $request, MentorProfile $mentorProfile): RedirectResponse
    {
        $decision = $request->validated('decision');
        [$requiredStatus, $newStatus, $action, $message] = match ($decision) {
            'approve' => ['pending', 'approved', 'mentor_approved', 'Pengajuan mentor disetujui.'],
            'reject' => ['pending', 'rejected', 'mentor_rejected', 'Pengajuan mentor ditolak.'],
            'deactivate' => ['approved', 'inactive', 'mentor_deactivated', 'Akun mentor dinonaktifkan.'],
        };

        DB::transaction(function () use ($request, $mentorProfile, $requiredStatus, $newStatus, $action, $decision): void {
            $profile = MentorProfile::query()->lockForUpdate()->findOrFail($mentorProfile->getKey());
            $mentor = $profile->user;
            abort_unless($mentor->role === 'mentor', 404);

            if ($profile->status !== $requiredStatus ||
                ($decision !== 'deactivate' && $request->validated('version') !== $profile->reviewVersion())) {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan sudah berubah. Tinjau data terbaru sebelum mencoba lagi.',
                ]);
            }

            if ($decision === 'approve' && $this->availableCvPath($profile) === null) {
                throw ValidationException::withMessages(['decision' => 'CV harus tersedia sebelum pengajuan dapat disetujui.']);
            }

            if (! $profile->update([
                'status' => $newStatus,
                'rejection_reason' => $request->validated('reason'),
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ])) {
                throw new RuntimeException('Status mentor gagal diperbarui.');
            }

            $this->activityLogs->log($request->user(), $action, $profile, [
                'name' => $mentor->name,
                'status' => $newStatus,
            ]);
        });

        return redirect()->route('pembina.mentor.show', $mentorProfile)->with('status', $message);
    }

    private function availableCvPath(MentorProfile $profile): ?string
    {
        $path = $profile->cv_path;
        if (! is_string($path) || ! preg_match('~\Amentor-cvs/[A-Za-z0-9_-]+\.pdf\z~i', $path)) {
            return null;
        }

        return Storage::disk('local')->exists($path) ? $path : null;
    }
}
