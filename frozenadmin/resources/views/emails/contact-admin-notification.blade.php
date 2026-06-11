<!DOCTYPE html>
<html>
<head>
    <title>New Contact Message</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; }
        .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #667eea; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-main { background: #28a745; color: white; }
        .badge-footer { background: #ffc107; color: #333; }
        .button { background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📬 New Contact Message</h2>
        </div>
        
        <div class="content">
            <div class="info-box">
                <p><strong>📝 Form Type:</strong> 
                    @if($type == 'main')
                        <span class="badge badge-main">Main Contact Form</span>
                    @else
                        <span class="badge badge-footer">Footer Contact Form</span>
                    @endif
                </p>
                <p><strong>👤 Name:</strong> {{ $data['full_name'] }}</p>
                
                @if(isset($data['email']))
                <p><strong>📧 Email:</strong> {{ $data['email'] }}</p>
                @endif
                
                <p><strong>📞 Phone:</strong> {{ $data['phone'] }}</p>
                
                @if(isset($data['subject']))
                <p><strong>📌 Subject:</strong> {{ $data['subject'] }}</p>
                @endif
                
                <p><strong>💬 Message:</strong></p>
                <p style="background: #f0f0f0; padding: 10px; border-radius: 5px;">{{ $data['message'] }}</p>
                
                <p><strong>🕐 Submitted:</strong> {{ now()->format('F j, Y g:i A') }}</p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ url('/view-contact') }}" class="button">
                    View All Messages →
                </a>
            </div>
        </div>
    </div>
</body>
</html>