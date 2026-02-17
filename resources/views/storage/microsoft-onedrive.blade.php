@extends('layouts.app')

@section('title','Add OneDrive Storage')
@section('page-title','Add Storage')

@section('content')

{{-- Storage Type Switch --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control"
            onchange="handleStorageChange(this.value)">
        <option value="google-drive">Google Drive</option>
        <option value="dropbox">Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
        <option value="onedrive" selected>Microsoft OneDrive</option>
         <option value="zoho work drive">Zoho work drive</option>
          <option value="SFTP Integration">SFTP Integration</option>
          <option value="Microsoft share Point">Microsoft Share Point</option>
    </select>
</div>

<form method="POST" action="{{ route('storage.onedrive.store') }}">
    @csrf
     {{-- Row 1 --}}
    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">OneDrive Client ID</label>
            <input type="text" name="client_id" class="form-control"  placeholder=" OneDrive Client ID" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">OneDrive Refresh Token</label>
            <input type="text" name="refresh_token" class="form-control"  placeholder="OneDrive Refresh Token" required>
        </div>
    </div>

    {{-- Row 2 --}}
    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">OneDrive Client Secret</label>
            <input type="text" name="client_secret" class="form-control"placeholder="OneDrive Client Secret" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">OneDrive Redirect URL</label>
            <input type="url" name="redirect_url" class="form-control"  placeholder=" OneDrive Redirect URI" required>
        </div>
    </div>

    {{-- Tenant ID --}}
    <label class="form-label mt-3">Tenant ID</label>
    <input type="text" name="tenant_id" class="form-control" placeholder="Tenant ID" required>

    {{-- Submit --}}
    <div class="mt-4">
        <button class="btn btn-primary">
            Add Storage
        </button>
    </div>
</form>
@endsection
