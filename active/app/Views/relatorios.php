<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios & Estatísticas - Sistema de Gestão de Ativos</title>
    <link rel="stylesheet" href="/active/public/assets/css/style.css?v=2.1">
    <style>
        .relatorios-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 80px;
        }

        .relatorios-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #ffffff;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .relatorios-header h1 {
            color: #1d4ed8;
            font-size: 2rem;
            margin: 0;
        }

        .btn-voltar {
            background: #1d4ed8;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background 0.3s ease;
        }

        .btn-voltar:hover {
            background: #1e40af;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .section-title {
            color: #ffffff;
            font-size: 1.4rem;
            margin: 40px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1d4ed8;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.1);
            margin-bottom: 30px;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-container th {
            background: #f0f4f8;
            color: #0f172a;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e0e7ff;
        }

        .table-container td {
            padding: 14px 16px;
            border-bottom: 1px solid #e0e7ff;
            color: #0f172a;
        }

        .table-container tr:last-child td {
            border-bottom: none;
        }

        .table-container tr:hover {
            background: #f8fafc;
        }

        .tempo-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .relatorios-header {
                flex-direction: column;
                gap: 15px;
            }

            .relatorios-header h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .table-container {
                overflow-x: auto;
            }

            .table-container th,
            .table-container td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
        }
    </style>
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
            <button class="icon-btn" title="Dashboard" onclick="window.location='/active/public/index.php'">🏠</button>
            <button class="icon-btn" title="Relatórios">📊</button>
        </div>
    </header>

    <div class="relatorios-container">
        <div class="relatorios-header">
            <h1>📊 Relatórios & Estatísticas</h1>
            <button class="btn-voltar" onclick="window.location='/active/public/index.php'">← Voltar para Dashboard</button>
        </div>

        <!-- Estatísticas Principais -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_transacoes']; ?></div>
                <div class="stat-label">Total de Transações</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count(array_filter($stats['equipamentos_em_uso'], function($e) { return !empty($e['funcionario']); })); ?></div>
                <div class="stat-label">Equipamentos em Uso</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($stats['equipamentos_mais_usados']); ?></div>
                <div class="stat-label">Total de Equipamentos</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count(array_filter($stats['funcionarios_uso'], function($f) { return $f['total_acoes'] > 0; })); ?></div>
                <div class="stat-label">Funcionários Ativos</div>
            </div>
        </div>

        <!-- Equipamentos com Tempo de Uso -->
        <h2 class="section-title">⏱️ Tempo de Uso dos Equipamentos</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Código</th>
                        <th>Total de Check-outs</th>
                        <th>Total de Check-ins</th>
                        <th>Tempo Total de Uso</th>
                        <th>Última Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($equipmentUsage)): ?>
                        <?php foreach ($equipmentUsage as $eq): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($eq['nome']); ?></td>
                                <td><?php echo htmlspecialchars($eq['codigo']); ?></td>
                                <td><?php echo $eq['total_checkouts']; ?></td>
                                <td><?php echo $eq['total_checkins']; ?></td>
                                <td>
                                    <span class="tempo-badge">
                                        <?php echo $eq['tempo_uso_total'] ?? '00:00:00'; ?>
                                    </span>
                                </td>
                                <td><?php echo $eq['ultima_acao'] ? (new DateTime($eq['ultima_acao']))->format('d/m/Y H:i') : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">Nenhum equipamento cadastrado</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Equipamentos Mais Utilizados -->
        <h2 class="section-title">🔧 Equipamentos Mais Utilizados</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Código</th>
                        <th>Total de Uso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($stats['equipamentos_mais_usados'])): ?>
                        <?php foreach ($stats['equipamentos_mais_usados'] as $eq): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($eq['nome']); ?></td>
                                <td><?php echo htmlspecialchars($eq['codigo']); ?></td>
                                <td><?php echo $eq['total_uso']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="no-data">Nenhum dado disponível</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Funcionários com Maior Uso -->
        <h2 class="section-title">👥 Funcionários com Maior Uso</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Funcionário</th>
                        <th>Matrícula</th>
                        <th>Total de Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($stats['funcionarios_uso'])): ?>
                        <?php foreach ($stats['funcionarios_uso'] as $func): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($func['nome'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($func['matricula'] ?? ''); ?></td>
                                <td><?php echo $func['total_acoes']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="no-data">Nenhum dado disponível</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Equipamentos em Uso -->
        <h2 class="section-title">🚀 Equipamentos em Uso</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Código</th>
                        <th>Funcionário</th>
                        <th>Matrícula</th>
                        <th>Desde</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $em_uso = array_filter($stats['equipamentos_em_uso'], function($e) { 
                            return !empty($e['funcionario']); 
                        });
                        if (!empty($em_uso)): 
                    ?>
                        <?php foreach ($em_uso as $eq): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($eq['nome']); ?></td>
                                <td><?php echo htmlspecialchars($eq['codigo']); ?></td>
                                <td><?php echo htmlspecialchars($eq['funcionario']); ?></td>
                                <td><?php echo htmlspecialchars($eq['matricula']); ?></td>
                                <td><?php echo (new DateTime($eq['data_acao']))->format('d/m/Y H:i'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-data">Nenhum equipamento em uso</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="app-footer" style="margin-top: 60px;">
        <p>© 2026 Sistema de Gestão de Ativos. Versão 1.0.0</p>
    </footer>
</body>
</html>
