@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }} role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ $status }}
    </div>
@endif
