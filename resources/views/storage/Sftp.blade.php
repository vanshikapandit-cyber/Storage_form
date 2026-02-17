@extends('layouts.app')

@section('title','Add SFTP Storage')
@section('page-title','Add Storage')

@section('content')

{{-- Storage Type --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control"
            onchange="handleStorageChange(this.value)">
        <option value="google-drive">Google Drive</option>
        <option value="dropbox">Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
        <option value="SFTP Integration" selected>SFTP Integration</option>
        <option value="Microsoft one drive">Microsoft one drive</option>
         <option value="zoho work drive">Zoho work drive</option>
        <option value="Microsoft share Point">Microsoft Share Point</option>

    </select>
</div>

<form method="POST" 
      action="{{ route('storage.sftp.store') }}"
      enctype="multipart/form-data">
    @csrf
    <div class="row mt-3">
    <div class="col-md-6">
        <label class="form-label">User Name</label>
        <input type="text"
               name="username"
               placeholder="User Name"
               class="form-control"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="text"
               name="password"
               placeholder="Password"
               class="form-control">
    </div>
</div>
<label class="form-label mt-3">SFTP PEM Key</label>

<div class="input-group">
    <input type="file"
           name="pem_key"
           id="pem_key"
           class="d-none"
           accept=".pem">

    <input type="text"
           class="form-control"
           placeholder="SFTP PEM Key"
           readonly
           id="pem_key_name">

    <label class="input-group-text" for="pem_key">
        Browse
    </label>
</div>



<div class="row mt-3">
    <div class="col-md-8">
        <label class="form-label">SFTP Host</label>
        <input type="text"
               name="host"
               class="form-control"
               placeholder="SFTP Host"
               required>
    </div>

    <div class="col-md-4">
        <label class="form-label">SFTP Port</label>
        <input type="text"
               name="port"
               class="form-control"
               value="22"
               placeholder="SFTP Port"
               required>
    </div>
</div>


    {{-- Path --}}
    <label class="form-label mt-3">SFTP Path</label>
    <input type="text"
           name="path"
           class="form-control"
           placeholder="SFTP Path"
           required>


    {{-- Submit --}}
    <div class="mt-4">
        <button class="btn btn-primary">
            Add Storage
        </button>
    </div>
</form>
@endsection
