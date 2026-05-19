-- ===============================================
-- SISTEMA DE GESTÃO DE ATIVOS
-- Database Schema
-- ===============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS sistema_ativos;
USE sistema_ativos;

-- ===============================================
-- TABELA: EQUIPAMENTOS
-- Armazena todos os equipamentos cadastrados
-- ===============================================
CREATE TABLE IF NOT EXISTS equipamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(100) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    modelo VARCHAR(255),
    serie VARCHAR(255) UNIQUE,
    marca VARCHAR(100),
    tipo VARCHAR(100),
    data_aquisicao DATE,
    valor_aquisicao DECIMAL(10, 2),
    localizacao_atual VARCHAR(255),
    status ENUM('ATIVO', 'INATIVO', 'MANUTENCAO', 'DESCARTADO') DEFAULT 'ATIVO',
    usuario_responsavel_id INT,
    observacoes TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ===============================================
-- TABELA: FUNCIONARIOS
-- Armazena os dados dos funcionários
-- ===============================================
CREATE TABLE IF NOT EXISTS funcionarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    matricula VARCHAR(50) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    telefone VARCHAR(20),
    departamento VARCHAR(100),
    cargo VARCHAR(100),
    data_admissao DATE,
    status ENUM('ATIVO', 'INATIVO') DEFAULT 'ATIVO',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ===============================================
-- TABELA: USUARIOS_SISTEMA
-- Usuários que acessam o sistema
-- ===============================================
CREATE TABLE IF NOT EXISTS usuarios_sistema (
    id INT PRIMARY KEY AUTO_INCREMENT,
    funcionario_id INT NOT NULL,
    login VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255),
    nivel_permissao ENUM('ADMIN', 'SUPERVISOR', 'OPERADOR') DEFAULT 'OPERADOR',
    status ENUM('ATIVO', 'INATIVO') DEFAULT 'ATIVO',
    ultimo_acesso TIMESTAMP,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
);

-- ===============================================
-- TABELA: RASTREAMENTO_USO
-- Registra todas as ações de check-in/checkout
-- ===============================================
CREATE TABLE IF NOT EXISTS rastreamento_uso (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipamento_id INT NOT NULL,
    usuario_id INT,
    tipo_acao ENUM('CHECK_IN', 'CHECK_OUT', 'TRANSFERENCIA', 'MANUTENCAO') NOT NULL,
    localizacao_acao VARCHAR(255),
    observacoes TEXT,
    data_acao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios_sistema(id),
    INDEX idx_equipamento (equipamento_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_data (data_acao)
);

-- ===============================================
-- TABELA: USO_DIARIO
-- Registro diário de utilização de equipamentos
-- ===============================================
CREATE TABLE IF NOT EXISTS uso_diario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipamento_id INT NOT NULL,
    usuario_id INT,
    data_uso DATE NOT NULL,
    hora_inicio TIME,
    hora_fim TIME,
    tempo_utilizacao INT COMMENT 'em minutos',
    localizacao VARCHAR(255),
    observacoes TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios_sistema(id),
    INDEX idx_equipamento_data (equipamento_id, data_uso)
);

-- ===============================================
-- TABELA: TRANSFERENCIAS
-- Histórico de transferências entre filiais
-- ===============================================
CREATE TABLE IF NOT EXISTS transferencias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipamento_id INT NOT NULL,
    usuario_origem_id INT,
    filial_origem VARCHAR(255),
    filial_destino VARCHAR(255),
    data_transferencia TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_recebimento TIMESTAMP,
    usuario_recebimento_id INT,
    motivo VARCHAR(255),
    observacoes TEXT,
    status ENUM('PENDENTE', 'ENTREGUE', 'CANCELADA') DEFAULT 'PENDENTE',
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_origem_id) REFERENCES usuarios_sistema(id),
    FOREIGN KEY (usuario_recebimento_id) REFERENCES usuarios_sistema(id)
);

