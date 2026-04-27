<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>شهادة إتمام تدريب - StageIO</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #fff;
        }
        .certificate {
            border: 15px double #c5a059;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            color: #5a513d;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #888;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .certificate-title {
            font-size: 32px;
            font-weight: bold;
            color: #c5a059;
            margin: 30px 0;
        }
        .content {
            font-size: 18px;
            line-height: 2;
            margin: 30px 0;
        }
        .student-name {
            font-size: 24px;
            font-weight: bold;
            color: #5a513d;
            margin: 20px 0;
        }
        .company-name {
            font-weight: bold;
            color: #5a513d;
        }
        .internship-title {
            font-weight: bold;
            color: #c5a059;
        }
        .dates {
            margin: 30px 0;
            color: #666;
        }
        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-top: 40px;
            padding-top: 8px;
        }
        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #aaa;
        }
        .stamp {
            color: #c5a059;
            font-size: 12px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <h1>StageIO</h1>
            <div class="subtitle">منصة إدارة التدريب المهني</div>
        </div>

        <div class="certificate-title">
            شهادة إتمام تدريب
        </div>

        <div class="content">
            <p>تشهد إدارة منصة StageIO بأن</p>
            
            <div class="student-name">
                {{ $student_name }}
            </div>
            
            <p>قد أتم بنجاح فترة تدريب في</p>
            
            <div class="company-name">
                {{ $company_name }}
            </div>
            
            <p>حيث عمل على مشروع</p>
            
            <div class="internship-title">
                "{{ $offer_title }}"
            </div>
            
            <p>وذلك خلال الفترة من</p>
            
            <div class="dates">
                {{ $start_date }} <strong>إلى</strong> {{ $end_date }}
            </div>
        </div>

        <div class="signature">
            <div>
                <div class="signature-line"></div>
                <div>توقيع المشرف</div>
            </div>
            <div>
                <div class="signature-line"></div>
                <div>توقيع مسؤول التدريب</div>
            </div>
            <div>
                <div class="signature-line"></div>
                <div>ختم الإدارة</div>
                <div class="stamp">StageIO</div>
            </div>
        </div>

        <div class="footer">
            <p>تم الإصدار بتاريخ: {{ $generated_date }}</p>
            <p>رقم الشهادة: CERT-{{ $internship_id }}-{{ date('Y') }}</p>
        </div>
    </div>
</body>
</html>