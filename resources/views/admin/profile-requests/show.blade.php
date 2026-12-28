@extends('admin.master.master')

@section('title', 'Review Profile Request')

@section('body')
<div class="module-heading">
    <div>
        <div class="eyebrow">PROFILE ACCESS</div>
        <h1><span class="heading-icon"><i class="bi bi-clipboard-check-fill"></i></span>Review Profile Request</h1>
        <p>Review the customer's request before granting profile creation access.</p>
    </div>
    <a class="module-secondary" href="{{ route('admin.profile-requests.index') }}"><i class="bi bi-arrow-left"></i> Back to requests</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <section class="module-panel">
            <h2 class="h5 mb-3">Request details</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        <tr><th style="width:200px">Customer</th><td>{{ $profileRequest->customer?->name ?? 'Customer account deleted' }}</td></tr>
                        <tr><th>Email</th><td>{{ $profileRequest->customer?->email ?? '—' }}</td></tr>
                        <tr><th>Requested profile</th><td>{{ str($profileRequest->requested_profile_type)->title() }}</td></tr>
                        <tr><th>Submitted</th><td>{{ $profileRequest->created_at?->format('d M Y, h:i A') }}</td></tr>
                        <tr><th>Status</th><td><span class="soft-tag {{ $profileRequest->status === 'approved' ? 'tag-active' : ($profileRequest->status === 'rejected' ? 'tag-inactive' : 'tag-violet') }}">{{ str($profileRequest->status)->title() }}</span></td></tr>
                        <tr><th>Message</th><td>{!! $profileRequest->message ? nl2br(e($profileRequest->message)) : '—' !!}</td></tr>
                        @if($profileRequest->review_note)<tr><th>Review note</th><td>{!! nl2br(e($profileRequest->review_note)) !!}</td></tr>@endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        @if($profileRequest->status === 'pending')
            <section class="module-panel mb-3">
                @if($profileRequest->customer?->isActive())
                    <h2 class="h5">Decision</h2>
                    <p class="small text-muted">Approve to grant the requested profile creation access.</p>
                    <form method="post" action="{{ route('admin.profile-requests.approve', $profileRequest) }}" data-confirm="Approve this profile creation request?" data-confirm-button="Approve request">
                        @csrf
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-check-circle"></i> Approve request</button>
                    </form>
                @else
                    <h2 class="h5">Approve request</h2>
                    <div class="alert alert-warning mb-0">Approval requires an active customer account.</div>
                @endif
            </section>
            <section class="module-panel">
                <h2 class="h5">Reject request</h2>
                <form method="post" action="{{ route('admin.profile-requests.reject', $profileRequest) }}">
                    @csrf
                    <textarea class="form-control mb-3" name="review_note" rows="4" maxlength="2000" placeholder="Optional reason"></textarea>
                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-x-circle"></i> Reject request</button>
                </form>
            </section>
        @else
            <div class="alert alert-info">This request has already been reviewed.</div>
        @endif
    </div>
</div>
@endsection
