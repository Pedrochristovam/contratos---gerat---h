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
    <title>Editor - Alienação Fiduciária</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/editor.css">
</head>
<body class="editor-body">
    
    <!-- Topbar navigation (Optional matching style) -->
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
                <h1 class="editor-title">Alienação Fiduciária</h1>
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
            <h2>CONTRATO DE COMPRA E VENDA DE IMÓVEL COM ALIENAÇÃO FIDUCIÁRIA EM GARANTIA</h2>
            
            <p style="text-align: center; font-weight: 600; margin-bottom: 32px;">ESCRITURA PÚBLICA DE COMPRA E VENDA DE IMÓVEL COM ALIENAÇÃO FIDUCIÁRIA EM GARANTIA ENTRE MGS - MINAS GERAIS ADMINISTRAÇÃO E SERVIÇOS S.A. E PABLO CESAR PEZOA POBLETE, NA FORMA ABAIXO.</p>
            
            <p>Por este instrumento particular, com força de escritura pública, nos termos do art. 23 da lei 9.514 de 20 de novembro de 1997, e na melhor forma de direito, de um lado a <?= field('QUALIFICAÇÃO DA EMPRESA VENDEDORA') ?>, neste ato representada por seus Diretores, doravante denominada apenas MGS, na qualidade de VENDEDORA E CREDORA FIDUCIÁRIA, e de outro lado o COMPRADOR E DEVEDOR FIDUCIANTE, <?= field('QUALIFICAÇÃO DO COMPRADOR') ?>, tem entre si ajustado e contratado o seguinte:</p>

            <h3>CLÁUSULA PRIMEIRA - DO IMÓVEL OBJETO DO PRESENTE NEGÓCIO JURÍDICO</h3>
            <p>O OUTORGANTE VENDEDOR é proprietário e legítimo possuidor do imóvel representado pelo <?= field('DESCRIÇÃO DO IMÓVEL') ?>.</p>
            
            <p><strong>Parágrafo Primeiro:</strong> Por este instrumento particular, com força de escritura pública, nos termos do art. 23 da Lei 9.514 de 20/11/1997, é pactuada a venda e compra do imóvel, livre e desembaraçado de quaisquer ônus reais, pelo preço certo e ajustado na CLÁUSULA SEGUNDA. Av. Álvares Cabral 200 - 2º, 6º, 12º e 16º andares - Centro Belo Horizonte/MG - CEP: 30.170-000</p>

            <h3>CLÁUSULA SEGUNDA - DO PREÇO DA COMPRA E VENDA E DA FORMA DE PAGAMENTO</h3>
            <p>Pela presente escritura pública e na melhor forma de direito, nos termos dos artigos 481 e seguintes do Código Civil, o OUTORGANTE VENDEDOR vende, em caráter irrevogável e irretratável, ao OUTORGADO COMPRADOR, o referido imóvel, pelo preço certo e ajustado de <?= field('VALOR DA VENDA') ?>, para pagamento da seguinte forma:</p>
            
            <p><strong>1. DO SINAL</strong> - O OUTORGANTE COMPRADOR, efetua, no ato da assinatura desse instrumento, o pagamento da importância de <?= field('VALOR DO SINAL') ?>, a título de sinal e princípio de pagamento, pago neste ato <?= field('DESCRIÇÃO DO PAGAMENTO DO SINAL') ?>, dando assim o OUTORGANTE VENDEDOR a mais plena, rasa e integral quitação desta parte da quantia recebida.</p>
            
            <p><strong>2. DO SALDO</strong> - O saldo restante, correspondente ao valor de <?= field('DESCRIÇÃO DO SALDO DEVEDOR') ?>, será pago estando cada prestação representada por igual número de boletos bancários emitidas, a cada mês, pelo Outorgado Vendedor, em até 5 (cinco) dias de antecedência do vencimento, que ocorrerá sempre no dia 20 (vinte) de cada mês e encaminhadas ao OUTORGANTE COMPRADOR preferencialmente por e-mail, ficando o OUTORGANTE COMPRADOR obrigado a manter o endereço eletrônico atualizado junto à MGS durante a vigência do contrato, ou, a critério da MGS, pelos correios.</p>

            <h3>CLÁUSULA TERCEIRA - ATUALIZAÇÃO MONETÁRIA E MULTA POR INADIMPLEMENTO</h3>
            <p>Os valores das parcelas do preço previstas no item "2" da Cláusula Segunda serão atualizados, mensalmente, pela variação do <?= field('ÍNDICE DE CORREÇÃO') ?>, desde a data da celebração do presente instrumento até the dia útil imediatamente anterior ao do efetivo pagamento de cada parcela.</p>
            
            <p><strong>Parágrafo Primeiro – DA IMPONTUALIDADE NO PAGAMENTO</strong> - Ocorrendo impontualidade no pagamento de qualquer parcela mensal, o valor a ser pago corresponderá ao valor da parcela vencida acrescida de multa de 2% (dois por cento) a partir de 1(um) dia corrido do vencimento e juros moratórios de 0,033%(zero vírgula trinta e três por cento) ao dia. A fórmula de atualização do valor da parcela vencida está representada abaixo:</p>
            
            <p style="padding-left: 20px; font-family: monospace;">
                Mt = Pv x 2%<br>
                Jrs = Pv x 0,033% x número de dias de atraso<br>
                M = Pv + Jrs + Mt
            </p>
            
            <p style="padding-left: 20px;">
                Onde:<br>
                M = Parcela vencida atualizada<br>
                Pv = Parcela Vencida<br>
                Mt = Multa de 2%, após 1 dia corrido do vencimento<br>
                Jrs = Juros moratórios de 0,033% ao dia após atraso.
            </p>
            
            <p><strong>Parágrafo Segundo:</strong> O recebimento de qualquer pagamento fora dos prazos estabelecidos neste contrato, bem como o não exercício imediato de qualquer direito da OUTORGANTE VENDEDORA será considerado mera tolerância e não alteração contratual.</p>
            
            <p><strong>Parágrafo Terceiro:</strong> Sem prejuízo da incidência dos encargos moratórios previstos nessa Cláusula, o atraso no pagamento de qualquer parcela do preço por prazo superior a 90 (noventa) dias úteis contados do vencimento respectivo, ou o atraso de 2 (dois) dias de parcelas consecutivas, autorizará o OUTORGANTE VENDEDOR, independentemente de aviso ou interpelação, a declarar vencidas, antecipadamente, as parcelas vincendas.</p>

            <h3>CLÁUSULA QUARTA - DA IMISSÃO NA POSSE</h3>
            <p>O OUTORGADO COMPRADOR é, neste ato, imitido na posse do imóvel objeto do presente negócio jurídico, podendo ele gozar de todos os atributos inerentes a ele, inclusive de livremente fruir e realizar as reformas e adaptações necessárias que entender convenientes ao seu uso.</p>
            
            <p><strong>Parágrafo Primeiro:</strong> O OUTORGADO COMPRADOR declara conhecer e concordar com o estado do imóvel e que a posse deste lhe seja transmitida no estado em que se encontra, bem como ter conhecimento das especificações e possíveis restrições incidentes sobre o imóvel, indicadas no Edital MGI nº 21/2024.</p>

            <h3>CLÁUSULA QUINTA - DA TRANSMISSÃO DO DOMÍNIO</h3>
            <p>O OUTORGANTE VENDEDOR, por este instrumento e por força da cláusula constituti, transmite ao OUTORGADO COMPRADOR todo domínio, direitos, ação e posse que até então exercia sobre o imóvel objeto do presente negócio jurídico, bem como qualquer direito a indenizações porventura existentes, obrigando-se por si, seus herdeiros e sucessores a todo tempo, a fazer a presente compra e venda sempre boa, firme e valiosa e a responder pela evicção de direito, na forma da lei, pondo o OUTORGADO COMPRADOR à paz e a salvo de quaisquer dúvidas ou contestações futuras.</p>
            
            <p><strong>Parágrafo Primeiro</strong> - As partes contratantes autorizam o Sr. Oficial de Registro de Imóveis competente a promover registros e averbações que se façam necessários, comprometendo-se o OUTORGANTE DEVEDOR, no prazo de 30 (trinta) dias, contados da data de assinatura, uma via do presente contrato, devidamente chancelado pela circunscrição imobiliária competente, bem como a certidão de inteiro teor da matrícula do imóvel atualizada, sob pena de se poder considerar, mediante notificação, o cancelamento do parcelamento ora concedido.</p>

            <h3>CLÁUSULA SEXTA - DA ALIENAÇÃO FIDUCIÁRIA EM GARANTIA</h3>
            <p>Em garantia da dívida declarada na Cláusula 2ª (segunda) desta escritura, no valor de <?= field('VALOR DO SALDO DEVEDOR') ?>, o OUTORGADO COMPRADOR e a partir deste ato também assumindo a condição de DEVEDOR FIDUCIANTE, constitui, em favor do OUTORGANTE VENDEDOR, que assume a condição de CREDOR FIDUCIÁRIO, nos termos dos artigos 22 a 33 da Lei nº 9.514, de 20.11.1997, a alienação fiduciária do imóvel por ele adquirido por esta escritura, ou seja, do <?= field('LOCALIZAÇÃO E ENDEREÇO DO IMÓVEL') ?>, devidamente descrito e caracterizado na Cláusula Primeira da presente escritura.</p>
            
            <p><strong>Parágrafo Primeiro</strong> - O imóvel objeto do presente negócio jurídico fica submetido ao regime da propriedade fiduciária, na forma da Lei n.º 9.514/97, o qual foi havido pelo OUTORGADO COMPRADOR, ora DEVEDOR FIDUCIANTE, por força da compra e venda celebrada nos termos da Cláusula 2ª (segunda) deste instrumento, sendo certo que, com a constituição da propriedade fiduciária, mediante o registro da presente escritura no competente Registro de Imóvel, dar-se-á o desdobramento da posse, tornando-se o DEVEDOR FIDUCIANTE possuidor direto, e o OUTORGANTE VENDEDOR ora CREDOR FIDUCIÁRIO, possuidor indireto do mencionado imóvel;</p>

            <h3>CLÁUSULA SÉTIMA - DO VENCIMENTO ANTECIPADO E EXIGIBILIDADE IMEDIATA DA DÍVIDA</h3>
            <p>Para todos os efeitos de direito, vencer-se-ão, automática e antecipadamente, para desde logo serem prontamente exigíveis, monetariamente reajustadas e acrescidas dos juros e multa incidentes, todas as prestações da dívida ainda não pagas pelo DEVEDOR FIDUCIANTE, nos casos previstos em lei e nesta escritura, em especial na ocorrência de qualquer uma das seguintes hipóteses:</p>
            
            <p>a) atraso de 90 (noventa) dias, ou mais, no pagamento dos encargos mensais e/ou outras obrigações de pagamento previstas nesse instrumento;</p>
            <p>b) se as obrigações não forem cumpridas nas épocas próprias, compreendendo principal e encargos de juros e atualização monetária;</p>
            <p>c) se não forem mantidos em dia os pagamentos de todos os tributos, impostos, taxas, seguro e contribuições incidentes sobre o imóvel e, ainda, quando solicitada a apresentação dos comprovantes de pagamentos pela CREDORA FIDUCIÁRIA, o DEVEDOR FIDUCIANTE não os apresentar à CREDORA, em até 2 (dois) dias após a solicitação;</p>
            <p>d) se o DEVEDOR FIDUCIANTE ceder seus direitos e obrigações, sem expressa anuência, por escrito, do Credor Fiduciário;</p>
            <p>e) constituição sobre o imóvel oferecido em garantia fiduciária, no todo ou em parte, de qualquer ônus real;</p>
            <p>f) falta de manutenção no imóvel oferecido em garantia que não o deixe em perfeito estado de conservação, segurança e habitabilidade, que cause desfalque ou perda da garantia fiduciária, inclusive em virtude de depreciação ou deterioração, salvo se o DEVEDOR FIDUCIANTE apresentar reforço de garantia;</p>
            <p>g) se o imóvel dado em garantia fiduciária vier a sofrer qualquer ato de constrição judicial ou decretada qualquer medida judicial ou administrativa que, de algum modo, o afete no todo ou em parte;</p>
            <p>h) a superveniência de desapropriação do imóvel dado em garantia fiduciária;</p>
            <p>i) comprovação de declaração falsa prestada pelo DEVEDOR FIDUCIANTE ou da qual tenha conhecimento e que de algum modo possa afetar a validade das obrigações e deveres decorrentes do presente instrumento;</p>
            <p>j) insolvência do DEVEDOR FIDUCIANTE;</p>
            <p>k) quando contra o DEVEDOR FIDUCIANTE for movida alguma ação judicial que ameace ou afete o imóvel dado em garantia da dívida;</p>
            <p>l) quando não providenciado o registro do contrato dentro do prazo estipulado na Cláusula Décima Terceira;</p>
            <p>m) transferência ou cessão a terceiros, a qualquer título, no todo ou em parte, dos direitos e obrigações decorrentes desse instrumento, sem prévio consentimento da CREDORA FIDUCIÁRIA;</p>
            <p>n) quando houver o descumprimento de quaisquer das obrigações estipuladas neste Instrumento e nas normas que lhe são aplicáveis.</p>
            
            <p><strong>Parágrafo único – da multa contratual:</strong> Na hipótese de vencimento antecipado da dívida, o DEVEDOR FIDUCIANTE ficará sujeito à multa de 2% (dois por cento) incidente sobre o valor devido, bem como toda e qualquer despesa com a cobrança e regularização do crédito da CREDORA FIDUCIÁRIA – MGS, além dos honorários advocatícios e demais cominações legais, quando cobrado judicialmente ou extrajudicialmente.</p>

            <h3>CLÁUSULA OITAVA</h3>
            <p>O atraso no pagamento de 3 (três) prestações conferirá à CREDORA FIDUCIÁRIA o direito de intimar o DEVEDOR FIDUCIANTE na forma e para os efeitos do art. 26 da Lei 9.514 de 20/11/1997.</p>

            <h3>CLÁUSULA NONA - DA UTILIZAÇÃO DO IMÓVEL</h3>
            <p>Fica assegurado ao DEVEDOR FIDUCIANTE, após a sua imissão na posse, enquanto adimplente, a libre utilização, por sua conta e risco, do imóvel objeto desta alienação fiduciária em garantia, sendo certo que incorporar-se-ão à garantia todas as melhorias, construções, acessões, instalações e quaisquer outras benfeitorias que a ele se acrescerem. Após o pagamento do valor de R$ 1.500.000,00 (um milhão e quinhentos mil reais), conforme previsto na Cláusula Segunda, fica autorizada a demolição da construção existente no imóvel.</p>

            <h3>CLÁUSULA DÉCIMA - DO VALOR DO IMÓVEL PARA EFEITO DE VENDA EM LEILÃO E OS CRITÉRIOS DE SUA REVISÃO</h3>
            <p>Para efeito de venda em leilão público, as partes convencionam que o preço do imóvel objeto desta alienação fiduciária é de R$2.800.000,00 (dois milhões e oitocentos mil reais).</p>
            
            <p><strong>Parágrafo Primeiro:</strong> O valor do imóvel constante da presente cláusula será reajustado desde a data da lavratura desta escritura até a data de realização de eventual leilão público, pelo mesmo critério e índice estipulados para reajuste previsto na Cláusula Quarta.</p>

            <h3>CLÁUSULA DÉCIMA PRIMEIRA - DA RESOLUÇÃO DA PROPRIEDADE FIDUCIÁRIA</h3>
            <p>Com o pagamento da dívida e seus encargos, resolver-se-á, de pleno direito, a propriedade fiduciária da unidade imobiliária objeto deste negócio jurídico, observadas as seguintes estipulações:</p>
            
            <p><strong>Parágrafo único:</strong> No prazo de 30 (trinta) dias, a contar da data de liquidação da dívida, o CREDOR FIDUCIÁRIO fornecerá o respectivo Termo de Quitação ao DEVEDOR FIDUCIANTE.</p>

            <h3>CLÁUSULA DÉCIMA SEGUNDA – DO CANCELAMENTO DO REGISTRO DA PROPRIEDADE FIDUCIÁRIA</h3>
            <p>Com a quitação, o DEVEDOR FIDUCIANTE requererá, às suas expensas, ao Oficial do competente cartório de registro público imobiliário, que efetue o cancelamento do registro da propriedade fiduciária.</p>

            <h3>CLÁUSULA DÉCIMA TERCEIRA - DA CONSTITUIÇÃO EM MORA DA DEVEDORA FIDUCIANTE E SUAS CONSEQUÊNCIAS</h3>
            <p>Vencida e não paga, no todo ou em parte, a dívida e constituída em mora o DEVEDOR FIDUCIANTE, consolidar-se-á a propriedade do imóvel em nome do Credor Fiduciário, nos termos do art. 26 da Lei nº 9.514/1997.</p>
            
            <p><strong>Parágrafo Primeiro:</strong> O prazo de carência, após o qual será expedida a intimação para a constituição do DEVEDOR FIDUCIANTE em mora, será de 60 (sessenta) dias corridos, contados do vencimento da primeira obrigação não paga.</p>

            <h3>CLÁUSULA DÉCIMA QUARTA - DA REVENDA DO IMÓVEL EM LEILÃO</h3>
            <p>Uma vez consolidada a propriedade em seu nome, em virtude de mora e inadimplemento do DEVEDOR FIDUCIANTE, o CREDOR FIDUCIÁRIO, no prazo máximo de 30 (trinta) dias, contados da data do registro da consolidação da propriedade, de que trata a Cláusula Décima Segunda, promoverá leilão público extrajudicial para a alienação do imóvel, que deverá observar as regras previstas no art. 27 da Lei nº 9.514/1997.</p>

            <h3>CLÁUSULA DÉCIMA QUINTA - DA RETOMADA LIMINAR DA POSSE DO IMÓVEL</h3>
            <p>Ocorrida a consolidação da propriedade do imóvel em nome do Credor Fiduciário, com o devido registro no cartório de registro imobiliário, em virtude de mora e inadimplemento do DEVEDOR FIDUCIANTE, ficará este obrigado a desocupar imediatamente o imóvel, sob pena de ser requerida judicialmente a imediata reintegração de posse pelo CREDOR FIDUCIÁRIO, seu cessionário ou sucessor, inclusive o adquirente do imóvel por força do leilão público, na forma e no prazo de 60 (sessenta) dias estabelecidos pelo art. 30 da Lei n.º 9.514/1997.</p>
            
            <p><strong>Parágrafo Primeiro:</strong> O valor do imóvel constante da presente cláusula será reajustado desde a data da lavratura desta escritura até a data de realização de eventual leilão público, pelo mesmo critério e índice estipulados para reajuste previsto na Cláusula Quarta.</p>

            <h3>CLÁUSULA DÉCIMA SEXTA - DA REAVALIAÇÃO DA GARANTIA EM CASO DE DETERIORAÇÃO OU DIMINUIÇÃO DO VALOR</h3>
            <p>Na hipótese em que a garantia ora constituída se deteriore ou diminua de valor, o Credor Fiduciário poderá exigir do DEVEDOR FIDUCIANTE que reponha a garantia nas mesmas e perfeitas condições existentes à época da assinatura desse instrumento, ou, se isso não for possível, que prestem garantias adicionais para assegurar o cumprimento das obrigações assumidas.</p>

            <h3>CLÁUSULA DÉCIMA SÉTIMA - DA CESSÃO DE DIREITOS PELO DEVEDOR FIDUCIANTE</h3>
            <p>O DEVEDOR FIDUCIANTE, com a anuência expressa do CREDOR FIDUCIÁRIO, poderá transmitir os direitos de que é titular sobre o imóvel objeto da alienação fiduciária em garantia, assumindo o adquirente ou cessionário as respectivas obrigações.</p>

            <h3>CLÁUSULA DÉCIMA DEZOITO - DA SUB-ROGAÇÃO DA DÍVIDA</h3>
            <p>O cessionário dos direitos ou terceiro interessado que pagar a dívida ficará sub-rogado, de pleno direito, no crédito e na propriedade fiduciária.</p>

            <h3>CLÁUSULA DÉCIMA NONA - DA HIPÓTESE DE INSOLVÊNCIA DO DEVEDOR FIDUCIANTE</h3>
            <p>Na hipótese de insolvência do DEVEDOR FIDUCIANTE, fica assegurada ao CREDOR FIDUCIÁRIO a restituição do imóvel alienado fiduciariamente, na forma da legislação aplicável.</p>

            <h3>CLÁUSULA VIGÉSIMA</h3>
            <p>Os herdeiros e sucessores das partes contratantes se vinculam e se obrigam a todas as obrigações previstas neste instrumento.</p>

            <h3>CLÁUSULA VIGÉSIMA PRIMEIRA - DAS DESPESAS RELACIONADAS AO NEGÓCIO JURÍDICO</h3>
            <p>Todas as despesas decorrentes da lavratura da presente escritura de compra e venda com pacto de alienação fiduciária em garantia e com a transmissão da propriedade fiduciária, tais como os emolumentos de cartórios de notas e registro, imposto de transmissão, laudêmio, averbações de construção, taxas e outras despesas são de responsabilidade exclusiva do OUTORGADO COMPRADOR.</p>
            
            <p><strong>Parágrafo único:</strong> A VENDEDORA FIDUCIÁRIA se obriga a fornecer a documentação necessária para o cumprimento do previsto nessa cláusula.</p>

            <h3>CLÁUSULA VIGÉSIMA SEGUNDA</h3>
            <p>Para os efeitos da Lei n.º 7.433 de 18/12/1985, regulamentada pelo Decreto n.º 93.240 de 09/09/1986, a VENDEDORA E CREDORA FIDUCIÁRIA declara que o imóvel objeto deste contrato está desonerado de quaisquer gravames reais, fiscais, previdenciários e trabalhistas decorrentes de feitos judiciais e, ainda, que não existem débitos condominiais sobre ele incidentes e que não tem contra si quaisquer ações reais ou reipersecutórias que possam onerar o imóvel objeto deste contrato, sob sua responsabilidade civil e criminal, dispensando os contratantes a apresentação das certidões exigidas no art. 1º, parágrafo 2º da Lei Federal 7.433/85.</p>

            <h3>CLÁUSULA VIGÉSIMA TERCEIRA - DO FORO</h3>
            <p>Fica eleito o Foro da Comarca de Belo Horizonte/MG, para nele serem dirimidas as dúvidas e questões resultantes desta escritura, preferindo a todo e qualquer outro, por mais privilegiado que seja ou possa vir a ser.</p>

            <p style="margin-top: 40px; margin-bottom: 40px;">E por estarem justas e contratadas as partes firmam o presente em duas vias, na presença das testemunhas abaixo, para que produza todos os efeitos legais.</p>

            <p style="text-align: center; margin-bottom: 40px;"><?= field('DATA DO CONTRATO') ?></p>

            <div style="display: flex; justify-content: space-between; margin-top: 60px;">
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;">Pela VENDEDORA e CREDORA FIDUCIÁRIA</p>
                    <p style="margin: 5px 0 0 0;"><?= field('NOME DA EMPRESA') ?></p>
                </div>
                <div style="text-align: center; width: 45%;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                    <p style="margin: 0; font-weight: 600;">Pelo COMPRADOR e DEVEDOR FIDUCIANTE</p>
                    <p style="margin: 5px 0 0 0;"><?= field('NOME DO ARREMATANTE') ?></p>
                    <p style="margin: 5px 0 0 0;">CPF: <?= field('CPF DO ARREMATANTE') ?></p>
                </div>
            </div>

            <div style="margin-top: 60px;">
                <h3 style="text-align: center;">TESTEMUNHAS</h3>
                <div style="display: flex; justify-content: space-between; margin-top: 40px;">
                    <div style="width: 45%;">
                        <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                        <p style="margin: 0;">Nome: <?= field('NOME DA TESTEMUNHA 1') ?></p>
                        <p style="margin: 5px 0 0 0;">CPF: <?= field('CPF DA TESTEMUNHA 1') ?></p>
                    </div>
                    <div style="width: 45%;">
                        <div style="border-top: 1px solid #000; padding-top: 10px; margin-bottom: 5px;"></div>
                        <p style="margin: 0;">Nome: <?= field('NOME DA TESTEMUNHA 2') ?></p>
                        <p style="margin: 5px 0 0 0;">CPF: <?= field('CPF DA TESTEMUNHA 2') ?></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>window.contractType = 'alienacao_fiduciaria';</script>
    <script src="../assets/js/editor.js"></script>
</body>
</html>
