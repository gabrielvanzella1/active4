/* ============================== */
/* DASHBOARD - LÓGICA PRINCIPAL */
/* ============================== */

let funcionarioAtivo = null;

// Elementos do DOM
const matriculaInput = document.getElementById('matricula-input');
const funcionarioInfo = document.getElementById('funcionario-info');
const funcionarioNome = document.getElementById('funcionario-nome');
const funcionarioMatricula = document.getElementById('funcionario-matricula');
const checkinSection = document.getElementById('checkin-section');
const historicoSection = document.getElementById('historico-section');
const historicoTbody = document.getElementById('historico-tbody');
const lastActionInfo = document.getElementById('last-action-info');

// Botões de ação
const btnCheckin = document.getElementById('btn-checkin');
const btnCheckout = document.getElementById('btn-checkout');
const btnCancel = document.getElementById('btn-cancel');
const btnConfirm = document.getElementById('btn-confirm');
const btnCloseNotification = document.getElementById('btn-close-notification');
const closeModalBtn = document.getElementById('close-modal');

// Modais
const actionModal = document.getElementById('action-modal');
const notificationModal = document.getElementById('notification-modal');
const modalTitle = document.getElementById('modal-title');
const modalMessage = document.getElementById('modal-message');
const actionType = document.getElementById('action-type');
const funcionarioDisplay = document.getElementById('funcionario-display');

let currentAction = null;

/* ============================== */
/* ENTRADA DE MATRÍCULA */
/* ============================== */
matriculaInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        const matricula = matriculaInput.value.trim();
        if (matricula) {
            verificarMatricula(matricula);
        }
    }
});

function verificarMatricula(matricula) {
    // Para este exemplo, assumimos que a matrícula é válida
    // Em um sistema real, você faria uma requisição AJAX para o servidor
    
    funcionarioAtivo = {
        matricula: matricula,
        nome: 'João Silva', // Isso virá do servidor
        id: 1
    };

    exibirFuncionarioInfo();
    carregarHistorico();
}

function exibirFuncionarioInfo() {
    if (funcionarioAtivo) {
        funcionarioNome.textContent = funcionarioAtivo.nome;
        funcionarioMatricula.textContent = `Matrícula: ${funcionarioAtivo.matricula}`;
        funcionarioInfo.classList.remove('hidden');
        checkinSection.classList.remove('hidden');
        historicoSection.classList.remove('hidden');
    }
}

/* ============================== */
/* CHECK-IN E CHECK-OUT */
/* ============================== */
btnCheckin.addEventListener('click', () => {
    if (funcionarioAtivo) {
        abrirModal('check-in', 'CHECK_IN');
    }
});

btnCheckout.addEventListener('click', () => {
    if (funcionarioAtivo) {
        abrirModal('check-out', 'CHECK_OUT');
    }
});

function abrirModal(tipo, acao) {
    currentAction = acao;
    
    const titulo = tipo === 'check-in' ? 'Check-in' : 'Check-out';
    const acao_texto = tipo === 'check-in' ? 'check-in' : 'check-out';
    
    modalTitle.textContent = titulo;
    actionType.textContent = acao_texto;
    modalMessage.innerHTML = `Deseja realizar o <strong>${acao_texto}</strong>?`;
    funcionarioDisplay.textContent = `Funcionário: ${funcionarioAtivo.nome}`;
    
    actionModal.classList.remove('hidden');
}

function fecharModal() {
    actionModal.classList.add('hidden');
    currentAction = null;
}

closeModalBtn.addEventListener('click', fecharModal);
btnCancel.addEventListener('click', fecharModal);

btnConfirm.addEventListener('click', () => {
    if (currentAction) {
        executarAcao(currentAction);
        fecharModal();
    }
});

