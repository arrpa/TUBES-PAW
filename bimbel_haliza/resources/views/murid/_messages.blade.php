@if (session('success'))
    <div class="flash" role="status">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert" role="alert">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert" role="alert">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
