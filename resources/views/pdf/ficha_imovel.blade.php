<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica do Imóvel</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #334155;
            font-size: 12px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #1E3A8A;
            margin-bottom: 20px;
        }
        .header img {
            max-height: 60px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 20px;
            color: #0F172A;
            margin: 0;
            font-weight: 700;
        }
        .header p {
            font-size: 11px;
            color: #64748b;
            margin: 5px 0 0 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1E3A8A;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 10px;
        }
        .description-box {
            background-color: #F8FAFC;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 11px;
            color: #475569;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 8px 10px;
            vertical-align: top;
            border: 1px solid #e2e8f0;
            width: 50%;
        }
        .info-table .label {
            font-weight: 600;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-table .value {
            font-size: 12px;
            color: #0F172A;
        }
        .ad-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .ad-box h4 {
            font-size: 12px;
            color: #1E3A8A;
            margin: 0 0 8px 0;
            font-weight: 600;
        }
        .ad-box p {
            font-size: 11px;
            color: #334155;
            margin: 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
        }
        .badge {
            display: inline-block;
            background-color: #1E3A8A;
            color: #ffffff;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($logo_path && file_exists($logo_path))
            <img src="{{ $logo_path }}" alt="Logo">
        @endif
        <h1>Ficha Técnica do Imóvel</h1>
        <p>Gerada em {{ $generated_at }}</p>
    </div>

    <div class="section">
        <div class="section-title">Informações do Corretor</div>
        <table class="info-table">
            <tr>
                <td>
                    <div class="label">Nome</div>
                    <div class="value">{{ $user->name }}</div>
                </td>
                <td>
                    <div class="label">CRECI</div>
                    <div class="value">{{ $user->creci ?? 'Não informado' }}</div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="label">WhatsApp</div>
                    <div class="value">{{ $user->whatsapp ?? 'Não informado' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Descrição Original</div>
        <div class="description-box">
            {{ $property->raw_input }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">Anúncios Gerados pela IA</div>

        @if($property->portal_text)
        <div class="ad-box">
            <h4>📋 Para Portais (VivaReal, OLX, Zap)</h4>
            <p>{{ $property->portal_text }}</p>
        </div>
        @endif

        @if($property->instagram_text)
        <div class="ad-box">
            <h4>📸 Para Instagram</h4>
            <p>{{ $property->instagram_text }}</p>
        </div>
        @endif

        @if($property->whatsapp_text)
        <div class="ad-box">
            <h4>💬 Para WhatsApp</h4>
            <p>{{ $property->whatsapp_text }}</p>
        </div>
        @endif
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Copiloto Corretor - Gerado automaticamente por inteligência artificial</p>
        <p>Documento gerado em {{ $generated_at }}</p>
    </div>
</body>
</html>