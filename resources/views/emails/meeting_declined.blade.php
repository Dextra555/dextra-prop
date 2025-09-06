<p>Dear {{ $user->name }},</p>

<p>Your meeting request for the property <strong>{{ $property->title }}</strong> has been declined by the agent.</p>

<p><strong>Meeting Details:</strong></p>
<ul>
    <li><strong>Property:</strong> <a href="{{ url('properties/' . $property->slug . '/' . $property->id) }}">{{ $property->title }}</a></li>
    <li><strong>Agent:</strong> {{ $agent->name }} ({{ $agent->email }})</li>
    <li><strong>Requested Date:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('M d, Y') }}</li>
    <li><strong>Requested Time:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</li>
    <li><strong>Reason for Decline:</strong> {{ $reason }}</li>
</ul>

<p>Please contact the agent if you wish to reschedule or discuss further.</p>

<p>Thank you,</p>
<p>{{ getcong('site_name') }} Team</p>
