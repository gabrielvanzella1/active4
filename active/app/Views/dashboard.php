<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Ativos v2.0</title>
    <link rel="stylesheet" href="/active/public/assets/css/style.css?v=2.1">
</head>
<body>
    <header class="topbar">
        <div class="topbar-left">
            <div class="avatar">O</div>
            <div>
                <span class="topbar-label">Operador</span>
                <strong>Usuário ativo</strong>
            </div>
        </div>
        <div class="topbar-center"></div>
        <div class="topbar-right">
            <button class="icon-btn" title="Dashboard">🏠</button>
            <button class="icon-btn" title="Relatórios">📊</button>
        </div>
    </header>

    <main class="container">
        <section class="panel panel-checkin">
            <div class="panel-header">
                <div>
                    <h1>Check-in &amp; Check-out</h1>
                    <p>Insira a matrícula do funcionário e pressione Enter para buscar</p>
                </div>
                <span class="status-badge active">Ativo</span>
            </div>

            <div class="panel-body">
                <div class="form-group">
                    <label for="matricula-input">Matrícula do funcionário</label>
                    <input type="text" id="matricula-input" placeholder="Ex: MAT001" autofocus>
                </div>

                <div id="funcionario-info" class="funcionario-card hidden">
                    <div>
                        <span class="label">Funcionário</span>
                        <strong id="funcionario-nome">-</strong>
                    </div>
                    <div>
                        <span class="label">Matrícula</span>
                        <p id="funcionario-matricula">-</p>
                    </div>
                </div>

                <div class="actions-row">
                    <button class="btn btn-checkin" id="btn-checkin">Check-in</button>
                    <button class="btn btn-checkout" id="btn-checkout">Check-out</button>
                </div>

                <div class="status-panel">
                    <h2>Última Ação</h2>
                    <div id="last-action-box" class="status-box">Nenhuma ação registrada</div>
                </div>
            </div>
        </section>

        <section class="panel panel-history">
            <div class="panel-header">
                <h2>Histórico Recente</h2>
            </div>
            <div class="historico-box">
                <table class="historico-table">
                    <thead>
                        <tr>
                            <th>Data/Hora</th>
                            <th>Ação</th>
                            <th>Equipamento</th>
                            <th>Funcionário</th>
                        </tr>
                    </thead>
                    <tbody id="historico-tbody">
                        <tr>
                            <td colspan="4" class="no-data">Nenhum registro de ações</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel panel-modules">
            <div class="panel-header">
                <h2>Módulos do Sistema</h2>
            </div>
            <div class="modules-grid">
                <div class="module-card">
                    <div class="module-icon">👥</div>
                    <h3>Cadastro de Usuários</h3>
                    <p>Gerencie todos os usuários do sistema com diferentes níveis de permissão.</p>
                    <div class="status-badge develop">Em Desenvolvimento</div>
                </div>
                <div class="module-card">
                    <div class="module-icon">💻</div>
                    <h3>Tela de Equipamentos</h3>
                    <p>Registre todos os equipamentos com detalhes completos de modelo, serial e local.</p>
                    <div class="status-badge develop">Em Desenvolvimento</div>
                </div>
                <div class="module-card">
                    <div class="module-icon">↔️</div>
                    <h3>Transferência de Filiais</h3>
                    <p>Controle a movimentação de equipamentos entre diferentes locais.</p>
                    <div class="status-badge develop">Em Desenvolvimento</div>
                </div>
                <div class="module-card">
                    <div class="module-icon">📊</div>
                    <h3>Rastreamento de Uso</h3>
                    <p>Monitore o uso de equipamentos por usuário e identifique padrões.</p>
                    <div class="status-badge develop">Em Desenvolvimento</div>
                </div>
                <div class="module-card">
                    <div class="module-icon">🔧</div>
                    <h3>Manutenção de Equipamentos</h3>
                    <p>Registre manutenções preventivas ou corretivas com histórico completo.</p>
                    <div class="status-badge develop">Em Desenvolvimento</div>
                </div>
                <div class="module-card" onclick="window.location='/active/public/index.php?action=relatorios'" style="cursor: pointer;">
                    <div class="module-icon">🧾</div>
                    <h3>Relatórios</h3>
                    <p>Gere relatórios detalhados sobre equipamentos, uso e manutenção.</p>
                    <div class="status-badge active">Ativo</div>
                </div>
            </div>
        </section>
    </main>

    <footer class="app-footer">
        <p>© 2026 Sistema de Gestão de Ativos. Versão 1.0.0</p>
    </footer>

    <div id="confirmation-modal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-title">Confirmar ação</h2>
                <button class="close-btn" id="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p id="modal-message">Digite a série do equipamento para confirmar.</p>
                <div class="form-group">
                    <label for="modal-serie-input">Código ou Série do Equipamento</label>
                    <input type="text" id="modal-serie-input" placeholder="Ex: EQP-001 ou SN12345" required autocomplete="off">
                </div>
                <div id="equipment-status" class="equipment-status hidden">
                    <span id="equipment-status-label" class="status-pill"></span>
                    <p id="equipment-status-text" class="validation-text">Digite o código ou série para validar o equipamento.</p>
                </div>
                <div class="modal-employee">
                    <strong id="funcionario-display">Funcionário: -</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="btn-cancel">Cancelar</button>
                <button class="btn btn-primary" id="btn-confirm">Confirmar</button>
            </div>
        </div>
    </div>

    <script src="/active/public/assets/js/main.js?v=2.1"></script>
</body>
</html>
