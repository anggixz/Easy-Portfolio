<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Portfolio Message</title>
    @php
        $accentColor = \App\Models\Setting::accentPalette()['500'];
    @endphp
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #09090b;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #f4f4f5;
        }
        .wrapper {
            width: 100%;
            background-color: #09090b;
            padding: 40px 15px;
            box-sizing: border-box;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background-color: #18181b;
            border: 1px solid #27272a;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            padding: 24px 28px;
            border-bottom: 1px solid #27272a;
            background-color: #141416;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: {{ $accentColor }};
            letter-spacing: -0.02em;
        }
        .header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #a1a1aa;
        }
        .content {
            padding: 28px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .meta-table td {
            padding: 8px 0;
            font-size: 13px;
            vertical-align: top;
        }
        .meta-label {
            color: #71717a;
            width: 110px;
            font-family: monospace;
            text-transform: uppercase;
            font-size: 11px;
        }
        .meta-val {
            color: #fafafa;
            font-weight: 500;
        }
        .meta-val a {
            color: {{ $accentColor }};
            text-decoration: none;
        }
        .message-box {
            background-color: #09090b;
            border: 1px solid #27272a;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 24px;
        }
        .message-box-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #71717a;
            font-family: monospace;
            margin-bottom: 8px;
        }
        .message-body {
            font-size: 14px;
            line-height: 1.6;
            color: #e4e4e7;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .action-button {
            display: inline-block;
            background-color: {{ $accentColor }};
            color: #09090b !important;
            font-weight: 600;
            font-size: 13px;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
        }
        .footer {
            padding: 18px 28px;
            border-top: 1px solid #27272a;
            background-color: #121214;
            font-size: 11px;
            color: #71717a;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>New Contact Transmission</h1>
                <p>A new inquiry was received from your portfolio contact form.</p>
            </div>
            <div class="content">
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">From:</td>
                        <td class="meta-val">{{ $inquiry->name }} &lt;<a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>&gt;</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Subject:</td>
                        <td class="meta-val">{{ $inquiry->subject }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Received:</td>
                        <td class="meta-val">{{ $inquiry->created_at?->format('d M Y, H:i') ?? date('d M Y, H:i') }} UTC</td>
                    </tr>
                    @if($inquiry->ip_address)
                    <tr>
                        <td class="meta-label">Sender IP:</td>
                        <td class="meta-val" style="font-family: monospace; font-size: 12px;">{{ $inquiry->ip_address }}</td>
                    </tr>
                    @endif
                </table>

                <div class="message-box">
                    <div class="message-box-title">Message Body</div>
                    <div class="message-body">{{ $inquiry->message }}</div>
                </div>

                <div style="text-align: left; padding-top: 6px;">
                    <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: ' . $inquiry->subject) }}" class="action-button">
                        Reply to {{ $inquiry->name }}
                    </a>
                </div>
            </div>
            <div class="footer">
                Saved & backed up in database (Inquiry #{{ $inquiry->id }}).
            </div>
        </div>
    </div>
</body>
</html>
