<?php
require_once __DIR__ . '/../database/db.php';

$docId = $_GET['id'] ?? null;
$docData = ['custom_name' => '', 'current_content' => []];

if ($docId) {
    $result = getDocument($docId);
    if ($result) {
        $docData['custom_name'] = $result['custom_name'];
        $docData['current_content'] = is_array($result['current_content']) ? $result['current_content'] : json_decode($result['current_content'], true);
    }
}

function field($placeholder) {
    global $docData;
    $val = $docData['current_content'][$placeholder] ?? $placeholder;
    return '<span class="highlight" contenteditable="true" data-placeholder="' . $placeholder . '">' . $val . '</span>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor - Termo de Quitação</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/editor.css">
</head>
<body class="editor-body">
    
    <!-- Topbar navigation -->
    <header class="header" style="padding: 20px 24px; margin-bottom: 0px; background: white; border-bottom: 1px solid #E2E8F0;">
        <div class="logo-icon" style="width: 40px; height: 40px; border-radius: 10px;">
            <svg fill="none" viewBox="0 0 24 24" stroke="white" class="icon-spark" style="width: 20px; height: 20px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
            </svg>
        </div>
        <div class="header-text">
            <h1 style="font-size: 20px;">Gerador de Contratos</h1>
        </div>
        <a href="../index.php" style="margin-left: auto; color: #64748B; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 4px;">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Voltar
        </a>
    </header>

    <div class="editor-container">
        
        <div class="editor-header">
            <div>
                <h1 class="editor-title">Termo de Quitação</h1>
                <p class="editor-subtitle">
                    <span class="yellow-dot"></span>
                    Preencha os campos destacados em amarelo
                </p>
            </div>
            <div class="editor-controls">
                <input type="text" class="contract-name-input" placeholder="Nome do contrato (ex: Contrato João Silva)" value="<?= htmlspecialchars($docData['custom_name']) ?>">
                <button class="btn btn-secondary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    PDF
                </button>
                <button class="btn btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Salvar
                </button>
            </div>
        </div>

        <div class="document-paper">
            <h2 style="text-align: center; margin-bottom: 40px;">TERMO DE QUITAÇÃO</h2>
            
            <p>MGI – MINAS GERAIS PARTICIPAÇÕES S.A., pessoa jurídica integrante da Administração Pública Indireta do Estado de Minas Gerais, nos termos do artigo 14, § 1°, inciso V, da Constituição do Estado de Minas Gerais, vinculada à Secretaria de Estado de Desenvolvimento Econômico de Minas Gerais, nos termos do disposto no artigo 23, parágrafo único, inciso II, alínea "k", da Lei Estadual nº 24.313 de 28/04/2023, neste ato e na forma do Estatuto Social, representada pelos Diretores ao final identificados, estabelecida na Rodovia Papa João Paulo II n.º 4001 - Prédio Gerais - 4º andar – bairro Serra Verde – Cidade Administrativa do Estado de Minas Gerais, Belo Horizonte/MG, inscrita no CNPJ sob n.º 19.296.342/0001-29 declara, para os devidos fins, ter recebido de <?= field('QUALIFICAÇÃO DO ADQUIRENTE') ?>, todos os pagamentos pactuados no instrumento particular de <?= field('TIPO DE CONTRATO/DATA') ?>, relativo ao imóvel <?= field('DESCRIÇÃO DO IMÓVEL') ?>, não lhe restando nenhuma obrigação decorrente do valor de compra e venda dos bens ajustado, de modo que a MGI lhe concede plena, geral, integral, irrestrita e irrevogável quitação quanto aos pagamentos do preço do imóvel referido no instrumento.</p>

            <p style="margin-top: 24px;">Nesse ato, os devedores estão cientes que deverão:</p>

            <p>a) no prazo de 30 (trinta) dias requerer, junto à Prefeitura Municipal, a mudança de titularidade do imóvel caso ainda não tenha realizado;</p>

            <p>b) providenciar a transferência de propriedade junto ao cartório de imóveis respectivo, no prazo de 60 (sessenta) dias e, para fins de transferência da propriedade, estar(em) adimplente(s) com todos os tributos e encargos existentes sobre o imóvel (IPTU, taxas de limpeza urbana, condomínios), e outros possivelmente incidentes sobre bem.</p>

            <p style="text-align: center; margin-top: 60px; margin-bottom: 60px;"><?= field('DATA') ?></p>

            <div style="display: flex; justify-content: space-between; margin-top: 60px;">
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;">Weverton Villas Boas de Castro</p>
                    <p style="margin: 5px 0 0 0;">Diretor Presidente</p>
                </div>
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;">Danielle Cristine de Faria</p>
                    <p style="margin: 5px 0 0 0;">Diretora de Negócios</p>
                </div>
            </div>

        </div>
    </div>
    <script>window.contractType = 'termo_quitacao';</script>
    <script src="../assets/js/editor.js"></script>
</body>
</html>
