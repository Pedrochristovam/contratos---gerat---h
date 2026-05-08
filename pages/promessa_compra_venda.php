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
    <title>Editor - Promessa de Compra e Venda</title>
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
                <h1 class="editor-title">Promessa de Compra e Venda</h1>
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
            <h2 style="text-align: center; margin-bottom: 40px;">CONTRATO DE PROMESSA DE COMPRA E VENDA</h2>
            
            <p>Por este instrumento particular, na forma do art. 89 da Lei nº 14.133, de 1º de abril de 2021, de um lado o <?= field('PROPRIETÁRIO DO IMÓVEL') ?>, doravante denominado PROMITENTE VENDEDOR, por meio da MGI - MINAS GERAIS PARTICIPAÇÕES S.A., pessoa jurídica de direito privado, vinculada à Secretaria de Estado de Desenvolvimento Econômico de Minas Gerais, nos termos do disposto no artigo 23, parágrafo único, inciso II, alínea "k", da Lei Estadual nº 24.313 de 28/04/2023 e integrante da Administração Pública Indireta, como previsto nas disposições contidas no artigo 14, § 1º, inciso V da Constituição do Estado de Minas Gerais, inscrita no CNPJ nº 19.296.342/0001-29, neste ato representada por seus Diretores infra-assinados, no uso de suas atribuições que lhes foram conferidas pelo <?= field('CONTRATO DE AUTORIZAÇÃO DA VENDA') ?>, e de outro lado o <?= field('QUALIFICAÇÃO DO PROMITENTE COMPRADOR') ?>, doravante denominado PROMITENTE COMPRADOR, têm entre si justo e contratado o presente Contrato de Promessa de Compra e Venda, mediante as cláusulas e condições seguintes:</p>

            <h3>CLÁUSULA PRIMEIRA – DO OBJETO</h3>
            <p>O PROMITENTE VENDEDOR é senhor e legítimo possuidor do imóvel situado na <?= field('LOCALIZAÇÃO E DESCRIÇÃO DO IMÓVEL') ?>, doravante denominado IMÓVEL.</p>

            <p><strong>Parágrafo Único</strong> – O IMÓVEL será entregue no estado de conservação em que se encontra, o qual é de pleno conhecimento do PROMITENTE COMPRADOR, que o vistoriou e aceitou eletronicamente por meio do Portal onde foi realizado o leilão.</p>

            <h3>CLÁUSULA SEGUNDA – DO PREÇO E DA FORMA DE PAGAMENTO</h3>
            <p>O preço total do IMÓVEL, livremente ajustado e aceito pelas partes, é de <?= field('VALOR DA VENDA') ?>, que será pago pelo PROMITENTE COMPRADOR da seguinte forma:</p>

            <p>I – <?= field('VALOR DO SINAL') ?>, pagos a título de sinal e princípio de pagamento, através de <?= field('FORMA DE PAGAMENTO DO SINAL') ?>, valor do qual o PROMITENTE VENDEDOR dá a mais ampla, geral e irrevogável quitação;</p>

            <p>II – <?= field('VALOR DO SALDO') ?>, que deverá ser pago no prazo máximo de 30 (trinta) dias contados da assinatura deste contrato, em moeda corrente nacional, através de <?= field('FORMA DE PAGAMENTO DO SALDO') ?>.</p>

            <h3>CLÁUSULA TERCEIRA – DA ESCRITURA DEFINITIVA E POSSE</h3>
            <p>A escritura pública definitiva de compra e venda será outorgada ao PROMITENTE COMPRADOR no prazo de até 60 (sessenta) dias, contados da comprovação do pagamento integral do preço e de todos os impostos e taxas incidentes sobre o negócio.</p>

            <p><strong>Parágrafo Primeiro</strong> – A imissão na posse precária do imóvel dar-se-á com a assinatura deste contrato, retroagindo à data da arrematação no leilão.</p>

            <p style="text-align: center; margin-top: 40px; margin-bottom: 40px;"><?= field('DATA') ?></p>

            <div style="display: flex; justify-content: space-between; margin-top: 60px;">
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;">MGI - Minas Gerais Participações S.A.</p>
                    <p style="margin: 5px 0 0 0;">Promitente Vendedor</p>
                </div>
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;"><?= field('NOME DO COMPRADOR') ?></p>
                    <p style="margin: 5px 0 0 0;">Promitente Comprador</p>
                </div>
            </div>

        </div>
    </div>
    <script>window.contractType = 'promessa_compra_venda';</script>
    <script src="../assets/js/editor.js"></script>
</body>
</html>
