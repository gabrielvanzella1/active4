# Sistema de Gestão de Ativos - Asset Management System

## 📋 Descrição do Projeto

Sistema completo de gestão de ativos de TI para empresas de logística. Desenvolvido em **PHP 7+** com arquitetura **MVC** padrão, banco de dados **MySQL**, e interface web responsiva.

Refatoração atual: Sistema de check-in/check-out baseado em **matrícula de funcionário** com modal de confirmação e histórico de ações.

---

## 🚀 Setup Rápido - Laragon

### 1. Verificar se o Laragon está rodando
```bash
# O Laragon cria automaticamente um servidor local
# Acesse: http://localhost/ para ver os projetos
```

### 2. Criar banco de dados e executar schema

#### Opção 1: MySQL CLI
```bash
# Abra o terminal do Laragon (Terminal > MySQL)
mysql -u root < database/schema.sql
mysql -u root sistema_ativos < database/seeds.sql
```

#### Opção 2: phpMyAdmin (Visual)
1. Acesse `http://localhost/phpmyadmin/`
2. Clique em "Importar"
3. Selecione `database/schema.sql`
4. Execute
5. Repita para `database/seeds.sql`

### 3. Acessar o projeto

```
http://localhost/active/public/
```

### 4. Testar com matrícula de teste
Use uma das matrículas abaixo:
- `001` - João Silva (Desenvolvedor)
- `002` - Maria Santos (Analista)
- `003` - Pedro Oliveira (Gerente)
- `004` - Ana Costa (Vendedor)
- `005` - Carlos Pereira (Suporte)

---

## 📋 Novo Sistema de Matrícula (Refatorado)

### Fluxo de Uso
1. **Entrada de Matrícula**: Digitar ou escanear matrícula do funcionário
2. **Confirmação**: Sistema exibe nome do funcionário
3. **Ação**: Clicar "Check-in" ou "Check-out"
4. **Modal de Confirmação**: Confirmar a ação
5. **Histórico**: Sistema atualiza o histórico automaticamente

### Campos da Dashboard
- **Campo de Matrícula**: Input para digitar/escanear matrícula
- **Informações do Funcionário**: Exibe nome e matrícula (após digitar)
- **Botões de Ação**: Check-in e Check-out (aparecem após matrícula válida)
- **Última Ação**: Mostra o último check-in/out
- **Histórico**: Tabela com últimos 15 registros

---

## 📁 Estrutura do Projeto

```
active/
├── public/
│   ├── index.php              # Entry point
│   └── assets/
│       ├── css/
│       │   └── style.css       # Estilos principais
│       ├── js/
│       │   └── dashboard.js    # Lógica da dashboard
│       └── images/             # Imagens e ícones
│
├── app/
│   ├── Controllers/
│   │   └── HomeController.php  # Controlador principal
│   ├── Models/
│   │   ├── Database.php        # Classe base de DB
│   │   ├── Equipment.php       # Modelo de equipamentos
│   │   └── User.php            # Modelo de usuários/funcionários
│   └── Views/
│       └── dashboard.php       # View principal
│
├── config/
│   └── config.php              # Configurações gerais
│
├── database/
│   ├── schema.sql              # Schema do banco de dados
│   └── seeds.sql               # Dados de teste
│
└── README.md                   # Este arquivo
```

## 🔧 Configuração do Banco de Dados

### Arquivo: `config/config.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Laragon padrão sem senha
define('DB_NAME', 'sistema_ativos');
define('DB_PORT', 3306);
```

### Tabelas Principais
1. **funcionarios** - Dados dos funcionários (com matrícula)
2. **usuarios_sistema** - Usuários do sistema
3. **equipamentos** - Lista de ativos
4. **rastreamento_uso** - Histórico de check-in/out
5. **uso_diario** - Registro diário

---

## 🔄 Fluxo de Check-in/Check-out

```
1. Usuário digita matrícula
   ↓
2. Sistema verifica matrícula no banco (funcionarios)
   ↓
3. Se válida, exibe dados do funcionário
   ↓
4. Usuário clica Check-in ou Check-out
   ↓
5. Modal de confirmação aparece
   ↓
6. Usuário confirma
   ↓
7. Sistema registra em rastreamento_uso
   ↓
8. Notificação de sucesso
   ↓
9. Histórico atualizado
```

---

## 📊 Endpoints (Rotas)

| Rota | Método | Descrição |
|------|--------|-----------|
| `/public/index.php?action=index` | GET | Dashboard principal |
| `/public/index.php?action=checkin` | POST | Registrar check-in |
| `/public/index.php?action=checkout` | POST | Registrar check-out |
| `/public/index.php?action=historico` | POST | Carregar histórico |

### Exemplo de Request (Check-in)
```javascript
fetch('/active/public/index.php?action=checkin', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: 'matricula=001'
})
```

---

## 🎨 Estilos e Responsividade

- **CSS Moderno**: Variáveis CSS e Grid Layout
- **Breakpoints**: 
  - Desktop: > 1200px
  - Tablet: 768px - 1200px
  - Mobile: < 768px
- **Animações**: Modais com transições suaves
- **Temas**: Cores organizadas por tipo (sucesso, perigo, info)

---

## ⚠️ Troubleshooting

### Banco de dados não conecta
```
Verificar em config/config.php:
- DB_HOST = localhost
- DB_USER = root
- DB_PASS = "" (vazio no Laragon)
- DB_NAME = sistema_ativos
```

### Matrícula não funciona
```
1. Verificar se a matrícula existe em funcionarios table
2. Verificar se o funcionário tem status = 'ATIVO'
3. Verificar o console do navegador (F12) para erros
```

### Arquivo não encontrado
```
Certificar que a URL é:
http://localhost/active/public/

