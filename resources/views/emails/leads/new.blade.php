<x-@component('mail::message')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
{{ config('app.name') }}
@endcomponent
@endslot

# New Lead Notification

Hello,

A new lead has been generated for your property: **{{ $lead['property_title'] ?? 'Your Property' }}**

## Lead Details

@component('mail::panel')
- **Name**: {{ $lead['lead_name'] ?? 'Not provided' }}
- **Phone**: [{{ $lead['lead_phone'] ?? 'N/A' }}](tel:{{ $lead['lead_phone'] ?? '' }})
- **Email**: {{ $lead['lead_email'] ?? 'Not provided' }}
- **Action**: {{ $actionText }}
- **Time**: {{ $lead['timestamp'] ?? now()->toDateTimeString() }}
@endcomponent

## Quick Actions

@component('mail::button', ['url' => 'tel:' . ($lead['lead_phone'] ?? ''), 'color' => 'success'])
Call Now
@endcomponent

@if(isset($lead['lead_email']))
@component('mail::button', ['url' => 'mailto:' . $lead['lead_email'], 'color' => 'primary'])
Email Lead
@endcomponent
@endif

@if(isset($lead['property_id']))
@component('mail::button', ['url' => url('/property/' . $lead['property_id']), 'color' => 'default'])
View Property
@endcomponent
@endif

Thanks,<br>
{{ config('app.name') }} Team

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.

[Privacy Policy]({{ url('/privacy-policy') }}) | [Unsubscribe]({{ url('/unsubscribe') }}?email='.urlencode($lead['email'] ?? ''))
@endcomponent
@endslot
@endcomponent

<style>
    .button-success {
        background-color: #28a745 !important;
    }
    .button-default {
        background-color: #6c757d !important;
    }
</style>
