@extends('admin.master.master')
@section('title', request('type') === 'personal' ? 'Individual Profiles' : (request('type') === 'company' ? 'Company Profiles' : 'Profile Management'))
@section('body')
<div class="module-heading">
  <div><div class="eyebrow">PROFILE MANAGEMENT</div><h1><span class="heading-icon"><i class="bi bi-person-vcard"></i></span>{{ request('type') === 'personal' ? 'Individual Profiles' : (request('type') === 'company' ? 'Company Profiles' : 'All Profiles') }}</h1><p>Manage {{ request('type') === 'personal' ? 'individual' : (request('type') === 'company' ? 'company' : 'personal and company') }} profiles, assign customers, review versions and control publication.</p></div>
  <div class="d-flex flex-wrap gap-2 align-items-center">
    <a class="module-secondary" href="{{ route('admin.profiles.trash') }}"><i class="bi bi-trash3"></i> Profile Trash</a>
    @if(request('type') !== 'company')
      <a class="module-btn" href="{{ route('admin.profiles.create', ['type' => 'personal']) }}"><i class="bi bi-person-plus"></i> Add Personal Profile</a>
    @endif
    @if(request('type') !== 'personal')
      <a class="module-btn" href="{{ route('admin.profiles.create', ['type' => 'company']) }}"><i class="bi bi-building"></i> Add Company Profile</a>
    @endif
  </div>
</div>
<div class="ops-stats">
  <div class="ops-stat"><i class="bi bi-collection"></i><div><strong>{{ number_format($stats['total']) }}</strong><span>Total profiles</span></div></div>
  <div class="ops-stat mint"><i class="bi bi-globe2"></i><div><strong>{{ number_format($stats['published']) }}</strong><span>Published</span></div></div>
  <div class="ops-stat violet"><i class="bi bi-hourglass-split"></i><div><strong>{{ number_format($stats['pending']) }}</strong><span>Pending submissions</span></div></div>
  <div class="ops-stat"><i class="bi bi-pencil-square"></i><div><strong>{{ number_format($stats['drafts']) }}</strong><span>Draft / correction</span></div></div>
