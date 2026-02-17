@extends('layouts.app')

@section('title','Add aws Storage')
@section('page-title','Add Storage')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control"
            onchange="handleStorageChange(this.value)">
            <option value="google-drive">Google Drive</option>
            <option value="dropbox">Dropbox</option>
            <option value="AWS-S3 Bucket" selected>AWS-S3 Bucket</option>
            <option value="zoho work drive">Zoho work drive</option>
            <option value="Microsoft one drive">Microsoft one drive</option>
            <option value="SFTP Integration">SFTP Integration</option>
            <option value="Microsoft share Point">Microsoft Share Point</option>
    </select>
</div>
<form method="POST" action="{{ route('storage.aws.store') }}">
    @csrf

   
    {{-- Access key + secret access key--}}
    <div class="row mt-3">
        <div class="col-md-6"> 
            <label class="form-label fw-bold">Access Key</label>
            <input type="text"
                   name="access_key"
                   class="form-control"
                   placeholder="Access Key"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Secret Access Key</label>
            <input type="text"
                   name="secret_access_key"
                   class="form-control"
                   placeholder="Secret Access Key"
                   required>
        </div>
</div>
{{--  Bucket Name + Region --}}
    <div class="row mt-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Bucket Name</label>
            <input type="text"
                   name="bucket_name"
                   class="form-control"
                   placeholder="Bucket Name"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-bold">Region</label>
            <input type="text"
                   name="region"
                   class="form-control"
                   placeholder="Region"
                   required>
        </div>
    </div>
    
    <!-- removed the data older than and note-->
    <div class="mt-4">
        <button class="btn btn-primary">Add Storage</button>
    </div>
</form>
@endsection

