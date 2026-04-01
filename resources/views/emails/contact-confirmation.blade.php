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
        .message-box {
            background: #f0fdf4;
            padding: 20px;
            border-left: 4px solid #10b981;
            border-radius: 4px;
            margin: 20px 0;
        }
        .summary-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .contact-info {
            background: #eff6ff;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .contact-info h3 {
            margin-top: 0;
            color: #2563eb;
        }
        .phone-list {
            list-style: none;
            padding: 0;
        }
        .phone-list li {
            padding: 5px 0;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✅ Thank You for Contacting MyShop!</h2>
        </div>
        
        <div class="content">
            <p style="margin-top: 0;">Hi <strong>{{ $data['name'] }}</strong>,</p>
            
            <div class="message-box">
                <p style="margin: 0;">
                    <strong>✓ Message Received!</strong><br>
                    Thank you for getting in touch with us. We have received your inquiry regarding 
                    <strong>{{ $data['subject'] }}</strong>.
                </p>
            </div>
            
            <p>Our team will carefully review your message and get back to you within <strong>24 hours</strong> during business days.</p>
            
            <div class="summary-box">
                <h3 style="margin-top: 0; color: #1f2937;">Your Message Summary:</h3>
                <p style="margin-bottom: 5px;"><strong>Subject:</strong> {{ $data['subject'] }}</p>
                <p style="margin: 10px 0;"><strong>Your Message:</strong></p>
                <p style="background: white; padding: 15px; border-left: 3px solid #2563eb; margin: 0;">
                    {{ $data['message'] }}
                </p>
            </div>
            
            <div class="contact-info">
                <h3>Need Immediate Assistance?</h3>
                <p>If your inquiry is urgent, feel free to call us:</p>
                <ul class="phone-list">
                    <li>📞 <a href="tel:0265282847" style="color: #2563eb; text-decoration: none;">0265 282 847</a></li>
                    <li>📞 <a href="tel:0538192536" style="color: #2563eb; text-decoration: none;">0538 192 536</a></li>
                </ul>
                <p style="margin-bottom: 0;">
                    <strong>Business Hours:</strong><br>
                    Monday - Saturday: 8:00 AM - 8:00 PM<br>
                    Sunday: 10:00 AM - 6:00 PM
                </p>
            </div>
            
            <p style="text-align: center;">
                <a href="{{ url('/') }}" class="button">Continue Shopping</a>
            </p>
            
            <p style="margin-bottom: 0;">
                Best regards,<br>
                <strong>The MyShop Team</strong>
            </p>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">
                This is an automated confirmation email.<br>
                Please do not reply to this email. For inquiries, use the contact numbers above.
            </p>
            <p style="margin: 10px 0 0 0;">
                © {{ date('Y') }} MyShop. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
