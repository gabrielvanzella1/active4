-- SQLite Schema para Sistema de Gestão de Ativos

-- TABELA: FUNCIONARIOS
CREATE TABLE IF NOT EXISTS funcionarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    matricula VARCHAR(50) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    telefone VARCHAR(20),
    departamento VARCHAR(100),
    cargo VARCHAR(100),
    data_admissao DATE,
    status TEXT DEFAULT 'ATIVO' CHECK(status IN ('ATIVO', 'INATIVO')),
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABELA: USUARIOS_SISTEMA
CREATE TABLE IF NOT EXISTS usuarios_sistema (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    funcionario_id INTEGER NOT NULL,
    login VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255),
    nivel_permissao TEXT DEFAULT 'OPERADOR' CHECK(nivel_permissao IN ('ADMIN', 'SUPERVISOR', 'OPERADOR')),
    status TEXT DEFAULT 'ATIVO' CHECK(status IN ('ATIVO', 'INATIVO')),
    ultimo_acesso DATETIME,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
);

-- TABELA: EQUIPAMENTOS
CREATE TABLE IF NOT EXISTS equipamentos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    codigo VARCHAR(100) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    modelo VARCHAR(255),
    serie VARCHAR(255) UNIQUE,
    marca VARCHAR(100),
    tipo VARCHAR(100),
    data_aquisicao DATE,
    valor_aquisicao DECIMAL(10, 2),
    localizacao_atual VARCHAR(255),
    status TEXT DEFAULT 'ATIVO' CHECK(status IN ('ATIVO', 'INATIVO', 'MANUTENCAO', 'DESCARTADO')),
    usuario_responsavel_id INTEGER,
    observacoes TEXT,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABELA: RASTREAMENTO_USO
CREATE TABLE IF NOT EXISTS rastreamento_uso (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    equipamento_id INTEGER,
    usuario_id INTEGER,
    tipo_acao TEXT NOT NULL CHECK(tipo_acao IN ('CHECK_IN', 'CHECK_OUT', 'TRANSFERENCIA', 'MANUTENCAO')),
    localizacao_acao VARCHAR(255),
    observacoes TEXT,
    data_acao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios_sistema(id)
);

-- TABELA: USO_DIARIO
CREATE TABLE IF NOT EXISTS uso_diario (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    equipamento_id INTEGER NOT NULL,
    usuario_id INTEGER,
    data_uso DATE NOT NULL,
    hora_inicio TIME,
    hora_fim TIME,
    tempo_utilizacao INTEGER,
    localizacao VARCHAR(255),
    observacoes TEXT,
    data_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios_sistema(id)
);

-- ÍNDICES
CREATE INDEX IF NOT EXISTS idx_equipamento ON rastreamento_uso(equipamento_id);
CREATE INDEX IF NOT EXISTS idx_usuario ON rastreamento_uso(usuario_id);
CREATE INDEX IF NOT EXISTS idx_data ON rastreamento_uso(data_acao);
CREATE INDEX IF NOT EXISTS idx_funcionario_matricula ON funcionarios(matricula);
CREATE INDEX IF NOT EXISTS idx_usuario_login ON usuarios_sistema(login);
