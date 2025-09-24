<p>Dear {{ $user->name }},</p>

<p>Your meeting request for the property <strong>{{ $property->title }}</strong> has been confirmed by the agent.</p>

<p><strong>Meeting Details:</strong></p>
<ul>
    <li><strong>Property:</strong> <a href="{{ url('properties/' . $property->slug . '/' . $property->id) }}">{{ $property->title }}</a></li>
    <li><strong>Agent:</strong> {{ $agent->name }} ({{ $agent->email }})</li>
    <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('M d, Y') }}</li>
    <li><strong>Time:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</li>
</ul>

<p>The agent will be in touch with you shortly. If you have any questions, please contact the agent directly.</p>

<p>Thank you,</p>
<p>{{ getcong('site_name') }} Team</p>
