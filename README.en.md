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
  </p>

  <p><a href="README.md">🇧🇷 Ler em Português</a></p>
</div>

---

## 🏗️ Architecture (MVC)

```mermaid
flowchart LR
  U["Browser\n(HTML / CSS / JS / Bootstrap)"] --> R["Router\n(index.php + router/)"]
  R --> C["Controllers\n(controllers/)"]
  C --> V["Validators\n(validators/)"]
  C --> M["Models\n(models/)"]
  M --> DB[("MySQL\n(roomflow.sql)")]
  C --> VW["Views\n(views/)"]
  VW --> U
```

## ✨ Features

- 📅 **Reservation Management:** Real-time booking registration and tracking.
- 👤 **Guest Records:** Organized guest registration and lookup.
- 🏨 **Room Availability:** Clear view of occupancy and capacity.
- 📊 **Reports & Analytics:** Metrics to support management decisions.

## 🚀 Local Setup

```bash
git clone https://github.com/Da6-Dev/roomflow.git
cd roomflow
```
Place the project in your Apache/Nginx PHP root (`htdocs` or `www`), import `roomflow.sql` into MySQL, and visit `http://localhost/roomflow/`.

> 💡 Want a quick preview? Check out the [static frontend demo](https://da6-dev.github.io/roomflow/).

## 📄 License

Licensed under the [MIT](LICENSE) License.
