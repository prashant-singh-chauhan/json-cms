<!doctype html>
<html>
<body style="font-family: Arial, sans-serif; color: #22304A; line-height: 1.5;">
    <h2 style="color: #0B1F3A;">New website inquiry</h2>

    <table cellpadding="4" style="font-size: 14px;">
        <tr><td><strong>Name</strong></td><td>{{ $inquiry->name }}</td></tr>
        <tr><td><strong>Email</strong></td><td>{{ $inquiry->email }}</td></tr>
        @if ($inquiry->phone)<tr><td><strong>Phone</strong></td><td>{{ $inquiry->phone }}</td></tr>@endif
        @if ($inquiry->company)<tr><td><strong>Company</strong></td><td>{{ $inquiry->company }}</td></tr>@endif
        @if ($inquiry->budget)<tr><td><strong>Budget</strong></td><td>{{ $inquiry->budget }}</td></tr>@endif
        @if ($inquiry->timeline)<tr><td><strong>Timeline</strong></td><td>{{ $inquiry->timeline }}</td></tr>@endif
        @if (! empty($inquiry->services))<tr><td><strong>Services</strong></td><td>{{ implode(', ', $inquiry->services) }}</td></tr>@endif
    </table>

    @if ($inquiry->message)
        <p><strong>Message</strong></p>
        <p style="white-space: pre-line;">{{ $inquiry->message }}</p>
    @endif

    <hr>
    <p style="font-size: 12px; color: #6b7280;">
        Source page: {{ $inquiry->source_page ?? 'n/a' }} · Received {{ $inquiry->created_at->format('M j, Y g:i A') }}
    </p>
</body>
</html>
