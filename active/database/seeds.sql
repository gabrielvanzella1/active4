-- ===============================================
-- SEEDS - Dados de teste para o sistema
-- ===============================================

-- Inserir funcionários de teste
INSERT INTO funcionarios (matricula, nome, email, telefone, departamento, cargo, data_admissao, status) VALUES
('001', 'João Silva', 'joao.silva@empresa.com', '11999999999', 'TI', 'Desenvolvedor', '2023-01-15', 'ATIVO'),
('002', 'Maria Santos', 'maria.santos@empresa.com', '11988888888', 'TI', 'Analista', '2023-02-20', 'ATIVO'),
('003', 'Pedro Oliveira', 'pedro.oliveira@empresa.com', '11977777777', 'Administrativo', 'Gerente', '2022-12-01', 'ATIVO'),
('004', 'Ana Costa', 'ana.costa@empresa.com', '11966666666', 'Vendas', 'Vendedor', '2023-03-10', 'ATIVO'),
('005', 'Carlos Pereira', 'carlos.pereira@empresa.com', '11955555555', 'TI', 'Suporte', '2023-04-05', 'ATIVO');

-- Inserir usuários do sistema (com funcionário_id baseado nos IDs acima)
INSERT INTO usuarios_sistema (funcionario_id, login, senha, nivel_permissao, status) VALUES
(1, 'joao.silva', 'senha123', 'OPERADOR', 'ATIVO'),
(2, 'maria.santos', 'senha123', 'OPERADOR', 'ATIVO'),
(3, 'pedro.oliveira', 'senha123', 'SUPERVISOR', 'ATIVO'),
(4, 'ana.costa', 'senha123', 'OPERADOR', 'ATIVO'),
(5, 'carlos.pereira', 'senha123', 'ADMIN', 'ATIVO');

-- Inserir equipamentos de teste
INSERT INTO equipamentos (codigo, nome, modelo, serie, marca, tipo, data_aquisicao, valor_aquisicao, localizacao_atual, status, usuario_responsavel_id) VALUES
('EQP-001', 'Notebook Dell', 'Inspiron 15', 'SN12345', 'Dell', 'Notebook', '2023-01-10', 4500.00, 'Sala TI', 'ATIVO', 1),
('EQP-002', 'Monitor LG', '24 polegadas', 'SN23456', 'LG', 'Monitor', '2023-01-10', 800.00, 'Sala TI', 'ATIVO', 2),
('EQP-003', 'Teclado Logitech', 'MK270', 'SN34567', 'Logitech', 'Periférico', '2023-02-15', 150.00, 'Sala TI', 'ATIVO', 1),
('EQP-004', 'Mouse Logitech', 'M705', 'SN45678', 'Logitech', 'Periférico', '2023-02-15', 100.00, 'Sala TI', 'ATIVO', 2),
('EQP-005', 'Headset Gamer', 'HyperX Cloud', 'SN56789', 'Kingston', 'Periférico', '2023-03-20', 350.00, 'Sala TI', 'ATIVO', 3);

-- Inserir alguns registros de histórico de teste
INSERT INTO rastreamento_uso (equipamento_id, usuario_id, tipo_acao, data_acao) VALUES
(1, 1, 'CHECK_IN', NOW() - INTERVAL 1 DAY),
(1, 1, 'CHECK_OUT', NOW() - INTERVAL 1 DAY + INTERVAL 2 HOUR),
(2, 2, 'CHECK_IN', NOW() - INTERVAL 1 DAY),
(2, 2, 'CHECK_OUT', NOW() - INTERVAL 1 DAY + INTERVAL 3 HOUR),
(1, 1, 'CHECK_IN', NOW() - INTERVAL 2 HOUR),
(3, 1, 'CHECK_IN', NOW() - INTERVAL 30 MINUTE),
(4, 2, 'CHECK_IN', NOW() - INTERVAL 20 MINUTE);
