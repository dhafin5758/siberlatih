@extends('layouts.app', ['title' => 'Pengajuan Mentor'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-8 sm:px-6 lg:px-8">
    <a href="{{ route('pembina.mentor.index') }}" class="text-sm underline underline-offset-4">Kembali ke seleksi mentor</a>
    <header>
        <h1 class="text-2xl font-bold tracking-tight">{{ $profile->user->name }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ $profile->user->email }}</p>
    </header>

    @if (session('status'))
        <p role="status" class="rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul role="alert" class="space-y-1 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950 dark:text-red-200">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <section class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-lg font-bold">Detail Pengajuan</h2>
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-zinc-500">Status</dt><dd class="font-medium">{{ $statusLabels[$profile->status] }}</dd></div>
            <div><dt class="text-zinc-500">Jenis mentor</dt><dd>{{ $profile->mentor_type ? ucfirst($profile->mentor_type) : '—' }}</dd></div>
            @if ($profile->reviewer && $profile->reviewed_at)
                <div><dt class="text-zinc-500">Peninjauan terakhir</dt><dd>{{ $profile->reviewer->name }} · {{ $profile->reviewed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</dd></div>
            @endif
        </dl>
        @if ($profile->status === 'rejected' && $profile->rejection_reason)
            <div class="rounded-md bg-amber-50 p-3 text-sm text-amber-900 dark:bg-amber-950 dark:text-amber-200">
                <p class="font-semibold">Alasan penolakan</p>
                <p class="whitespace-pre-line">{{ $profile->rejection_reason }}</p>
            </div>
        @endif
        @if ($hasCv)
            <a href="{{ route('pembina.mentor.cv', $profile) }}" class="inline-flex text-sm font-semibold underline underline-offset-4">Unduh CV (PDF)</a>
        @else
            <p class="text-sm text-zinc-500">Berkas CV tidak tersedia.</p>
        @endif
    </section>

    @if ($profile->status === 'pending')
        <section class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-lg font-bold">Keputusan Pembina</h2>
            @if ($hasCv)
                <form method="POST" action="{{ route('pembina.mentor.update', $profile) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="decision" value="approve">
                    <input type="hidden" name="version" value="{{ $profile->reviewVersion() }}">
                    <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-950">Setujui Pengajuan</button>
                </form>
            @endif
            <form method="POST" action="{{ route('pembina.mentor.update', $profile) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <input type="hidden" name="decision" value="reject">
                <input type="hidden" name="version" value="{{ $profile->reviewVersion() }}">
                <label for="reason" class="block text-sm font-medium">Alasan penolakan</label>
                <textarea name="reason" id="reason" rows="3" maxlength="2000" required class="block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">{{ is_string(old('reason')) ? old('reason') : '' }}</textarea>
                <button class="rounded-md border border-red-500 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50 dark:text-red-300 dark:hover:bg-red-950">Tolak Pengajuan</button>
            </form>
        </section>
    @elseif ($profile->status === 'approved')
        <form method="POST" action="{{ route('pembina.mentor.update', $profile) }}" class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
            @csrf
            @method('PATCH')
            <input type="hidden" name="decision" value="deactivate">
            <p class="text-sm text-zinc-600 dark:text-zinc-400">Menonaktifkan akun akan menutup akses ke fitur mentor.</p>
            <button class="rounded-md border border-red-500 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50 dark:text-red-300 dark:hover:bg-red-950">Nonaktifkan Mentor</button>
        </form>
    @endif
</div>
@endsection
