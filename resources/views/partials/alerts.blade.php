{{-- Flash messages and validation errors, shared by the admin dashboard and the sign-in page. --}}
@if(session('success'))
    <div class="flex items-center gap-3 rounded-lg border border-seal/30 bg-seal-wash p-4 text-seal" role="status">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="flex items-center gap-3 rounded-lg border border-alert/30 bg-alert-wash p-4 text-alert" role="alert">
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="flex items-start gap-3 rounded-lg border border-alert/30 bg-alert-wash p-4 text-alert" role="alert">
        <i class="fa-solid fa-triangle-exclamation mt-1" aria-hidden="true"></i>
        <span>{{ implode(' ', $errors->all()) }}</span>
    </div>
@endif