function executarAcao(acao) {
    const endpoint = acao === 'CHECK_IN' ? 'checkin' : 'checkout';
    
    fetch(`/active/public/index.php?action=${endpoint}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `matricula=${encodeURIComponent(funcionarioAtivo.matricula)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarNotificacao('success', 'Sucesso!', data.message);
            atualizarUltimaAcao(acao);
            carregarHistorico();
            limparFormulario();
        } else {
            mostrarNotificacao('error', 'Erro', data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        mostrarNotificacao('error', 'Erro', 'Erro ao processar a ação');
    });
}

/* ============================== */
/* HISTÓRICO */
/* ============================== */
function carregarHistorico() {
    if (!funcionarioAtivo) return;
    
    fetch('/active/public/index.php?action=historico', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `matricula=${encodeURIComponent(funcionarioAtivo.matricula)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.historico && data.historico.length > 0) {
            preencherTabela(data.historico);
            // Atualiza última ação
            const ultimaAcao = data.historico[0];
            const dataFormatada = new Date(ultimaAcao.data_acao).toLocaleString('pt-BR');
            const tipoAcao = ultimaAcao.tipo_acao === 'CHECK_IN' ? 'Check-in' : 'Check-out';
            lastActionInfo.textContent = `${tipoAcao} em ${dataFormatada}`;
        } else {
            historicoTbody.innerHTML = '<tr><td colspan="3" class="no-data">Nenhum registro de ações</td></tr>';
            lastActionInfo.textContent = 'Nenhuma ação registrada';
        }
    })
    .catch(error => {
        console.error('Erro ao carregar histórico:', error);
        historicoTbody.innerHTML = '<tr><td colspan="3" class="no-data">Erro ao carregar histórico</td></tr>';
    });
}

function preencherTabela(historico) {
    historicoTbody.innerHTML = '';
    
    historico.forEach(registro => {
        const row = document.createElement('tr');
        const dataFormatada = new Date(registro.data_acao).toLocaleString('pt-BR');
        const tipoAcao = registro.tipo_acao === 'CHECK_IN' ? 'Check-in' : 'Check-out';
        const statusClass = registro.tipo_acao === 'CHECK_IN' ? 'checkin' : 'checkout';
        
        row.innerHTML = `
            <td>${dataFormatada}</td>
            <td>${tipoAcao}</td>
            <td>
                <span class="status-badge ${statusClass}">
                    ${tipoAcao}
                </span>
            </td>
        `;
        
        historicoTbody.appendChild(row);
    });
}

/* ============================== */
/* NOTIFICAÇÕES */
/* ============================== */
function mostrarNotificacao(tipo, titulo, mensagem) {
    const notificationIcon = document.getElementById('notification-icon');
    const notificationTitle = document.getElementById('notification-title');
    const notificationMessage = document.getElementById('notification-message');
    
    notificationIcon.textContent = tipo === 'success' ? '✓' : '✗';
    notificationIcon.className = `notification-icon ${tipo}`;
    notificationTitle.textContent = titulo;
    notificationMessage.textContent = mensagem;
    
    notificationModal.classList.remove('hidden');
}

btnCloseNotification.addEventListener('click', () => {
    notificationModal.classList.add('hidden');
});

// Fechar notificação ao clicar no background
notificationModal.addEventListener('click', (e) => {
    if (e.target === notificationModal) {
        notificationModal.classList.add('hidden');
    }
});

/* ============================== */
/* AUXILIARES */
/* ============================== */
function atualizarUltimaAcao(acao) {
    const agora = new Date().toLocaleString('pt-BR');
    const tipoAcao = acao === 'CHECK_IN' ? 'Check-in' : 'Check-out';
    lastActionInfo.textContent = `${tipoAcao} em ${agora}`;
}

function limparFormulario() {
    // Opcional: limpar o campo de matrícula para próxima entrada
    setTimeout(() => {
        matriculaInput.value = '';
        matriculaInput.focus();
    }, 1000);
}

// Focus automático no input ao carregar
window.addEventListener('load', () => {
    matriculaInput.focus();
});

// Fechar modal ao clicar fora
actionModal.addEventListener('click', (e) => {
    if (e.target === actionModal) {
        fecharModal();
    }
});
