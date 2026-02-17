@extends('layouts.app')

@section('title','Add Dropbox Storage')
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

{{-- Display Node API errors separately --}}
@if($errors->has('api_error'))
    <div class="alert alert-danger mt-2">
        {{ $errors->first('api_error') }}
    </div>
@endif

{{-- Storage Type Dropdown --}}
<label class="form-label">Storage Type</label>
<div class="select-wrapper">
    <select class="form-control" onchange="handleStorageChange(this.value)">
        <option value="google-drive">Google Drive</option>
        <option value="dropbox" selected>Dropbox</option>
        <option value="AWS-S3 Bucket ">AWS-S3 Bucket</option>
        <option value="zoho work drive">Zoho Work Drive</option>
        <option value="Microsoft one drive">Microsoft One Drive</option>
        <option value="SFTP Integration">SFTP Integration</option>
        <option value="Microsoft share Point">Microsoft Share Point</option>
    </select>
</div>

<form method="POST" action="{{ route('storage.dropbox.store') }}">
    @csrf

    {{-- Dropbox Fields --}}
    <label class="form-label mt-3">App Key</label>
    <input type="text" name="app_key" class="form-control" placeholder="App Key" 
           value="{{ old('app_key') }}" required>
    @error('app_key')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <label class="form-label mt-3">App Secret</label>
    <input type="text" name="app_secret" class="form-control" placeholder="App Secret"
           value="{{ old('app_secret') }}" required>
    @error('app_secret')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <label class="form-label mt-3">Refresh Token</label>
    <input type="text" name="refresh_token" class="form-control" placeholder="Refresh Token"
           value="{{ old('refresh_token') }}" required>
    @error('refresh_token')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <label class="form-label mt-3">Redirect URl</label>
    <input type="url" name="redirect_url" class="form-control" placeholder="Redirect URL"
           value="{{ old('redirect_url') }}" required>
    @error('redirect_url')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <div class="mt-4">
        <button type="submit" class="btn btn-primary px-4">Add Storage</button>
    </div>
</form>
@endsection
