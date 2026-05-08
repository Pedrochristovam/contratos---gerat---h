<?php
require_once __DIR__ . '/database/db.php';

$contratos = [
    [
        'titulo' => 'Alienação Fiduciária',
        'type' => 'alienacao_fiduciaria',
        'descricao' => 'Contrato de compra e venda de imóvel com alienação fiduciária em garantia',
        'url' => 'pages/alienacao_fiduciaria.php',
        'cor' => '#5666E5',
        'icone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />'
    ],
    [
        'titulo' => 'Termo de Adjudicação',
        'type' => 'termo_adjudicacao',
        'descricao' => 'Termo de adjudicação de imóvel após processo de licitação',
        'url' => 'pages/termo_adjudicacao.php',
        'cor' => '#9333EA',
        'icone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />'
    ],
    [
        'titulo' => 'Promessa de Compra e Venda',
        'type' => 'promessa_compra_venda',
        'descricao' => 'Contrato de promessa de compra e venda de imóvel',
        'url' => 'pages/promessa_compra_venda.php',
        'cor' => '#2563EB',
        'icone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />'
    ],
    [
        'titulo' => 'Termo de Quitação',
        'type' => 'termo_quitacao',
        'descricao' => 'Documento de quitação integral de pagamentos contratuais',
        'url' => 'pages/termo_quitacao.php',
        'cor' => '#10B981',
        'icone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ]
];

$typeMap = [];
foreach ($contratos as $c) {
    if (isset($c['type'])) {
        $typeMap[$c['type']] = ['titulo' => $c['titulo'], 'url' => $c['url']];
    }
}

$historico = getHistory();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GERAT - Gerador de Contratos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/history.css">
</head>
<body>
    <header class="header">
        <div class="logo-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="white" class="icon-spark">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
            </svg>
        </div>
        <div class="header-text">
            <h1>Gerador de Contratos</h1>
            <p>Selecione um modelo abaixo para iniciar a edição</p>
        </div>
        <div id="live-clock" style="margin-left: auto; font-family: 'Inter', sans-serif; font-weight: 700; font-size: 24px; color: #1E293B; background: #F1F5F9; padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 10px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">
            <div style="width: 8px; height: 8px; background: #EF4444; border-radius: 50%; box-shadow: 0 0 8px #EF4444; animation: pulse 2s infinite;"></div>
            <span id="clock-display">00:00:00</span>
        </div>
    </header>

    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock-display').textContent = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    
    <style>
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
    </style>

    <main class="container">
        <div class="contract-grid">
            <?php foreach ($contratos as $contrato): ?>
            <a href="<?= $contrato['url'] ?>" class="contract-card">
                <div class="card-content">
                    <div class="icon-wrapper" style="background-color: <?= $contrato['cor'] ?>20; color: <?= $contrato['cor'] ?>;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <?= $contrato['icone'] ?>
                        </svg>
                    </div>
                    <h2><?= $contrato['titulo'] ?></h2>
                    <p><?= $contrato['descricao'] ?></p>
                </div>
                <div class="card-footer">
                    <span>Criar novo documento</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <section class="history-section">
            <div class="history-header">
                <h2 class="history-title">Histórico de Documentos</h2>
                <p class="history-subtitle">Consulte e gerencie os contratos gerados recentemente</p>
            </div>

            <?php if (empty($historico)): ?>
                <div class="history-empty">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 48px; height: 48px; margin: 0 auto 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p>Nenhum contrato gerado ainda.</p>
                </div>
            <?php else: ?>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Nome do Contrato</th>
                            <th>Tipo</th>
                            <th>Status / Etiqueta</th>
                            <th>Data da Ação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historico as $item): ?>
                        <tr>
                            <td style="font-weight: 600;"><?= htmlspecialchars($item['custom_name']) ?></td>
                            <td><?= $typeMap[$item['contract_type']]['titulo'] ?? 'Desconhecido' ?></td>
                            <td>
                                <span class="status-badge <?= strpos($item['version_label'], 'Gerado') !== false ? 'status-generated' : 'status-modified' ?>">
                                    <?= htmlspecialchars($item['version_label']) ?>
                                </span>
                            </td>
                            <td style="color: #64748B; font-family: monospace;"><?= date('d/m/Y H:i:s', strtotime($item['action_date'])) ?></td>
                            <td class="history-actions">
                                <a href="<?= $typeMap[$item['contract_type']]['url'] ?>?id=<?= $item['id'] ?>" class="btn btn-primary btn-small">Editar</a>
                                <button class="btn btn-secondary btn-small" onclick="alert('Simulação de Download do PDF')">Download</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <footer style="text-align: center; margin-top: 60px; padding: 40px; color: #94A3B8; font-size: 14px; border-top: 1px solid #F1F5F9;">
        &copy; <?= date('Y') ?> Gerador de Contratos - MGI Minas Gerais Participações S.A.
    </footer>
</body>
</html>
