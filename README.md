<div align="center">
  <img src="cover.png?v=2" alt="RoomFlow Cover" width="100%" />

  <h1>🏨 RoomFlow</h1>
  <p><b>Hotel and guesthouse reservation, guest, and room management system built with PHP MVC and MySQL.</b></p>

  <p>
    <img src="https://img.shields.io/badge/PHP-MVC-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP MVC" />
    <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap" />
    <a href="https://da6-dev.github.io/roomflow/" target="_blank">
      <img src="https://img.shields.io/badge/Frontend%20Demo-2563EB?style=for-the-badge&logo=githubpages&logoColor=white" alt="Live Demo" />
    </a>
    <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License" />
    <a href="https://github.com/Da6-Dev/roomflow/actions/workflows/php-lint.yml"><img src="https://github.com/Da6-Dev/roomflow/actions/workflows/php-lint.yml/badge.svg" alt="PHP Lint" /></a>
  </p>
  <p><a href="README.en.md">🇺🇸 Read in English</a></p>
</div>

---

## 🏗️ Arquitetura (MVC)

```mermaid
flowchart LR
  U["Browser (Bootstrap)"] --> R["Router (index.php)"]
  R --> C["Controllers"]
  C --> V["Validators"]
  C --> M["Models"]
  M --> DB[("MySQL")]
  C --> VW["Views"]
  VW --> U
```

## 📋 Sobre o Projeto

O **RoomFlow** é um sistema desenvolvido para otimizar a gestão de reservas de quartos e controle de hóspedes em hotéis e pousadas. Com uma interface intuitiva, a plataforma permite o cadastro e gerenciamento de reservas, visualização da disponibilidade de quartos, capacidade do estabelecimento e serviços adicionais.

## ✨ Funcionalidades

- 📅 **Gestão de Reservas:** Cadastro e controle de reservas em tempo real.
- 👤 **Cadastro de Hóspedes:** Registro organizado de informações dos hóspedes.
- 🏨 **Disponibilidade de Quartos:** Visualização clara da ocupação e capacidade.
- ⚡ **Acesso Rápido:** Interface intuitiva para administradores e funcionários.
- 📊 **Relatórios e Análises:** Dados e métricas para apoio à gestão.

## 🛠️ Tecnologias Utilizadas

- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Backend:** PHP (arquitetura MVC)
- **Banco de Dados:** MySQL

## 🚀 Instalação e Uso Local

### 1. Clonar o repositório
```bash
git clone https://github.com/Da6-Dev/roomflow.git
cd roomflow
```

### 2. Configurar o servidor local e banco de dados
Use um ambiente com Apache/Nginx + PHP + MySQL (como **XAMPP** ou **Laragon**):
- Coloque os arquivos no diretório público do servidor (`htdocs` ou `www`).
- Importe o arquivo `roomflow.sql` no seu MySQL.

### 3. Acessar a aplicação
```text
http://localhost/roomflow/
```

> 💡 Quer apenas visualizar a interface? Confira a [demo estática do frontend](https://da6-dev.github.io/roomflow/).

## 📄 Licença

Este projeto está sob a licença [MIT](LICENSE).
