# Job Tracker - PHP 求職追蹤系統

一個用 PHP + MySQL 開發的求職申請管理系統, 讓你追蹤每一筆工作申請的進度。

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-green)

GitHub: [419vive/job-tracker](https://github.com/419vive/job-tracker)

## 功能特色

- 會員系統: 註冊 / 登入 / 登出, 密碼以 bcrypt hash 儲存
- 儀表板統計: 總申請數、各狀態數量
- CRUD 完整功能: 新增、查看、編輯、刪除
- Bootstrap 5 響應式介面
- REST API 端點: 可整合 Python / 前端
- GitHub Actions 自動 PHP 語法檢查
- Docker Compose: 不裝 MAMP 也能跑
- SQLite demo fallback: clone 後也能快速跑 PHP demo
- 匯入腳本: 可從 `jerry_job_hunt/data/applications.json` 產生匯入 SQL

## 面試 Demo 登入

- 後台入口: `/login.php`
- Demo 帳號: `demo`
- Demo 密碼: `demo1234`

## 快速開始: Zero Config PHP Demo

如果本機有 PHP:

```bash
php -S 127.0.0.1:8080 -t public
```

打開:

```text
http://127.0.0.1:8080/login.php
```

預設會使用 `data/job_tracker.sqlite` 當 demo database。

## 快速開始: MAMP / XAMPP MySQL

```bash
cp config/database.example.php config/database.php
# 編輯 config/database.php，把 driver 改成 mysql 並填入你的 DB 帳密

mysql -u root -p < sql/schema.sql
mysql -u root -p < sql/seed.sql
```

MAMP 預設網址:

```text
http://localhost:8888/job-tracker/public/index.php
```

預設測試帳號:

- 帳號: `demo`
- 密碼: `demo1234`

## 快速開始: Docker

```bash
docker compose up --build
```

打開:

```text
http://localhost:8080
```

MySQL 會開在本機 `3307`, 容器內 DB 帳密為:

- DB: `job_tracker`
- User: `job_tracker`
- Password: `job_tracker`
- Root password: `root`

## 從既有 jerry_job_hunt 匯入

預設只匯入來源資料中有 `submitted_at` 的申請, 避免把 kit-ready 誤當成已投遞。

```bash
python3 scripts/import_jerry_job_hunt.py > /tmp/jerry_job_hunt_import.sql
mysql -u root -p job_tracker < /tmp/jerry_job_hunt_import.sql
```

如果你只是要把所有 kit-ready / outreach / blocked 工作紀錄也搬進本地測試系統:

```bash
python3 scripts/import_jerry_job_hunt.py --include-unsubmitted > /tmp/jerry_job_hunt_import_all.sql
```

## API 用法

```bash
# 取得所有申請: 需先登入並帶 PHPSESSID
curl http://localhost:8080/api/applications.php \
  --cookie "PHPSESSID=xxx"

# 新增申請
curl -X POST http://localhost:8080/api/applications.php \
  -H "Content-Type: application/json" \
  --cookie "PHPSESSID=xxx" \
  -d '{"company":"Apple","position":"Engineer","applied_date":"2026-05-20"}'
```

## 專案結構

```text
job-tracker/
├── .github/workflows/php-ci.yml
├── config/
├── docker/
├── public/
│   └── api/
├── includes/
├── scripts/
├── sql/
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## 未來規劃

- [ ] 加入面試時間提醒
- [ ] 履歷檔案上傳
- [ ] 申請信件模板管理
- [ ] 匯出 CSV / PDF 報表
- [ ] 更完整的 API token 驗證

## License

MIT © 2026 [Jerry Lai](https://github.com/419vive)
