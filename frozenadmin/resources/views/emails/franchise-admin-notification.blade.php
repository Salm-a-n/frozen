<!DOCTYPE html>
<html>
<head>
    <title>New Franchise Application</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #e0e0e0;
            border-top: none;
        }
        .info-box {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .info-row {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            width: 140px;
            display: inline-block;
        }
        .info-value {
            color: #333;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }
        .button:hover {
            background: #5a67d8;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 12px;
            color: #999;
        }
        .badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 New Franchise Application!</h1>
            <p style="margin: 10px 0 0; opacity: 0.9;">A new application has been submitted</p>
        </div>
        
        <div class="content">
            <h2 style="margin-top: 0;">Hello Admin,</h2>
            <p>A new franchise application has been received. Here are the details:</p>
            
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Application ID:</span>
                    <span class="info-value">#{{ $franchise->id }}</span>
                </div>
               
                <div class="info-row">
                    <span class="info-label">Submitted:</span>
                    <span class="info-value">{{ $franchise->created_at->format('F j, Y g:i A') }}</span>
                </div>
            </div>
            
            <h3>📋 Applicant Information</h3>
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $franchise->full_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $franchise->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $franchise->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Location:</span>
                    <span class="info-value">{{ $franchise->city }}, {{ $franchise->country }}</span>
                </div>
            </div>
            
            <h3>💰 Investment Details</h3>
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Has Capital:</span>
                    <span class="info-value">{{ $franchise->has_capital }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Budget:</span>
                    <span class="info-value">{{ $franchise->budget }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ownership Type:</span>
                    <span class="info-value">{{ $franchise->ownership_type }}</span>
                </div>
            </div>
            
            <h3>📍 Location Preference</h3>
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Preferred Location:</span>
                    <span class="info-value">{{ $franchise->preferred_location }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Has Location:</span>
                    <span class="info-value">{{ $franchise->has_location }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Store Size:</span>
                    <span class="info-value">{{ $franchise->store_size }}</span>
                </div>
                @if($franchise->location_description)
                <div class="info-row">
                    <span class="info-label">Location Details:</span>
                    <span class="info-value">{{ $franchise->location_description }}</span>
                </div>
                @endif
            </div>
            
            <h3>💼 Experience & Goals</h3>
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Has Experience:</span>
                    <span class="info-value">{{ $franchise->has_experience }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Owned Business:</span>
                    <span class="info-value">{{ $franchise->owned_business }}</span>
                </div>
                @if($franchise->experience_description)
                <div class="info-row">
                    <span class="info-label">Experience Details:</span>
                    <span class="info-value">{{ $franchise->experience_description }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Reason:</span>
                    <span class="info-value">{{ $franchise->reason }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Timeline:</span>
                    <span class="info-value">{{ $franchise->timeline }}</span>
                </div>
            </div>
            
            @if($franchise->comments)
            <h3>💬 Additional Comments</h3>
            <div class="info-box">
                <p style="margin: 0;">{{ $franchise->comments }}</p>
            </div>
            @endif
            
            <div style="text-align: center;">
                <a href="{{ url('/single-franchise/' . $franchise->id) }}" class="button">
                    View Full Application →
                </a>
            </div>
            
            <div class="footer">
                <p>This is an automated notification from your Franchise Management System.</p>
                <p>&copy; {{ date('Y') }} Your Company Name. All rights reserved.</p>
                <p>You can view all applications at: <a href="{{ url('/view-franchise') }}">{{ url('/view-franchise') }}</a></p>
            </div>
        </div>
    </div>
</body>
</html>