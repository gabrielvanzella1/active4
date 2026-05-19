/* Sistema de Gestão de Ativos - JavaScript Principal */

document.addEventListener('DOMContentLoaded', function () {
    const matriculaInput = document.getElementById('matricula-input');
    const btnCheckIn = document.getElementById('btn-checkin');
    const btnCheckOut = document.getElementById('btn-checkout');
    const lastActionBox = document.getElementById('last-action-box');
    const modal = document.getElementById('confirmation-modal');
    const modalCloseButton = document.getElementById('close-modal');
    const btnCancel = document.getElementById('btn-cancel');
    const btnConfirm = document.getElementById('btn-confirm');
    const modalMessage = document.getElementById('modal-message');
    const modalSerieInput = document.getElementById('modal-serie-input');
    const funcionarioDisplay = document.getElementById('funcionario-display');
    const equipmentStatus = document.getElementById('equipment-status');
    const equipmentStatusLabel = document.getElementById('equipment-status-label');
    const equipmentStatusText = document.getElementById('equipment-status-text');
    const historicoTbody = document.getElementById('historico-tbody');
    const scannerInput = matriculaInput;

    let funcionarioAtivo = null;
    let pendingAction = null;
    let equipmentValid = false;
    let validationTimer = null;

    // Buscar funcionário ao pressionar Enter na matrícula
    matriculaInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            const matricula = matriculaInput.value.trim();
            if (matricula) {
                buscarFuncionario(matricula);
            }
        }
    });

    // Botão Check-in
    btnCheckIn.addEventListener('click', function () {
        if (funcionarioAtivo) {
            showModal('checkin');
        } else {
            showError('Por favor, busque um funcionário primeiro');
        }
    });

    // Botão Check-out
    btnCheckOut.addEventListener('click', function () {
        if (funcionarioAtivo) {
            showModal('checkout');
        } else {
            showError('Por favor, busque um funcionário primeiro');
        }
    });

    modalSerieInput.addEventListener('input', function () {
        const serie = modalSerieInput.value.trim();
        equipmentValid = false;
        btnConfirm.disabled = true;
        updateEquipmentStatus(null);

        if (validationTimer) {
            clearTimeout(validationTimer);
        }

        if (serie.length > 0) {
            validationTimer = setTimeout(() => validarEquipamento(serie), 240);
        }
    });

    function buscarFuncionario(matricula) {
        // Simulação - em produção faria uma requisição AJAX
        fetch('/active/public/index.php?action=buscarFuncionario', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `matricula=${encodeURIComponent(matricula)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                funcionarioAtivo = data.funcionario;
                exibirFuncionarioInfo();
                carregarHistorico();
                showSuccess(`Funcionário ${data.funcionario.nome} encontrado`);
            } else {
                showError(data.message || 'Funcionário não encontrado');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            showError('Erro ao buscar funcionário');
        });
    }

    function exibirFuncionarioInfo() {
        if (funcionarioAtivo) {
            const infoDiv = document.getElementById('funcionario-info');
            const nomeSpan = document.getElementById('funcionario-nome');
            const matriculaSpan = document.getElementById('funcionario-matricula');

            if (nomeSpan) nomeSpan.textContent = funcionarioAtivo.nome;
        if (matriculaSpan) matriculaSpan.textContent = funcionarioAtivo.matricula;
        }
    }

    // Modal - Confirmar
    btnConfirm.addEventListener('click', function () {
        if (pendingAction) {
            performAction(pendingAction);
        }
        closeModal();
    });

    modalCloseButton.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    function showModal(action = null) {
        pendingAction = action;
        
        const actionText = action === 'checkin' ? 'Check-in' : 'Check-out';
        modalMessage.textContent = `Digite o código ou série do equipamento para ${actionText}`;
        funcionarioDisplay.textContent = funcionarioAtivo ? `Funcionário: ${funcionarioAtivo.nome}` : 'Funcionário: -';
        
        modal.classList.remove('hidden');
        modalSerieInput.value = '';
        modalSerieInput.focus();
        updateEquipmentStatus(null);
        btnConfirm.disabled = true;
    }

    function closeModal() {
        modal.classList.add('hidden');
        pendingAction = null;
        modalSerieInput.value = '';
    }

    function performAction(action) {
        const serie = modalSerieInput.value.trim();
        if (!serie) {
            showError('Por favor, digite a série do equipamento');
            modalSerieInput.focus();
            return;
        }

        if (!funcionarioAtivo) {
            showError('Funcionário não selecionado');
            return;
        }

        if (!equipmentValid) {
            showError('Verifique o equipamento antes de confirmar');
            return;
        }
        
        const endpoint = action === 'checkin' ? 'checkin' : 'checkout';
        
        fetch(`/active/public/index.php?action=${endpoint}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `matricula=${encodeURIComponent(funcionarioAtivo.matricula)}&serie=${encodeURIComponent(serie)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(data.message, serie, action);
                closeModal();
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            showError('Erro ao processar a solicitação');
        });
    }

    function showSuccess(message, code, action) {
        const actionText = action === 'checkin' ? '✓ Check-in' : '✓ Check-out';
        const className = action === 'checkin' ? 'success' : 'success';
        
        lastActionBox.className = 'status-box ' + className;
        lastActionBox.innerHTML = `
            <strong>${actionText} - ${new Date().toLocaleTimeString('pt-BR')}</strong><br>
            Equipamento: ${code}<br>
            ${message}
        `;
    }

    function showError(message) {
        lastActionBox.className = 'status-box error';
        lastActionBox.innerHTML = `
            <strong>✗ Erro - ${new Date().toLocaleTimeString('pt-BR')}</strong><br>
            ${message}
        `;
    }

    function updateEquipmentStatus(state, text, equipamento = null, label = null) {
        if (!state) {
            equipmentStatus.classList.add('hidden');
            equipmentStatusLabel.textContent = '';
            equipmentStatusLabel.className = 'status-pill';
            equipmentStatusText.textContent = '';
            return;
        }

        equipmentStatus.classList.remove('hidden');
        equipmentStatusLabel.className = `status-pill ${state}`;
        equipmentStatusLabel.textContent = label || (state === 'success' ? 'Liberado' : 'Indisponível');

        if (equipamento) {
            equipmentStatusText.textContent = `${text} ${equipamento.nome ? `(${equipamento.nome})` : ''}`;
        } else {
            equipmentStatusText.textContent = text;
        }
    }

    function carregarHistorico() {
        fetch('/active/public/index.php?action=historico', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.historico && data.historico.length > 0) {
                preencherHistorico(data.historico);
            } else {
                historicoTbody.innerHTML = '<tr><td colspan="4" class="no-data">Nenhum registro de ações</td></tr>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar histórico:', error);
            historicoTbody.innerHTML = '<tr><td colspan="4" class="no-data">Erro ao carregar histórico</td></tr>';
        });
    }

    window.addEventListener('load', function () {
        carregarHistorico();
    });

    function preencherHistorico(historico) {
        historicoTbody.innerHTML = '';

        historico.forEach(registro => {
            const row = document.createElement('tr');
            const dataFormatada = new Date(registro.data_acao).toLocaleString('pt-BR');
            const tipoAcao = registro.tipo_acao === 'CHECK_IN' ? 'Check-in' : 'Check-out';
            const equipamento = registro.equipamento_codigo ? `${registro.equipamento_codigo} ${registro.equipamento_nome ? '- ' + registro.equipamento_nome : ''}` : '-';
            const funcionario = registro.nome || '-';

            row.innerHTML = `
                <td>${dataFormatada}</td>
                <td>${tipoAcao}</td>
                <td>${equipamento}</td>
                <td>${funcionario}</td>
            `;

            historicoTbody.appendChild(row);
        });
    }

    function validarEquipamento(serie) {
        fetch('/active/public/index.php?action=validateEquipment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `serie=${encodeURIComponent(serie)}`
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                equipmentValid = false;
                btnConfirm.disabled = true;
                updateEquipmentStatus('danger', data.message);
                return;
            }

            const availableForCheckout = data.canCheckOut;
            const availableForCheckin = data.canCheckIn;
            const isValidForAction = pendingAction === 'checkin' ? availableForCheckin : availableForCheckout;
            const stateMessage = `Disponível para checkout: ${availableForCheckout ? 'Sim' : 'Não'} · Pode ser devolvido: ${availableForCheckin ? 'Sim' : 'Não'}`;

            if (isValidForAction) {
                equipmentValid = true;
                btnConfirm.disabled = false;
                const message = pendingAction === 'checkin'
                    ? 'Equipamento pronto para devolução.'
                    : 'Equipamento liberado para atribuição.';
                const label = pendingAction === 'checkin' ? 'Pronto' : 'Liberado';
                updateEquipmentStatus('success', `${message} ${stateMessage}`, data.equipamento, label);
            } else {
                equipmentValid = false;
                btnConfirm.disabled = true;
                const message = pendingAction === 'checkin'
                    ? 'Equipamento não está atribuído a um funcionário; não pode ser devolvido.'
                    : 'Equipamento já está com outra pessoa; não pode ser atribuído.';
                updateEquipmentStatus('danger', `${message} ${stateMessage}`, data.equipamento);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            equipmentValid = false;
            btnConfirm.disabled = true;
            updateEquipmentStatus('danger', 'Erro ao validar equipamento.');
        });
    }

    // Focus no scanner input ao carregar
    scannerInput.focus();
});
