<div style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6;">
    <h1 style="font-size: 20px; margin-bottom: 16px;">New private feedback for {{ $submission->business->name }}</h1>
    <p><strong>Rating:</strong> {{ $submission->rating }} / 5</p>
    <p><strong>QR source:</strong> {{ $submission->qrCode?->name ?? 'QR code' }}</p>
    <p><strong>Submitted:</strong> {{ $submission->created_at->format('Y-m-d H:i') }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $submission->message }}</p>

    @if ($submission->name)
        <p><strong>Name:</strong> {{ $submission->name }}</p>
    @endif

    @if ($submission->email)
        <p><strong>Email:</strong> {{ $submission->email }}</p>
    @endif

    @if ($submission->phone)
        <p><strong>Phone:</strong> {{ $submission->phone }}</p>
    @endif
</div>
