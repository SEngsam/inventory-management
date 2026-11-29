@php($settings = app(\App\Services\SettingsService::class))
<address>
    <strong>{{ $settings->get('company.legal_name') ?: $settings->get('company.name', config('app.name')) }}</strong><br>
    @if ($settings->get('company.address'))
        {{ $settings->get('company.address') }}<br>
    @endif
    @if ($settings->get('company.phone'))
        <bdi dir="ltr">{{ $settings->get('company.phone') }}</bdi><br>
    @endif
    @if ($settings->get('company.email'))
        {{ $settings->get('company.email') }}
    @endif
</address>
