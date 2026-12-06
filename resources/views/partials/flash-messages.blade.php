@if (session('success'))
    <div class="alert success" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert error" role="alert">
        <strong>Perubahan belum dapat disimpan.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
