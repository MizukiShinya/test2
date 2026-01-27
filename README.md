# アプリケーション名
Laravel 勤怠アプリケーション

## 環境構築

### 1. リポジトリをクローン

```bash
git clone https://github.com/MizukiShinya/test2.git
cd test2
```

### 2. Dockerコンテナを起動して動作確認

```bash
docker-compose up -d --build
```

**重要**: 
この時点で4つのコンテナ（nginx、php、mysql、phpmyadmin）がすべて「Up」状態になっていることを確認してください。

### 3. 依存関係のインストール

```bash
docker compose exec php composer install
```

### 4. 環境変数ファイルの作成

```bash
docker compose exec php cp .env.example .env
```

### 5. データベース設定

.env ファイルの以下の項目を設定します：

**データベース**
- DB_CONNECTION=mysql
- DB_HOST=mysql
- DB_PORT=3306
- DB_DATABASE=laravel_db
- DB_USERNAME=laravel_user
- DB_PASSWORD=laravel_pass


### 5. アプリケーションキーの生成

```bash
docker compose exec php php artisan key:generate
```

### 6. マイグレーションとシーディングを実行

```bash
docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed
```

## メール認証
MailHogというツールを使用しています。<br>
これにより、開発中に誤って実際のユーザーにメールが送信されることを防ぎ、送信されたメールの内容をウェブUIで確認できます。

### 1. Dockerコマンドを使用してMailHogコンテナを起動
```bash
docker run -d -p 1025:1025 -p 8025:8025 mailhog/mailhog
```

### 2. アプリケーションの設定

.env ファイルの以下の項目を設定します：

**データベース**
- MAIL_MAILER=smtp
- MAIL_HOST=mailhog
- MAIL_PORT=1025
- MAIL_USERNAME=null
- MAIL_PASSWORD=null
- MAIL_ENCRYPTION=null
- MAIL_FROM_ADDRESS=no-reply@example.com
- MAIL_FROM_NAME="${APP_NAME}"

- 認証: 不要 (デフォルトでは認証なしで動作します)

### 3. メールボックスの確認
http://localhost:8025

## テーブル仕様
### usersテーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| name | string |  |  | ○ |  |
| email | string |  | ○ | ○ |  |
| email_verified_at | timestamp |  |  |  |  |
| password | string |  |  | ○ |  |
| remember_token | string |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### attendances テーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| user_id | bigint unsigned |  |  | ○ | users(id) |
| work_date | date |  | ○（user_id, work_date） | ○ |  |
| work_start_at | timestamp |  |  |  |  |
| work_end_at | timestamp |  |  |  |  |
| note | text |  |  |  |  |
| status | string |  |  | ○ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### admins テーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| name | string |  |  | ○ |  |
| email | string |  | ○ | ○ |  |
| password | string |  |  | ○ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### attendance_correction_requests テーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| attendance_id | bigint unsigned |  | ○ | ○ | attendances(id) |
| user_id | bigint unsigned |  |  | ○ | users(id) |
| before_work_start_at | timestamp |  |  |  |  |
| before_work_end_at | timestamp |  |  |  |  |
| before_break1_start_at | timestamp |  |  |  |  |
| before_break1_end_at | timestamp |  |  |  |  |
| after_work_start_at | timestamp |  |  |  |  |
| after_work_end_at | timestamp |  |  |  |  |
| after_break1_start_at | timestamp |  |  |  |  |
| after_break1_end_at | timestamp |  |  |  |  |
| reason | text |  |  | ○ |  |
| status | string |  |  | ○ |  |
| applied_at | timestamp |  |  | ○ |  |
| approved_by | bigint unsigned |  |  |  | admins(id) |
| approved_at | timestamp |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### break_times テーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| attendance_id | bigint unsigned |  |  | ○ | attendances(id) |
| start_at | timestamp |  |  | ○ |  |
| end_at | timestamp |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### stamp_correction_requests テーブル
| カラム名 | 型 | PK | UNIQUE | NOT NULL | FK |
| --- | --- | --- | --- | --- | --- |
| id | bigint unsigned | ○ |  | ○ |  |
| attendance_id | bigint unsigned |  | ○ | ○ | attendances(id) |
| status | string |  |  | ○ |  |
| note | text |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

## テストアカウント
### 一般ユーザー
Email: user@example.com  
Password: password

### 管理者ユーザー
Email: admin@example.com  
Password: password123

## 使用技術(実行環境)
- PHP：8.1
- Laravel：8.4
- Laravel Fortify：1.19.1
- MySQL：11.8.3

## ER図
![ER図](/.png)

## URL
- 開発環境：http://localhost/
- MailHog：http://localhost:8025/
- phpMyAdmin：http://localhost:8080/
