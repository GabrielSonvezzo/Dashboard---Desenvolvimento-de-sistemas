# 💳 MyWallet — Gestão Financeira Pessoal

> Sistema web de controle financeiro desenvolvido em **PHP puro** — sem frameworks, sem banco de dados, arquitetura limpa e segura.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-Design%20System-1572B6?style=flat-square&logo=css3)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## ✨ Funcionalidades

- 🔐 **Autenticação segura** com bcrypt (`password_hash` / `password_verify`)
- 📊 **Dashboard em tempo real** — Total Receitas, Despesas e Saldo calculados dinamicamente
- 📋 **Histórico completo** com remoção individual de transações
- 💡 **Análise percentual** de cada despesa frente ao total geral
- 🔒 **Controle de acesso** — páginas protegidas por sessão PHP
- 🗑️ **Zerar mês** com confirmação de segurança
- 📱 **Design responsivo** — funciona em desktop e mobile

---

## 🏗️ Arquitetura

```
mywallet/
├── login.php           → Autenticação do usuário (POST + password_verify)
├── index.php           → Dashboard principal (PROTEGIDO)
├── historico.php       → Histórico de transações (PROTEGIDO)
├── logout.php          → Encerramento seguro da sessão
├── funcoes.php         → Funções auxiliares reutilizáveis
├── session_init.php    → Inicialização centralizada da sessão
└── includes/
    ├── header.php      → <head> HTML + Design System CSS
    ├── navbar.php      → Barra de navegação responsiva
    └── footer.php      → Rodapé + fechamento HTML
```

**Separação de responsabilidades (MVC-like):**
- **Model**: Array `$_SESSION['transacoes']` com persistência entre páginas
- **Controller**: Lógica de negócio em `funcoes.php`
- **View**: Templates PHP em cada página + `includes/`

---

## 🛠️ Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP 8.x | Backend, lógica, sessões, segurança |
| `$_SESSION` | Persistência de dados entre páginas |
| `password_hash()` / `password_verify()` | Autenticação segura |
| CSS Custom Properties | Design System centralizado |
| Google Fonts (Sora + DM Sans) | Tipografia premium |

---

## 🚀 Como rodar localmente

### Pré-requisitos
- PHP 8.0+ instalado
- XAMPP, Laragon, WAMP ou servidor embutido do PHP

### Com XAMPP
1. Clone na pasta `htdocs/mywallet`
2. Inicie o Apache no XAMPP
3. Acesse: `http://localhost/mywallet/login.php`

---

## 🔑 Credenciais de acesso

| Usuário | Senha    |
|---------|----------|
| `admin` | `admin123` |
| `aluno` | `senha456` |

> ⚠️ Em produção, as credenciais estariam em banco de dados com hash persistente.

---

## 🔒 Segurança implementada

| Técnica | Proteção |
|---|---|
| `password_hash()` bcrypt | Senhas nunca em texto puro |
| `htmlspecialchars()` | Proteção contra XSS |
| `verificarAutenticacao()` | Proteção de rotas |
| `session_destroy()` | Logout seguro |
| `exit()` após redirects | Previne execução indevida |

---

## 📸 Screenshots

> *Dashboard limpo e responsivo, histórico com análise percentual, login com design premium.*

---

## 👥 Autor

**[GABRIEL EDUARDO SONVEZZO ]**
Projeto Acadêmico — Disciplina de Desenvolvimento de Sistemas Web — PHP

---

## 📄 Licença

MIT License — livre para uso educacional e pessoal.
