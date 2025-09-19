<p>Dear {{ $agent->name }},</p>

<p>A new meeting has been requested for your property: <strong>{{ $property->title }}</strong>.</p>

<p><strong>Meeting Details:</strong></p>
<ul>
    <li><strong>Property:</strong> <a href="{{ url('properties/' . $property->slug . '/' . $property->id) }}">{{ $property->title }}</a></li>
    <li><strong>Requested By:</strong> {{ $user->name }} ({{ $user->email }})</li>
    <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('M d, Y') }}</li>
    <li><strong>Time:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</li>
    <li><strong>Message:</strong> {{ $meeting->message }}</li>
</ul>

<p>Please log in to your dashboard to confirm or decline this meeting request:</p>
<p><a href="{{ url('meetings/' . $meeting->id . '/confirm') }}">Confirm Meeting</a> | <a href="{{ url('meetings/' . $meeting->id . '/decline') }}">Decline Meeting</a></p>

<p>Thank you,</p>
<p>{{ getcong('site_name') }} Team</p>
