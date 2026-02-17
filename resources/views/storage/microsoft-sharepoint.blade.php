@extends('layouts.app')

@section('title','Add SharePoint Storage')
@section('page-title','Add Storage')

@section('content')

{{-- Storage Type --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control"
            onchange="handleStorageChange(this.value)">
        <option value="google-drive">GoogleDrive</option>
        <option value="dropbox">Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
        <option value="SFTP Integration">SFTP Integration</option>
        <option value="Microsoft one drive">Microsoft OneDrive</option>
        <option value="zoho work drive">Zoho WorkDrive</option>
        <option value="Microsoft share Point" selected>Microsoft SharePoint</option>
    </select>
</div>

<form method="POST" 
      action="{{ route('storage.microsoft-sharepoint.store') }}">
    @csrf

   <div class="row mt-3">
    <div class="col-md-6">
        <label class="form-label">SharePoint Client ID</label>
        <input type="text"
               name="client_secret"
               class="form-control"
               placeholder="SharePoint Client ID"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">SharePoint Refresh Token</label>
        <input type="text"
               name="refresh_token"
               class="form-control"
               placeholder="SharePoint Refresh Token"
               required>
    </div>
</div>
<div class="row mt-3">
    <div class="col-md-6">
        <label class="form-label">SharePoint Client Secret</label>
        <input type="text"
               name="client_secret"
               class="form-control"
               placeholder="SharePoint Client Secret"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">SharePoint Site URL</label>
        <input type="url"
               name="site_url"
               class="form-control"
               placeholder="SharePoint Site URL"
               required>
    </div>
</div>


 
    {{-- Tenant ID --}}
    <label class="form-label mt-3">Tenant ID</label>
    <input type="text"
           name="tenant_id"
           class="form-control"
           placeholder="Tenant ID"
           required>

    {{-- SharePoint Drive Name --}}
    <label class="form-label mt-3">SharePoint Drive Name</label>
    <input type="text"
           name="drive_name"
           class="form-control"
           placeholder="SharePoint DriveName"
           required>

   
    {{-- Submit --}}
    <div class="mt-4">
        <button class="btn btn-primary">
            Add Storage
        </button>
    </div>
</form>
@endsection
