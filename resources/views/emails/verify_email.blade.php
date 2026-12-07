@component('mail::message')
# {{ __('ui.verify_email_greeting', ['name' => $userName]) }}

{{ __('ui.verify_email_welcome') }}

{{ __('ui.verify_email_body') }}

@component('mail::button', ['url' => $verificationUrl])
{{ __('ui.verify_email_button') }}
@endcomponent

{{ __('ui.verify_email_expiry', ['minutes' => $expireMinutes]) }}

{{ __('ui.verify_email_ignore') }}

{{ __('ui.verify_email_regards') }},<br>
**{{ config('app.name', 'SorvaRent') }}**

@slot('subcopy')
{{ __('ui.verify_email_subcopy', ['button' => __('ui.verify_email_button')]) }}
<span class="break-all">[{{ $verificationUrl }}]({{ $verificationUrl }})</span>
@endslot
@endcomponent
