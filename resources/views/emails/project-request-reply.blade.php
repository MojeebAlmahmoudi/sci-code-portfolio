<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرد على طلب المشروع | Reply to project request</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f5;
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px 25px;
        }
        .greeting {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .reply-box {
            background-color: #f8fafc;
            border-right: 4px solid #3b82f6;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 16px;
            white-space: pre-line;
        }
        .details-box {
            background-color: #f1f5f9;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 14px;
        }
        .details-item {
            margin-bottom: 8px;
        }
        .original-message {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 14px;
            color: #718096;
        }
        .original-title {
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 8px;
        }
        .footer {
            background-color: #f8fafc;
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #a0aec0;
            border-top: 1px solid #edf2f7;
        }
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sci Code | Mojeeb</h1>
        </div>
        <div class="content">
            <div class="greeting">مرحباً {{ $name }}،</div>
            <p>نشكرك على تقديم طلبك بخصوص مشروعك المقترح للشركة. إليك الرد وتفاصيل المناقشة الخاصة بنا:</p>
            
            <div class="reply-box">
                {{ $replyText }}
            </div>

            <div class="details-box">
                <div class="details-item"><strong>نوع المشروع:</strong> {{ $projectType }}</div>
                <div class="details-item"><strong>الميزانية المقترحة:</strong> {{ $budgetRange }}</div>
            </div>

            <div class="original-message">
                <div class="original-title">وصف المشروع المرسل:</div>
                <p>"{!! nl2br(e($originalDescription)) !!}"</p>
            </div>
        </div>
        <div class="footer">
            <p>هذا البريد تم إرساله تلقائياً من موقع <a href="{{ config('app.url') }}">{{ config('app.name') }}</a>.</p>
        </div>
    </div>
</body>
</html>