</div>
<section class="module-panel module-list-panel">
  <form class="module-toolbar" method="get" action="{{ route('admin.profiles.index') }}">
    <div class="module-toolbar-hint"><span class="toolbar-indicator"></span> {{ request('type') === 'personal' ? 'Individual profiles' : (request('type') === 'company' ? 'Company profiles' : 'All profiles') }}</div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <select class="form-select" name="type" aria-label="Profile type"><option value="">All types</option><option value="personal" @selected(request('type')==='personal')>Personal</option><option value="company" @selected(request('type')==='company')>Company</option></select>
      <select class="form-select" name="status" aria-label="Profile status"><option value="">All statuses</option><option value="published" @selected(request('status')==='published')>Published</option><option value="pending" @selected(request('status')==='pending')>Pending review</option><option value="draft" @selected(request('status')==='draft')>Draft</option><option value="inactive" @selected(request('status')==='inactive')>Inactive</option></select>
      <label class="module-search"><i class="bi bi-search"></i><input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Search profile or slug..."></label>
      <button class="module-secondary" type="submit">Filter</button>
    </div>
  </form>
  <form id="bulkDeleteProfilesForm" method="post" action="{{ route('admin.profiles.bulk-destroy') }}" data-confirm="Move all selected profiles to trash? They can be restored later." data-confirm-button="Move to trash">@csrf @method('DELETE')</form>
  <div class="customer-bulk-toolbar"><div class="small text-secondary"><i class="bi bi-check2-square me-1"></i><span id="selected-profile-count">0</span> selected on this page</div><button id="bulk-delete-profiles-button" type="submit" form="bulkDeleteProfilesForm" class="customer-bulk-delete" disabled><i class="bi bi-trash3"></i> Delete selected (<span id="bulk-delete-profile-count">0</span>)</button></div>
  <div class="table-responsive"><table class="table admin-table module-table"><thead><tr><th class="customer-select-cell"><input id="select-all-profiles" type="checkbox" aria-label="Select all profiles on this page"></th><th>Profile</th><th>Type</th><th>Status</th><th>Customer</th><th>Published</th><th>Latest version</th><th class="actions-header">Actions</th></tr></thead><tbody>
    @forelse($profiles as $profile)
      @php
        $pending = $profile->latestVersion?->review_status === 'pending';
        $details = $profile->profile_type === 'personal'
            ? ($profile->publishedVersion?->personalDetails ?? $profile->latestVersion?->personalDetails)
            : ($profile->publishedVersion?->companyDetails ?? $profile->latestVersion?->companyDetails);
        $name = $profile->profile_type === 'personal' ? ($details?->full_name ?? $profile->slug) : ($details?->company_name ?? $profile->slug);
      @endphp
      <tr><td class="customer-select-cell"><input class="profile-row-checkbox" form="bulkDeleteProfilesForm" type="checkbox" name="profile_ids[]" value="{{ $profile->id }}" aria-label="Select {{ $name }}"></td><td><strong>{{ $name }}</strong><small class="d-block text-muted">/{{ $profile->slug }}</small></td><td><span class="soft-tag">{{ ucfirst($profile->profile_type) }}</span></td><td>@if($pending)<span class="soft-tag tag-violet">Pending review</span>@elseif($profile->latestVersion?->review_status==='changes_requested')<span class="soft-tag tag-inactive">Correction requested</span>@elseif($profile->status==='published')<span class="soft-tag tag-active">Published</span>@elseif($profile->status==='inactive')<span class="soft-tag tag-inactive">Inactive</span>@else<span class="soft-tag tag-inactive">Draft</span>@endif</td><td>{{ $profile->customerAccess->first()?->customer?->name ?? $profile->createdByCustomer?->name ?? '—' }}</td><td>{{ $profile->published_at?->format('d M Y') ?? '—' }}</td><td>{{ $profile->latestVersion?->version_number ? 'v'.$profile->latestVersion->version_number.' · '.str($profile->latestVersion->review_status)->replace('_',' ')->title() : '—' }}</td><td class="actions-cell"><div class="d-flex justify-content-end flex-wrap gap-2">@if($pending)<a class="btn btn-sm btn-primary" href="{{ route('admin.profiles.review',$profile->latestVersion) }}">Review</a>@else<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.profiles.edit',$profile) }}">Edit</a>@endif<a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.profiles.history',$profile) }}">History</a>@if($profile->status==='published')<a class="btn btn-sm btn-light" href="{{ $profile->publicUrl() }}" target="_blank" rel="noopener">View</a>@endif @if(!$pending)<form method="post" action="{{ route('admin.profiles.toggle-status',$profile) }}" data-confirm="{{ $profile->status === 'inactive' ? 'Activate this profile?' : 'Make this profile inactive? It will be hidden from the public website.' }}" data-confirm-button="{{ $profile->status === 'inactive' ? 'Activate profile' : 'Make inactive' }}">@csrf<button type="submit" class="btn btn-sm btn-outline-secondary">{{ $profile->status === 'inactive' ? 'Activate' : 'Inactive' }}</button></form>@endif<form method="post" action="{{ route('admin.profiles.destroy',$profile) }}" data-confirm="Move this profile to trash? You can restore it later." data-confirm-button="Move to trash">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr>
    @empty<tr><td colspan="8" class="text-center py-4">No profiles found.</td></tr>@endforelse
  </tbody></table></div>
  @include('admin.shared._pagination', ['paginator' => $profiles])
</section>
@endsection

@section('scripts')
<script>
(() => {
    const selectAll = document.getElementById('select-all-profiles');
    const count = document.getElementById('selected-profile-count');
    const countLabel = document.getElementById('bulk-delete-profile-count');
    const button = document.getElementById('bulk-delete-profiles-button');
    const checkboxes = () => Array.from(document.querySelectorAll('.profile-row-checkbox'));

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
        if (event.target.matches('.profile-row-checkbox')) refreshSelection();
    });
    refreshSelection();
})();
</script>
@endsection
