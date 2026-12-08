{{-- blade-formatter-disable --}}
@component('mail::message')
# {{ $salutaion ? $salutaion : "Hello" }} {{ $recipient}},

@if ($attachment != null)
    <img src="{{ $message->embed(asset('storage/'. $attachment)) }}">
@endif
{!! $body !!}

Thanks,<br>
{{ $settings->site_name }}
@endcomponent
{{-- blade-formatter-disable --}}
