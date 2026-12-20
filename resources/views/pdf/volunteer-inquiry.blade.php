<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Volunteer Registration - {{ $inquiry->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #17324d; font-size: 12px; }
        header { border-bottom: 3px solid #003f88; padding-bottom: 12px; margin-bottom: 20px; }
        h1 { color: #003f88; margin: 0 0 4px; font-size: 20px; }
        h2 { color: #003f88; font-size: 15px; margin: 22px 0 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #d8e2ed; text-align: left; vertical-align: top; }
        th { width: 28%; background: #f1f6fc; }
        .documents { width: 100%; }
        .document { display: inline-block; width: 48%; vertical-align: top; margin-bottom: 14px; }
        .document img { display: block; max-width: 100%; max-height: 260px; margin-top: 6px; }
        .photo img { max-height: 220px; }
        .muted { color: #61758a; }
    </style>
</head>
<body>
    <header>
        <h1>SUVABANI FOUNDATION</h1>
        <div>Volunteer registration details</div>
    </header>

    <table>
        <tr><th>Name</th><td>{{ $inquiry->name }}</td></tr>
        <tr><th>Mobile number</th><td>{{ $inquiry->mobile_no }}</td></tr>
        <tr><th>Alternate mobile number</th><td>{{ $inquiry->alt_mobile_no }}</td></tr>
        <tr><th>Email</th><td>{{ $inquiry->email }}</td></tr>
        <tr><th>Address</th><td>{{ $inquiry->address }}</td></tr>
        <tr><th>PIN code</th><td>{{ $inquiry->pin_code }}</td></tr>
        <tr><th>Registration date</th><td>{{ $inquiry->created_at?->format('d M Y, h:i A') }}</td></tr>
    </table>

    <h2>Submitted documents</h2>
    <div class="documents">
        <div class="document">
            <strong>Aadhaar card — front</strong>
            @if($aadharFront)<img src="{{ $aadharFront }}" alt="Aadhaar front side">@else<p class="muted">Image unavailable.</p>@endif
        </div>
        <div class="document">
            <strong>Aadhaar card — back</strong>
            @if($aadharBack)<img src="{{ $aadharBack }}" alt="Aadhaar back side">@else<p class="muted">Image unavailable.</p>@endif
        </div>
        <div class="document">
            <strong>Profile photograph</strong>
            @if($profilePhoto)<img src="{{ $profilePhoto }}" alt="Volunteer profile photograph">@else<p class="muted">Image unavailable.</p>@endif
        </div>
        <div class="document">
            <strong>PAN card</strong>
            @if($panImage)<img src="{{ $panImage }}" alt="PAN card">@else<p class="muted">Download the PAN document from the admin panel if it is a PDF.</p>@endif
        </div>
    </div>
</body>
</html>
