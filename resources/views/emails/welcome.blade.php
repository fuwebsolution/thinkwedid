<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <!-- Email Container -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f8fafc;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <!-- Main Email Content -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); padding: 40px 40px 30px; text-align: center; border-radius: 12px 12px 0 0;">
                            <!-- Logo/Brand -->
                            <div style="margin: 0 auto 20px;">
                                <img src="{{ asset('assets/images/fav.png') }}" alt="Logo" width="80" height="80" style="border-radius: 50%; display: block; margin: 0 auto;">
                            </div>
                            
                            <h1 style="color: #ffffff; font-size: 28px; font-weight: 700; margin: 0; line-height: 1.2;">
                                Welcome Back!
                            </h1>
                            <p style="color: rgba(255, 255, 255, 0.9); font-size: 16px; margin: 8px 0 0; line-height: 1.5;">
                                We're excited to see you again
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 40px;">
                            <!-- Greeting -->
                            <div style="text-align: center; margin-bottom: 32px;">
                                <h2 style="color: #1f2937; font-size: 24px; font-weight: 600; margin: 0 0 12px; line-height: 1.3;">
                                    Hello {{ $user->name }},
                                </h2>
                                <p style="color: #6b7280; font-size: 16px; margin: 0; line-height: 1.6;">
                                    Welcome back to our platform! We're thrilled to have you return.
                                </p>
                            </div>
                            
                            <!-- Welcome Message -->
                            <div style="background-color: #f8fafc; border-radius: 8px; padding: 24px; margin-bottom: 32px; border-left: 4px solid #6366f1;">
                                <p style="color: #374151; font-size: 16px; margin: 0 0 16px; line-height: 1.6;">
                                    🎉 <strong>Great to see you again!</strong> Your account is active and ready to go.
                                </p>
                                <p style="color: #6b7280; font-size: 14px; margin: 0; line-height: 1.5;">
                                    Continue where you left off and explore all the new features we've added since your last visit.
                                </p>
                            </div>
                            
                           <!-- CTA Button -->
                            @php $role = $user->role_id; @endphp
                            <div style="text-align: center; margin-bottom: 32px;">
                                @if($role == 1)
                                    <a href="{{ route('user.dashboard') }}" style="display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.3);">
                                        Go to Dashboard
                                    </a>
                                @elseif($role == 2)
                                    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.3);">
                                        Go to Dashboard
                                    </a>
                                @elseif($role == 3)
                                    <a href="{{ route('developer.dashboard') }}" style="display: inline-block; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.3);">
                                        Go to Dashboard
                                    </a>
                                @endif
                            </div>

                            
                            <!-- Features/Benefits -->
                            <div style="border-top: 1px solid #e5e7eb; padding-top: 32px;">
                                <h3 style="color: #1f2937; font-size: 18px; font-weight: 600; margin: 0 0 20px; text-align: center;">
                                    What's New
                                </h3>
                                
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                    <tr>
                                        <td width="50%" style="padding-right: 16px; vertical-align: top;">
                                            <div style="text-align: center; padding: 16px;">
                                                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 12px; margin: 0 auto 12px; display: flex; align-items: center; justify-content: center;">
                                                    <div style="width: 24px; height: 24px; background-color: #ffffff; border-radius: 4px;"></div>
                                                </div>
                                                <h4 style="color: #1f2937; font-size: 14px; font-weight: 600; margin: 0 0 8px;">Enhanced Security</h4>
                                                <p style="color: #6b7280; font-size: 12px; margin: 0; line-height: 1.4;">Advanced protection for your account</p>
                                            </div>
                                        </td>
                                        <td width="50%" style="padding-left: 16px; vertical-align: top;">
                                            <div style="text-align: center; padding: 16px;">
                                                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 12px; margin: 0 auto 12px; display: flex; align-items: center; justify-content: center;">
                                                    <div style="width: 24px; height: 24px; background-color: #ffffff; border-radius: 4px;"></div>
                                                </div>
                                                <h4 style="color: #1f2937; font-size: 14px; font-weight: 600; margin: 0 0 8px;">New Features</h4>
                                                <p style="color: #6b7280; font-size: 12px; margin: 0; line-height: 1.4;">Exciting updates and improvements</p>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 32px 40px; text-align: center; border-radius: 0 0 12px 12px; border-top: 1px solid #e5e7eb;">
                            <p style="color: #6b7280; font-size: 14px; margin: 0 0 16px; line-height: 1.5;">
                                Need help? Contact our support team anytime.
                            </p>
                            
                            <!-- Social Links -->
                            <div style="margin-bottom: 20px;">
                                <a href="#" style="display: inline-block; margin: 0 8px; text-decoration: none;">
                                    <div style="width: 36px; height: 36px; background-color: #6366f1; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                        <div style="width: 16px; height: 16px; background-color: #ffffff; border-radius: 2px;"></div>
                                    </div>
                                </a>
                                <a href="#" style="display: inline-block; margin: 0 8px; text-decoration: none;">
                                    <div style="width: 36px; height: 36px; background-color: #6366f1; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                        <div style="width: 16px; height: 16px; background-color: #ffffff; border-radius: 2px;"></div>
                                    </div>
                                </a>
                                <a href="#" style="display: inline-block; margin: 0 8px; text-decoration: none;">
                                    <div style="width: 36px; height: 36px; background-color: #6366f1; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                                        <div style="width: 16px; height: 16px; background-color: #ffffff; border-radius: 2px;"></div>
                                    </div>
                                </a>
                            </div>
                            
                            <p style="color: #9ca3af; font-size: 12px; margin: 0; line-height: 1.4;">
                                © 2024 Your Company Name. All rights reserved.<br>
                                123 Business Street, City, State 12345
                            </p>
                            
                            <p style="color: #9ca3af; font-size: 11px; margin: 16px 0 0; line-height: 1.4;">
                                <a href="#" style="color: #6366f1; text-decoration: none;">Unsubscribe</a> | 
                                <a href="#" style="color: #6366f1; text-decoration: none;">Privacy Policy</a> | 
                                <a href="#" style="color: #6366f1; text-decoration: none;">Terms of Service</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
