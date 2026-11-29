@php($settings = app(\App\Services\SettingsService::class))
@php($logo = $settings->get('company.logo'))
<div class="float-start d-flex align-items-center">
    <img src="{{ $logo ? asset('storage/'.$logo) : asset('images/logo-sm.png') }}" class="me-2" alt="{{ __('logo') }}" height="24">
    <h4 class="mb-0 caption fw-semibold fs-18">{{ $settings->get('company.name', config('app.name')) }}</h4>
</div>
