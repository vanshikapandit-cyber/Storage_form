@extends('layouts.app')

@section('title','Zoho WorkDrive Storage')
@section('page-title','Add Storage')

@section('content')

{{-- Storage Type selector (switch forms) --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control" onchange="handleStorageChange(this.value)">
        <option value="google-drive">Google Drive</option>
        <option value="dropbox">Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
        <option value="zoho_workdrive" selected>Zoho WorkDrive</option>
         <option value="Microsoft one drive">Microsoft one drive</option>
          <option value="SFTP Integration">SFTP Integration</option>
          <option value="Microsoft share Point">Microsoft Share Point</option>
    </select>
</div>

<form method="POST" action="{{ route('storage.zoho.store') }}">
    @csrf

    <label class="form-label mt-3">Zoho Client ID</label>
    <input type="text" name="zoho_client_id" class="form-control" placeholder=" Zoho Client ID" required>

      {{-- Row 1: Client Secret + Refresh Token --}}
    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Zoho Client Secret</label>
            <input type="text"
                   name="zoho_client_secret"
                   class="form-control"
                   placeholder=" Zoho Client Secret"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Zoho Refresh Token</label>
            <input type="text"
                   name="zoho_refresh_token"
                   class="form-control"
                   placeholder="Zoho Refresh Token"
                   required>
        </div>
    </div>
   
    <div class="mt-4 d-flex justify-content-between align-items-center">
        <button class="btn btn-primary">Add Storage</button>
    </div>
</form>
@endsection