-- ===============================================
-- TABELA: MANUTENCAO_EQUIPAMENTOS
-- Registra manutenções preventivas e corretivas
-- ===============================================
CREATE TABLE IF NOT EXISTS manutencao_equipamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipamento_id INT NOT NULL,
    tipo_manutencao ENUM('PREVENTIVA', 'CORRETIVA') NOT NULL,
    descricao TEXT NOT NULL,
    data_manutencao DATE NOT NULL,
    data_conclusao DATE,
    tecnicos_responsaveis VARCHAR(255),
    custo DECIMAL(10, 2),
    proxima_manutencao DATE,
    status ENUM('AGENDADA', 'EM_PROGRESSO', 'CONCLUIDA') DEFAULT 'AGENDADA',
    observacoes TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id)
);

-- ===============================================
-- TABELA: EQUIPAMENTOS_DESCARTADOS
-- Histórico de equipamentos descartados
-- ===============================================
CREATE TABLE IF NOT EXISTS equipamentos_descartados (
    id INT PRIMARY KEY AUTO_INCREMENT,
    equipamento_id INT NOT NULL,
    motivo_descarte VARCHAR(255),
    data_descarte DATE NOT NULL,
    usuario_descarte_id INT,
    valor_residual DECIMAL(10, 2),
    observacoes TEXT,
    documentacao_descarte VARCHAR(255),
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_descarte_id) REFERENCES usuarios_sistema(id)
);

-- ===============================================
-- ÍNDICES PARA OTIMIZAÇÃO
-- ===============================================
CREATE INDEX idx_equipamento_codigo ON equipamentos(codigo);
CREATE INDEX idx_equipamento_status ON equipamentos(status);
CREATE INDEX idx_funcionario_nome ON funcionarios(nome);
CREATE INDEX idx_usuario_login ON usuarios_sistema(login);
CREATE INDEX idx_rastreamento_data ON rastreamento_uso(data_acao);

-- ===============================================
-- DADOS DE TESTE (Opcional)
-- ===============================================

-- Inserir funcionários de teste
INSERT INTO funcionarios (matricula, nome, email, telefone, departamento, cargo, data_admissao, status) VALUES
('001', 'João Silva', 'joao.silva@empresa.com', '11999999999', 'TI', 'Desenvolvedor', '2023-01-15', 'ATIVO'),
('002', 'Maria Santos', 'maria.santos@empresa.com', '11988888888', 'TI', 'Analista', '2023-02-20', 'ATIVO'),
('003', 'Pedro Oliveira', 'pedro.oliveira@empresa.com', '11977777777', 'Administrativo', 'Gerente', '2022-12-01', 'ATIVO');

-- Inserir usuários do sistema de teste
INSERT INTO usuarios_sistema (funcionario_id, login, senha, nivel_permissao, status) VALUES
(1, 'joao.silva', 'senha123', 'OPERADOR', 'ATIVO'),
(2, 'maria.santos', 'senha123', 'OPERADOR', 'ATIVO'),
(3, 'pedro.oliveira', 'senha123', 'SUPERVISOR', 'ATIVO');

-- Inserir equipamentos de teste
INSERT INTO equipamentos (codigo, nome, modelo, serie, marca, tipo, data_aquisicao, valor_aquisicao, localizacao_atual, status, usuario_responsavel_id) VALUES
('EQP-001', 'Notebook Dell', 'Inspiron 15', 'SN12345', 'Dell', 'Notebook', '2023-01-10', 4500.00, 'Sala TI', 'ATIVO', 1),
('EQP-002', 'Monitor LG', '24 polegadas', 'SN23456', 'LG', 'Monitor', '2023-01-10', 800.00, 'Sala TI', 'ATIVO', 2),
('EQP-003', 'Teclado Logitech', 'MK270', 'SN34567', 'Logitech', 'Periférico', '2023-02-15', 150.00, 'Sala TI', 'ATIVO', 1);
