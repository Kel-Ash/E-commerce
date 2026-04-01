<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .field {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }
        .field:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #2563eb;
            display: block;
            margin-bottom: 5px;
        }
        .value {
            color: #1f2937;
        }
        .message-box {
            background: #f9fafb;
            padding: 20px;
            border-left: 4px solid #2563eb;
            border-radius: 4px;
            margin-top: 10px;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 New Contact Form Submission</h2>
        </div>
        
        <div class="content">
            <div class="field">
                <span class="label">From:</span>
                <span class="value">{{ $data['name'] }}</span>
            </div>
            
            <div class="field">
                <span class="label">Email:</span>
                <span class="value">
                    <a href="mailto:{{ $data['email'] }}" style="color: #2563eb; text-decoration: none;">
                        {{ $data['email'] }}
                    </a>
                </span>
            </div>
            
            @if(!empty($data['phone']))
            <div class="field">
                <span class="label">Phone:</span>
                <span class="value">
                    <a href="tel:{{ $data['phone'] }}" style="color: #2563eb; text-decoration: none;">
                        {{ $data['phone'] }}
                    </a>
                </span>
            </div>
            @endif
            
            <div class="field">
                <span class="label">Subject:</span>
                <span class="value">
                    <span class="badge">{{ $data['subject'] }}</span>
                </span>
            </div>
            
            <div class="field">
                <span class="label">Message:</span>
                <div class="message-box">
                    {{ $data['message'] }}
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">
                Submitted from MyShop Contact Form<br>
                {{ now()->format('F j, Y \a\t g:i A') }}
            </p>
            <p style="margin: 10px 0 0 0;">
                Click "Reply" to respond directly to {{ $data['name'] }}
            </p>
        </div>
    </div>
</body>
</html>
