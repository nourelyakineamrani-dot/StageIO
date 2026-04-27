<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Convention de Stage - StageIO</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', sans-serif;
            line-height: 1.5;
            color: #333;
            font-size: 12px;
        }
        .container {
            max-width: 100%;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #5a513d;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 {
            color: #5a513d;
            margin: 0;
            font-size: 26px;
            font-weight: bold;
        }
        .header h3 {
            color: #888;
            margin: 5px 0 0;
            font-size: 14px;
        }
        .ref-number {
            text-align: center;
            margin: 15px 0;
            padding: 8px;
            background: #f5f0e6;
            border-radius: 8px;
            font-size: 12px;
            color: #5a513d;
        }
        .title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin: 30px 0;
            color: #2c3e50;
            text-decoration: underline;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-weight: bold;
            font-size: 14px;
            border-right: 3px solid #5a513d;
            padding-right: 10px;
            margin-bottom: 12px;
            color: #5a513d;
            background: #fdfaf5;
            padding: 8px 10px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
            color: #555;
        }
        .info-value {
            flex: 1;
            color: #333;
        }
        .description-box {
            margin: 10px 0;
            padding: 12px;
            background: #f9f9f9;
            border-radius: 8px;
            border-right: 3px solid #c5a059;
            line-height: 1.6;
        }
        .signatures {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 8px;
            width: 100%;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .stamp {
            color: #c5a059;
            font-size: 10px;
            margin-top: 5px;
        }
        .watermark {
            position: fixed;
            bottom: 50px;
            right: 50px;
            opacity: 0.1;
            font-size: 60px;
            color: #5a513d;
            transform: rotate(-30deg);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>StageIO</h1>
            <h3>Plateforme de Gestion des Stages</h3>
        </div>
        
        <div class="ref-number">
            <strong>Référence:</strong> CONV-{{ $internship_id }}/{{ date('Y') }} | 
            <strong>Date:</strong> {{ $generated_date }}
        </div>
        
        <div class="title">
            Convention de Stage Professionnel
        </div>

        <!-- Article 1: Parties -->
        <div class="section">
            <div class="section-title">Article 1: Parties prenantes</div>
            <div class="info-row">
                <div class="info-label">L'étudiant stagiaire:</div>
                <div class="info-value"><strong>{{ $student_name }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $student_email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Téléphone:</div>
                <div class="info-value">{{ $student_phone }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Université:</div>
                <div class="info-value">{{ $student_university }} - {{ $student_speciality }} ({{ $student_level }})</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Article 2: Entreprise d'accueil</div>
            <div class="info-row">
                <div class="info-label">Nom de l'entreprise:</div>
                <div class="info-value"><strong>{{ $company_name }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Adresse:</div>
                <div class="info-value">{{ $company_location }}</div>
            </div>
        </div>

        <!-- Article 3: Stage -->
        <div class="section">
            <div class="section-title">Article 3: Description du stage</div>
            <div class="info-row">
                <div class="info-label">Intitulé du stage:</div>
                <div class="info-value">{{ $offer_title }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Type de stage:</div>
                <div class="info-value">{{ $internship_type }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Lieu:</div>
                <div class="info-value">{{ $wilaya }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Période:</div>
                <div class="info-value">Du <strong>{{ $start_date }}</strong> au <strong>{{ $end_date }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Description:</div>
                <div class="info-value">
                    <div class="description-box">
                        {{ $offer_description }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 4: Objectifs -->
        <div class="section">
            <div class="section-title">Article 4: Objectifs du stage</div>
            <ul style="margin: 5px 20px;">
                <li>Mettre en pratique les connaissances théoriques acquises à l'université</li>
                <li>Découvrir l'environnement professionnel et ses exigences</li>
                <li>Développer les compétences techniques et relationnelles</li>
                <li>Réaliser une mission spécifique confiée par l'entreprise</li>
            </ul>
        </div>

        <!-- Article 5: Obligations -->
        <div class="section">
            <div class="section-title">Article 5: Obligations des parties</div>
            <p><strong>L'étudiant s'engage à:</strong></p>
            <ul>
                <li>Respecter le règlement intérieur et les horaires de l'entreprise</li>
                <li>Effectuer les tâches confiées avec sérieux et professionnalisme</li>
                <li>Rendre compte régulièrement de son travail au tuteur</li>
            </ul>
            <p><strong>L'entreprise s'engage à:</strong></p>
            <ul>
                <li>Désigner un tuteur pour encadrer l'étudiant</li>
                <li>Fournir les moyens nécessaires à la réalisation du stage</li>
                <li>Délivrer une attestation de stage en fin de période</li>
            </ul>
        </div>

        <!-- Article 6: Signatures -->
        <div class="section">
            <div class="section-title">Article 6: Signatures</div>
            <div class="signatures">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div>Signature de l'étudiant</div>
                    <div class="stamp">Date: {{ $validation_date }}</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div>Signature de l'entreprise</div>
                    <div class="stamp">Cachet de l'entreprise</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div>Signature de l'université</div>
                    <div class="stamp">Cachet de l'université</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Fait en trois exemplaires originaux, le {{ $validation_date }}</p>
            <p>StageIO - Plateforme de Gestion des Stages Professionnels © {{ date('Y') }}</p>
        </div>
    </div>
</body>
</html>