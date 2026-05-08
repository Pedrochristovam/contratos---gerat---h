document.addEventListener('DOMContentLoaded', () => {
    console.log("Editor script initialized");

    const header = document.querySelector('.header');
    if (header) {
        const clockContainer = document.createElement('div');
        clockContainer.id = 'live-clock';
        clockContainer.style = "margin-left: auto; margin-right: 20px; font-family: 'Inter', sans-serif; font-weight: 700; font-size: 18px; color: #1E293B; background: #F1F5F9; padding: 6px 14px; border-radius: 8px; display: flex; align-items: center; gap: 8px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);";
        clockContainer.innerHTML = `
            <div style="width: 6px; height: 6px; background: #EF4444; border-radius: 50%; box-shadow: 0 0 6px #EF4444;"></div>
            <span id="clock-display">00:00:00</span>
        `;
        const backBtn = header.querySelector('a');
        if (backBtn) {
            header.insertBefore(clockContainer, backBtn);
        } else {
            header.appendChild(clockContainer);
        }
    }

    function updateClock() {
        const display = document.getElementById('clock-display');
        if (display) {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            display.textContent = `${hours}:${minutes}:${seconds}`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    let saveBtn = document.querySelector('.btn-primary');
    let pdfBtn = document.querySelector('.btn-secondary');
    const nameInput = document.querySelector('.contract-name-input');

    if (!saveBtn) {
        console.warn("Save button (.btn-primary) not found by class, trying context...");
        const buttons = document.querySelectorAll('button');
        buttons.forEach(b => { if (b.innerText.includes('Salvar')) saveBtn = b; });
    }
    if (!pdfBtn) {
        console.warn("PDF button (.btn-secondary) not found by class, trying context...");
        const buttons = document.querySelectorAll('button');
        buttons.forEach(b => { if (b.innerText.includes('PDF')) pdfBtn = b; });
    }

    if (!saveBtn || !pdfBtn) {
        console.error("Critical: Action buttons not found!");
    }

    const highlights = document.querySelectorAll('.highlight');

    const urlParams = new URLSearchParams(window.location.search);
    const docId = urlParams.get('id');

    async function saveContract(isPdf = false) {
        // Show immediate feedback
        const originalText = isPdf ? "Gerando PDF..." : "Salvando...";
        const activeBtn = isPdf ? pdfBtn : saveBtn;
        const oldHtml = activeBtn.innerHTML;
        activeBtn.innerHTML = originalText;
        activeBtn.disabled = true;

        const content = {};
        const highlightElements = document.querySelectorAll('.highlight');
        highlightElements.forEach(el => {
            const key = el.getAttribute('data-placeholder') || el.innerText;
            content[key] = el.innerText.trim();
        });

        const data = {
            original_id: docId,
            type: window.contractType || 'unknown',
            name: (nameInput ? nameInput.value : '') || 'Contrato sem nome',
            content: content
        };

        console.log('Attempting save with data:', data);

        try {
            const response = await fetch('../actions/save_contract.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Server returned ${response.status}: ${errorText.substring(0, 100)}`);
            }

            const result = await response.json();
            console.log('Server response:', result);

            if (result.success) {
                if (isPdf) {
                    window.print();
                } else {
                    alert('✅ Contrato salvo com sucesso no histórico!');
                    if (!docId && result.id) {
                        window.location.href = `?id=${result.id}`;
                    }
                }
            } else {
                alert('❌ Erro no Servidor: ' + result.message);
            }
        } catch (error) {
            console.error('Fetch Error:', error);
            alert('❌ Erro de Conexão: ' + error.message + "\n\nVerifique se o arquivo 'actions/save_contract.php' está acessível.");
        } finally {
            activeBtn.innerHTML = oldHtml;
            activeBtn.disabled = false;
        }
    }

    if (saveBtn) {
        saveBtn.addEventListener('click', (e) => {
            e.preventDefault();
            console.log("Save button clicked");
            saveContract(false);
        });
    }

    if (pdfBtn) {
        pdfBtn.addEventListener('click', (e) => {
            e.preventDefault();
            console.log("PDF button clicked");
            saveContract(true);
        });
    }
});
