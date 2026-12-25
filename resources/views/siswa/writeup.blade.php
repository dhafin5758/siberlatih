@extends('layouts.app', ['title' => 'Write-up Saya'])
@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8 space-y-4">
    <h1 class="text-2xl font-bold">Write-up: {{ $writeup->solve->challenge->title }}</h1>
    <p>Status: {{ ['submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu Revisi'][$writeup->status] }}</p>
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 whitespace-pre-wrap break-words">{{ $writeup->content }}</div>
    @if($writeup->feedback)
        <h2 class="font-bold">Umpan balik mentor</h2><p class="whitespace-pre-wrap">{{ $writeup->feedback }}</p>
    @endif
    <a href="{{ route('siswa.leaderboard') }}" class="underline">Leaderboard</a>
</div>
@endsection