Não é:
http://localhost/active/
```

---

## 📝 Próximas Implementações

- [ ] Autenticação de usuários
- [ ] Filtros de data no histórico
- [ ] Exportar dados em PDF
- [ ] Notificações por email
- [ ] Integração com barcode scanner
- [ ] Dashboard administrativa
- [ ] Relatórios avançados

---

## 👤 Autor

Desenvolvido para Sistema de Gestão de Ativos - 2026
│   ├── Models/
│   │   ├── Database.php        # Classe de conexão
│   │   ├── Equipment.php       # Modelo de equipamentos
│   │   └── ...
│   └── Views/
│       ├── dashboard.php       # Tela principal
│       └── ...
│
├── config/
│   └── config.php              # Configurações gerais
│
├── database/
│   ├── schema.sql              # Schema do banco de dados
│   ├── migrations/             # Migrações (futuro)
│   └── seeds/                  # Seeds (futuro)
│
└── README.md                   # Este arquivo
```

---

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: MVC padrão (custom)
- **Servidor Web**: Apache com mod_rewrite

---

## ⚙️ Instalação e Configuração

### 1. Pré-requisitos
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Apache com mod_rewrite ativado
- Extensões PHP: mysqli, json

### 2. Configurar Banco de Dados

```bash
# Abra o MySQL e execute:
mysql -u root -p < database/schema.sql
```

Ou acesse `database/schema.sql` e execute manualmente no seu cliente MySQL.

### 3. Configurar Aplicação

Edite `config/config.php` com suas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'sistema_ativos');
```

### 4. Configurar Virtual Host (Apache)

```apache
<VirtualHost *:80>
    ServerName active.local
    DocumentRoot /caminho/para/active/public
    
    <Directory /caminho/para/active/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Adicione ao `hosts` do seu sistema:
```
127.0.0.1   active.local
```

### 5. Acessar o Sistema

Abra no navegador:
```
http://active.local
ou
http://localhost/active/public
```

---

## 📊 Bases de Dados do Sistema

### 1. **equipamentos**
   - Lista completa de equipamentos cadastrados
   - Modelo, serial, localização, status

### 2. **funcionarios**
   - Dados dos colaboradores
   - Departamento, cargo, contato

### 3. **usuarios_sistema**
   - Usuários que acessam o sistema
   - Login, permissões, status

### 4. **rastreamento_uso**
   - Histórico de check-in/check-out
   - Todos os acessos e movimentações

### 5. **uso_diario**
   - Registro diário de utilização
   - Hora de uso, duração, localização

### 6. **transferencias**
   - Histórico de transferências entre filiais
   - Status, data de entrega

### 7. **manutencao_equipamentos**
   - Manutenções preventivas e corretivas
   - Próximas datas de manutenção

### 8. **equipamentos_descartados**
   - Histórico de equipamentos inutilizados
   - Motivo e data de descarte

---

## 🚀 Como Usar - Check-in & Check-out

1. **Acesse a tela principal** (Dashboard)
2. **Aponte o leitor de código de barras/QR code** para o equipamento
3. **O código aparecerá** no campo de input
4. **Clique em Check-in ou Check-out** (ou pressione Enter)
5. **Confirme a ação** no modal que aparecerá
6. **Resultado será exibido** na seção "Última Ação"

### Atalhos de Teclado
- `Enter` - Confirma a ação após escanear o código

---

## 🔄 Fluxo de Desenvolvimento

```
Fase 1 ✅ → Fase 2 → Fase 3 → Fase 4 → Fase 5 → Fase 6 → Fase 7
Check-in   Usuários  Equipam.  Transfer.  Rastre.  Manuten.  Relat.
```

Cada fase será desenvolvida incrementalmente com testes completos.

---

## 📝 Notas Importantes

- **Sem autenticação inicial**: Sistema começa sem login para simplificar a apresentação
- **Usuário padrão**: Operador Teste (ID: 1) para testes iniciais
- **Dados de teste**: Equipamentos de exemplo já inseridos no banco
- **Responsividade**: Interface funciona em desktop, tablet e mobile

---

## 🔐 Segurança (Próximas Fases)

- [ ] Implementar autenticação de usuários
- [ ] Validação de permissões por funcionalidade
- [ ] Proteção contra SQL Injection
- [ ] Validação de CSRF
- [ ] Log de auditoria de ações
- [ ] Criptografia de senhas (bcrypt)

---

## 📞 Suporte e Contato

Para dúvidas ou sugestões sobre o desenvolvimento, entre em contato com a equipe de TI.

---

**Versão**: 1.0.0  
**Última Atualização**: Maio de 2026  
**Status**: Em Desenvolvimento
