<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Received: Open Access Data Request</title>
</head>

 <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }
        .content {
            padding-top: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #888;
            font-size: 12px;
        }
    </style>

<body style="font-family: Arial, sans-serif; color: #333;">
    
    <div class="content">
        <h2 style="margin-bottom: 10px; font-size: 16px;" >
            Dear {{ $data->name }}</h2>
        <p style=" font-size: 16px; color: #333;">
            We have received your request for Open Access Data.
Our team will review it and revert to you in 3-5 business days.
We appreciate your interest and engagement with our work.
        </p>
          <p style="font-size: 16px; color: #333;">Warm Regards <br>
         <span style="font-size: 16px; color: #333;"> Team CEEP</span>
          </p>
        
    </div>
    
    <!--<h2>Thank You for your submission, {{ $data->name }}!</h2>-->
    <!--<p>We’ve received your request and will get back to you shortly.</p>-->
    <!--<p>If you have any questions, feel free to reply to this email.</p>-->
    <!--<p>Regards,<br>{{ env('APP_NAME') }}</p>-->
    
     <hr style="margin-top: 40px;">

    <footer style="font-size: 14px; color: #555; margin-top: 20px;">
        <table cellpadding="5" cellspacing="0" style="width: 100%; max-width: 600px;">
            <tr>
                <td style="vertical-align: top; width: 100px;">
                    <img src="{{ asset('front/assets/images/CEEP-logo_mail.png')}}" alt="CEEP Logo" style="max-width: 100px;">
                </td>
                <td style="vertical-align: top;">
                    <strong style="color: #000 !important;">CEEP Team</strong>
                    <br>
                    <a href="{{ route('home') }}" style="color: #000 !important; text-decoration: none !important;">Centre for Energy, Environment & People</a><br>
                   2nd Floor, Plot 15, Usha Colony Calgary Road, Malviya Nagar, Jaipur 302017
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 10px;">
                    <hr style="border: none; border-top: 1px solid #ccc;">
                    <p style="font-style: italic; color: #000; margin: 0;">
                        &copy; {{ now()->year }} <a href="https://www.ceep.co.in" style="text-decoration: underline; color: #000;">
                             {{ env('APP_NAME') }}
                        </a>
                        . All rights reserved.
                    </p>
                </td>
            </tr>
        </table>
    </footer>
    
</body>
</html>