# 部署说明

## 1. 推荐服务器规格

- 系统：Ubuntu 22.04 LTS
- CPU：2 vCPU 起
- 内存：4 GB 起
- 磁盘：80 GB SSD 起
- 网络：建议独立公网 IP

如果计划部署在中国大陆节点，正式对外站点通常需要域名备案。若备案尚未完成，建议先部署在同云厂商香港节点，后续再平滑迁移。

## 2. 域名与 DNS

- 解析 `A` 记录到云服务器公网 IP
- 建议先配置 `www` 子域作为主站
- 若未来要区分营销页或文件下载，可追加 `cdn`、`assets` 等子域

## 3. 安装 Docker

可使用仓库内脚本：

```bash
chmod +x scripts/bootstrap-server.sh
sudo ./scripts/bootstrap-server.sh
```

## 4. 启动项目

```bash
cp .env.example .env
vi .env
docker compose up -d --build
chmod +x scripts/wp-install.sh
./scripts/wp-install.sh
```

脚本会：

- 等待数据库与容器就绪
- 安装 WordPress Headless CMS
- 激活 `iXINGON Headless Core`
- 生成中英文基础页面、博客示例内容与 REST 数据

## 5. 反向代理与 HTTPS

当前仓库内置了统一 `Nginx` 网关：

- `/` 转发到 Next.js 前台
- `/cms/*` 与 `/wp-json/*` 转发到 WordPress 后台

生产建议在云主机层再增加一层外部网关：

- 方案 A：宿主机 Nginx + Let's Encrypt
- 方案 B：云厂商负载均衡 / Web 应用防火墙 + 证书托管

最低要求：

- 强制 HTTPS
- 开启 Gzip / Brotli
- 配置缓存头
- 限制登录与 XML-RPC 暴露

## 6. 数据与备份

建议至少配置：

- 数据库每日自动备份
- `wp-content/uploads` 每日或每 6 小时同步备份
- 保留最近 7 天增量与最近 4 周全量
- 备份落地到对象存储或异地磁盘

可通过系统 `cron` 执行：

- `docker exec` 导出数据库
- `tar` 打包媒体目录
- 上传到 OSS / COS

## 7. 性能优化建议

- Next.js 页面建议开启缓存与 ISR 策略
- WordPress 后台安装缓存插件并开启对象缓存
- 建议接入 Redis
- 启用 WebP 图片与延迟加载
- 使用 CDN 加速静态资源
- 将产品图控制在合理尺寸内

## 8. 安全建议

- 修改默认管理员用户名
- 启用双因素认证
- 限制 `/wp-admin` 登录尝试
- 安装 Wordfence 或同类安全插件
- 禁止不必要的插件与主题写权限
- 定期更新核心、插件、主题

## 9. 上线检查

- 首页和 8 个内页可访问
- 中英双语切换正常
- 联系表单、订阅表单可写入后台
- WooCommerce 样品单接口与支付流程可测试
- SEO 标题、描述、Alt、站点地图已配置
- HTTPS、备份、缓存、安全插件已启用
