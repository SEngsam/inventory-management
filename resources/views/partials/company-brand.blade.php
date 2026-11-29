@php($settings = app(\App\Services\SettingsService::class))
@php($logo = $settings->get('company.logo'))
@php($name = $settings->get('company.name'))
<div class="float-start d-flex align-items-center">
    @if ($logo || $name)
        <img src="{{ $logo ? asset('storage/'.$logo) : asset('images/brand/icon.png') }}" class="me-2" alt="{{ __('logo') }}" height="28">
        <h4 class="mb-0 caption fw-semibold fs-18">{{ $name ?? config('app.name') }}</h4>
    @else
        <img src="{{ asset('images/brand/logo.png') }}" alt="{{ config('app.name') }}" height="32">
    @endif
</div>
