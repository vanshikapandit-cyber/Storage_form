@extends('layouts.app')

@section('title', 'Add Storage')
@section('page-title', 'Add Storage')

@section('content')

<label class="form-label">Select Storage Type</label>

<div class="select-wrapper">
    <select class="form-control" required onchange="handleStorageChange(this.value)">
        <option value="" disabled selected>Select</option>
        <option value="google-drive">Google Drive</option>
        <option value="dropbox">Dropbox</option>
         <option value="zoho work drive">Zoho work drive</option>
          <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
          <option value="Microsoft one drive">Microsoft one drive</option>
          <option value="SFTP Integration">SFTP Integration</option>
          <option value="Microsoft share Point">Microsoft Share Point</option>


    </select>
</div>
@endsection

