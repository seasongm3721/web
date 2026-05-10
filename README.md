# iXINGON Headless Website

这是一个面向 `iXINGON` 企业官网的前后端分离工程，当前采用：

- `Next.js` 作为前台官网
- `WordPress` 作为 Headless CMS 与后台管理系统
- `MySQL 8.4` 作为数据库
- `Nginx` 作为统一网关
- 自定义 WordPress 插件提供页面内容、站点设置、询盘、订阅和 REST 接口

## 项目结构

- `docker-compose.yml`
  前后端、数据库和网关的容器编排
- `frontend/`
  Next.js 官网前端
- `backend/wp-content/plugins/ixingon-headless-core/`
  WordPress 后台扩展插件与自定义接口
- `docker/nginx/default.conf`
  网关配置，负责把 `/` 转发到前端，把 `/cms` 和 `/wp-json` 转发到后台
- `docs/deployment.md`
  云服务器部署说明
- `docs/content-operations.md`
  内容运营说明
- `scripts/bootstrap-server.sh`
  Ubuntu 服务器 Docker 初始化脚本
- `scripts/wp-install.sh`
  WordPress 初始化安装脚本
- `postman/ixingon-headless-api.postman_collection.json`
  可直接导入 Postman 的接口集合

## 运行架构

访问路径约定如下：

- 官网首页：`/`
- 中文首页：`/zh`
- WordPress 后台：`/cms/wp-admin/`
- 自定义接口根路径：`/wp-json/ixg/v1`

例如本地默认地址可按：

- 官网：`http://localhost/`
- 后台：`http://localhost/cms/wp-admin/`
- 接口：`http://localhost/wp-json/ixg/v1/site?locale=en`

## 本地启动

推荐环境：

- Windows 10 / 11
- Docker Desktop（启用 `WSL 2` backend）
- VS Code
- Git for Windows（可选，用于运行 `Git Bash`）

### Windows 快速启动

1. 复制环境变量文件：

```powershell
Copy-Item .env.example .env
```

2. `.env.example` 已默认指向本地地址；如果你已有 `.env`，请确认至少这几项为本地值：

```env
APP_URL=http://localhost
APP_DOMAIN=localhost
NEXT_PUBLIC_SITE_URL=http://localhost
```

3. 启动容器：

```powershell
docker compose up -d --build
```

4. 初始化 WordPress：

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\wp-install.ps1
```

5. 初始化完成后访问：

- 前台：`http://localhost/`
- 后台：`http://localhost/cms/wp-admin/`
- 接口：`http://localhost/wp-json/ixg/v1/site?locale=en`

### Bash / Linux 启动

如果你使用 `Git Bash`、WSL 或 Linux/macOS，也可以按下面的方式启动：

1. 复制环境变量文件：

```bash
cp .env.example .env
```

2. 按需修改 `.env` 中的域名、数据库、管理员账号等配置。

3. 启动容器：

```bash
docker compose up -d --build
```

4. 执行 WordPress 初始化：

```bash
chmod +x scripts/wp-install.sh
./scripts/wp-install.sh
```

5. 初始化完成后访问：

- 前台：`http://localhost/`
- 后台：`http://localhost/cms/wp-admin/`
- 接口：`http://localhost/wp-json/ixg/v1/site?locale=en`

### 只打开代码

如果你现在只是想看代码、不启动服务：

```powershell
code D:\project\web
```

## 推荐生产插件

以下插件未直接放入仓库，需要你在正式后台中安装：

- `WooCommerce`
- `Rank Math SEO` 或 `Yoast SEO`
- `Wordfence Security`
- `WP Rocket` 或其他缓存插件
- `WPML` 或 `Polylang`
- `WooCommerce Stripe / PayPal` 支付网关

## 自定义 REST 接口

当前项目已实现以下接口，全部通过网关从 `/wp-json/ixg/v1` 访问。

### 1. 获取站点设置

- 方法：`GET`
- 路径：`/wp-json/ixg/v1/site`
- 查询参数：
  - `locale=en|zh`

示例：

```http
GET /wp-json/ixg/v1/site?locale=en
```

返回示例：

```json
{
  "companyName": "iXINGON",
  "tagline": "Industrial aluminum systems with precision execution",
  "email": "sales@example.com",
  "phone": "+86 000-0000-0000",
  "whatsapp": "+86 000-0000-0000",
  "address": "Industrial Manufacturing Zone, China",
  "linkedin": "https://www.linkedin.com/",
  "youtube": "https://www.youtube.com/",
  "instagram": "https://www.instagram.com/",
  "mapEmbed": "<iframe ...></iframe>"
}
```

### 2. 获取页面内容

- 方法：`GET`
- 路径：`/wp-json/ixg/v1/pages/{pageKey}`
- 查询参数：
  - `locale=en|zh`

可用 `pageKey`：

- `home`
- `about-us`
- `industrial-extrusions`
- `specialized-solutions`
- `stage-exhibition-systems`
- `safety-access-equipment`
- `oem-odm-service`
- `contact-us`

示例：

```http
GET /wp-json/ixg/v1/pages/home?locale=zh
```

返回示例：

