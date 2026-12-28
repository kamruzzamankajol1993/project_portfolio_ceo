@extends('admin.master.master')

@section('title', 'Profile Trash')

@section('body')
<div class="module-heading">
    <div>
        <div class="eyebrow">PROFILE MANAGEMENT</div>
        <h1><span class="heading-icon"><i class="bi bi-trash3"></i></span>Profile Trash</h1>
        <p>Restore profiles that were removed from the active profile lists.</p>
    </div>
    <a class="module-secondary" href="{{ route('admin.profiles.index') }}"><i class="bi bi-arrow-left"></i> Back to profiles</a>
</div>

<section class="module-panel module-list-panel">
    <div class="module-toolbar">
        <div class="module-toolbar-hint"><span class="toolbar-indicator"></span> Deleted profiles</div>
        <form class="module-search" action="{{ route('admin.profiles.trash') }}" method="get" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Search deleted profiles" aria-label="Search deleted profiles">
        </form>
    </div>

    <form id="bulkRestoreProfilesForm" method="post" action="{{ route('admin.profiles.trash.bulk-restore') }}" data-confirm="Restore all selected profiles?" data-confirm-button="Restore profiles">
        @csrf
    </form>
    <div class="customer-bulk-toolbar">
        <div class="small text-secondary"><i class="bi bi-check2-square me-1"></i><span id="selected-trash-profile-count">0</span> selected on this page</div>
        <button id="bulk-restore-profiles-button" type="submit" form="bulkRestoreProfilesForm" class="module-btn" disabled>
            <i class="bi bi-arrow-counterclockwise"></i> Restore selected (<span id="bulk-restore-profile-count">0</span>)
        </button>
    </div>

    <div class="table-responsive">
        <table class="table admin-table module-table">
            <thead><tr><th class="customer-select-cell"><input id="select-all-trash-profiles" type="checkbox" aria-label="Select all deleted profiles on this page"></th><th>Profile</th><th>Type</th><th>Previous status</th><th>Deleted on</th><th class="actions-header">Actions</th></tr></thead>
            <tbody>
            @forelse($profiles as $profile)
                @php
                    $details = $profile->profile_type === 'personal'
                        ? $profile->publishedVersion?->personalDetails
                        : $profile->publishedVersion?->companyDetails;
                    $name = $profile->profile_type === 'personal'
                        ? ($details?->full_name ?? $profile->slug)
                        : ($details?->company_name ?? $profile->slug);
                @endphp
                <tr>
                    <td class="customer-select-cell"><input class="trash-profile-row-checkbox" form="bulkRestoreProfilesForm" type="checkbox" name="profile_ids[]" value="{{ $profile->id }}" aria-label="Select {{ $name }}"></td>
                    <td><strong>{{ $name }}</strong><small class="d-block text-muted">/{{ $profile->slug }}</small></td>
                    <td>{{ ucfirst($profile->profile_type) }}</td>
                    <td><span class="soft-tag {{ $profile->status === 'published' ? 'tag-active' : 'tag-inactive' }}">{{ str($profile->status)->title() }}</span></td>
                    <td>{{ $profile->deleted_at?->format('d M Y, h:i A') }}</td>
                    <td class="actions-cell">
                        <form method="post" action="{{ route('admin.profiles.trash.restore', $profile->slug) }}" data-confirm="Restore this profile?" data-confirm-button="Restore profile">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-counterclockwise"></i> Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">Trash is empty.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.shared._pagination', ['paginator' => $profiles])
</section>
@endsection

@section('scripts')
<script>
(() => {
    const selectAll = document.getElementById('select-all-trash-profiles');
    const count = document.getElementById('selected-trash-profile-count');
    const countLabel = document.getElementById('bulk-restore-profile-count');
    const button = document.getElementById('bulk-restore-profiles-button');
    const checkboxes = () => Array.from(document.querySelectorAll('.trash-profile-row-checkbox'));

    function refreshSelection() {
        const items = checkboxes();
        const selected = items.filter((checkbox) => checkbox.checked).length;
        if (selectAll) {
            selectAll.checked = items.length > 0 && selected === items.length;
            selectAll.indeterminate = selected > 0 && selected < items.length;
        }
        if (count) count.textContent = String(selected);
        if (countLabel) countLabel.textContent = String(selected);
        if (button) button.disabled = selected === 0;
    }

    selectAll?.addEventListener('change', () => {
        checkboxes().forEach((checkbox) => { checkbox.checked = selectAll.checked; });
        refreshSelection();
    });
    document.addEventListener('change', (event) => {
        if (event.target.matches('.trash-profile-row-checkbox')) refreshSelection();
    });
    refreshSelection();
})();
</script>
@endsection
