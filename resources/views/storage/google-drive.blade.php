@extends('layouts.app')
@section('title','Add Google Drive Storage')
@section('page-title','Add Storage')

@section('content')

{{-- Display Validation / General Errors --}}
@if ($errors->any())
    <div class="custom-error mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>          
    </div>
@endif


{{-- Storage switch --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control" onchange="handleStorageChange(this.value)">
        <option value="google-drive" selected>Google Drive</option>
        <option value="dropbox">Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket </Option>
        <option value="zoho work drive">Zoho work drive</option>
        <option value="Microsoft one drive">Microsoft one drive</option>
        <option value="SFTP Integration">SFTP Integration</option>
        <option value="Microsoft share Point">Microsoft Share Point</option>
    </select>
</div>

<form method="POST" action="{{ route('storage.google-drive.store') }}">
    @csrf

    {{-- Google Drive specific fields --}}
    <label class="form-label mt-3">Client ID</label>
    <input type="text" name="client_id" class="form-control" placeholder="Client ID" value="{{ old('client_id') }}" required>

    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label">Client Secret</label>
            <input type="text" name="client_secret" placeholder="Client Secret" class="form-control" value="{{ old('client_secret') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Refresh Token</label>
            <input type="text" name="refresh_token" placeholder="Refresh Token" class="form-control" value="{{ old('refresh_token') }}">
        </div>
    </div>
    <!--removed the data older than and note-->
   
   <div class="mt-4">
        <button type="submit" class="btn btn-primary px-4">Add Storage</button>
    </div>
</form>
@endsection
