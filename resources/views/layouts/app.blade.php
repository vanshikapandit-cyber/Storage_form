<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Form')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="{{asset('css/form-layout.css')}}"> <!--- css layout--> 
</head>
<body>

<div class="form-wrapper">

    <div class="form-card">

        <!-- Header -->
        <div class="form-header d-flex justify-content-between align-items-center">
    <span>@yield('page-title')</span>

    <a href="{{ url('/storage/test-upload') }}" class="text-white text-decoration-none cancel-icon">
        &times;
    </a>
</div>


        <!-- Body -->
        <div class="form-body">

            <!-- {{-- Validation Errors --}} -->
            <!-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif -->

            {{-- Success Message --}}
            @if (session('success'))
            <div class="custom-success mt-3">
            ✓ {{ session('success') }}
           </div>
           @endif

            {{-- Form Content --}}
            @yield('content')

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function handleStorageChange(value) {
        if (value === 'google-drive') {
            window.location.href = "{{ route('storage.google-drive.form') }}";
        }else if(value==='dropbox'){
            window.location.href="{{route('storage.dropbox.form')}}";
        }else if(value==='AWS-S3 Bucket '){
            window.location.href="{{route('storage.aws.form')}}";
        } else if (value === 'zoho work drive') {
            window.location.href = "{{ route('storage.zoho.form') }}";
        }else if(value==='Microsoft one drive'){
            window.location.href="{{route('storage.microsoft-onedrive.form')}}";
        }else if(value==='SFTP Integration')
        {
            window.location.href="{{route('storage.sftp.form')}}";
        }else if (value === 'Microsoft share Point') {
    window.location.href = "{{ route('storage.microsoft-sharepoint.form') }}";
}
}
</script>
</body>
</html>