@extends('layout.layout')

@php
    $title    = 'Reels';
    $subTitle = 'Reels';
    $limit    = \App\Models\Reel::MAX_REELS;
@endphp

@section('content')

@if (session('success'))
    <div class="alert alert-success mb-24">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger mb-24">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger mb-24">{{ $errors->first() }}</div>
@endif

@can('edit settings')
<div class="card mb-24">
    <div class="card-header border-bottom">
        <h5 class="mb-0">Upload video ({{ $reels->count() }}/{{ $limit }})</h5>
    </div>
    <div class="card-body p-24">
        @if ($reels->count() >= $limit)
            <p class="mb-0">Limit reached. Delete a video to upload a new one.</p>
        @else
            <form action="{{ route('dashboard.reels.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="form-label fw-semibold" for="title">Title (optional)</label>
                <input type="text" id="title" name="title" maxlength="100" value="{{ old('title') }}" class="form-control mb-16">
                <label class="form-label fw-semibold" for="video">Video (MP4 or WebM, up to {{ \App\Models\Reel::MAX_SIZE_KB / 1024 }} MB)</label>
                <input type="file" id="video" name="video" accept="video/mp4,video/webm" class="form-control mb-16" required>
                <button type="submit" class="btn btn-primary-600">Upload</button>
            </form>
        @endif
    </div>
</div>
@endcan

<div class="row gy-4">
    @forelse ($reels as $reel)
        <div class="col-sm-6 col-lg-3">
            <div class="card p-16">
                <video src="{{ asset('storage/' . $reel->video_path) }}" controls preload="metadata" style="width:100%;aspect-ratio:9/16;background:#000"></video>
                <p class="fw-semibold my-8">{{ $reel->title }}</p>
                @can('edit settings')
                    <form action="{{ route('dashboard.reels.destroy', $reel) }}" method="POST" onsubmit="return confirm('Delete this video?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger-100 text-danger-600 w-100">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <div class="col-12"><p>No videos yet.</p></div>
    @endforelse
</div>

@endsection