```json
{
  "title": "首页",
  "excerpt": "工业铝合金系统与 OEM/ODM 制造平台。",
  "content": "<h2>工业强度与科技美学并存。</h2>..."
}
```

### 3. 获取博客列表

- 方法：`GET`
- 路径：`/wp-json/ixg/v1/posts`
- 查询参数：
  - `locale=en|zh`

示例：

```http
GET /wp-json/ixg/v1/posts?locale=en
```

### 4. 获取博客详情

- 方法：`GET`
- 路径：`/wp-json/ixg/v1/posts/{slug}`
- 查询参数：
  - `locale=en|zh`

示例：

```http
GET /wp-json/ixg/v1/posts/how-to-evaluate-industrial-aluminum-suppliers?locale=en
```

### 5. 获取首页重点产品

- 方法：`GET`
- 路径：`/wp-json/ixg/v1/featured-products`
- 查询参数：
  - `locale=en|zh`

说明：

- 如果 WooCommerce 已安装且有 `featured products`，优先返回 WooCommerce 商品
- 如果 WooCommerce 未配置，返回插件内置的演示产品数据

示例：

```http
GET /wp-json/ixg/v1/featured-products?locale=zh
```

### 6. 提交询盘

- 方法：`POST`
- 路径：`/wp-json/ixg/v1/inquiry`
- 请求头：
  - `Content-Type: application/json`

请求体示例：

```json
{
  "name": "Alice",
  "email": "alice@example.com",
  "company": "ACME Industrial",
  "country": "Germany",
  "detail": "We need custom aluminum profiles for a modular automation line.",
  "locale": "en"
}
```

成功返回：

```json
{
  "success": true
}
```

失败示例：

```json
{
  "code": "invalid_request",
  "message": "Missing required fields",
  "data": {
    "status": 400
  }
}
```

### 7. 提交 Newsletter 订阅

- 方法：`POST`
- 路径：`/wp-json/ixg/v1/newsletter`
- 请求头：
  - `Content-Type: application/json`

请求体示例：

```json
{
  "email": "subscriber@example.com",
  "locale": "zh"
}
```

成功返回：

```json
{
  "success": true
}
```

## Postman 测试

### 导入 Collection

仓库内已提供 Postman collection：

- [postman/ixingon-headless-api.postman_collection.json](/D:/project/web/postman/ixingon-headless-api.postman_collection.json)

导入方式：

1. 打开 Postman
2. 点击 `Import`
3. 选择上面的 collection 文件

### 建议环境变量

在 Postman 新建一个 environment，并至少配置：

- `baseUrl`
  本地可填：`http://localhost`
  线上可填：`https://your-domain.com`

### 推荐测试顺序

1. `Get Site Settings`
   验证网关与后台接口是否正常
2. `Get Home Page EN`
   验证页面内容读取
3. `Get Home Page ZH`
   验证双语内容
4. `Get Posts`
   验证文章列表
5. `Get Featured Products`
   验证产品接口
6. `Create Inquiry`
   验证写入 WordPress 后台和邮件逻辑
7. `Create Newsletter`
   验证订阅写入

### Postman 中的接口地址示例

如果 `baseUrl=http://localhost`，则完整地址将是：

- `{{baseUrl}}/wp-json/ixg/v1/site?locale=en`
- `{{baseUrl}}/wp-json/ixg/v1/pages/home?locale=zh`
- `{{baseUrl}}/wp-json/ixg/v1/inquiry`

## 常见联调问题

### 1. `404 Not Found`

优先检查：

- 容器是否启动成功
- 是否已经执行 `scripts/wp-install.sh` 或 `scripts/wp-install.ps1`
- Nginx 是否正确转发 `/wp-json`

### 2. `500 Internal Server Error`

优先检查：

- WordPress 插件是否已激活：`ixingon-headless-core`
- 数据库是否连接成功
- `docker compose logs backend`

### 3. `POST` 接口返回参数缺失

优先检查：

- Postman 是否设置了 `Content-Type: application/json`
- Body 是否选择 `raw` + `JSON`

### 4. 前端有页面但接口拿不到数据

优先检查：

- 对应 `pageKey` 是否存在
- 页面是否已按 `ixg_language` 分类标记 `en` 或 `zh`
- 插件初始化内容是否已成功写入

### 5. Windows 下找不到 `docker`

优先检查：

- Docker Desktop 是否已经安装
- Docker Desktop 是否已经启动完成
- `WSL 2` backend 是否启用
- 重开一个 PowerShell 窗口再试一次

### 6. 本机 `80` 端口被占用

优先检查：

- 是否有 IIS、Apache、Nginx 或其他本地服务占用了 `80`
- 使用 `netstat -ano | findstr :80` 查看占用进程
- 释放 `80` 端口后重新执行 `docker compose up -d --build`

## 生产部署

详见 [docs/deployment.md](/D:/project/web/docs/deployment.md:1)。

## 后续可继续补的方向

- WooCommerce 商品、购物车、样品单和支付接口的完整 headless 化
- 管理员 JWT / Application Password 鉴权接口
- Postman 环境文件与自动化测试脚本
- 阿里云 / 腾讯云的生产部署命令细化
