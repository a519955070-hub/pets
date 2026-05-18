# 宠物之家

基于 ThinkPHP 5.x 的宠物电商平台，包含前台用户端、后台管理端和 APP RESTful API。使用 Vibe Coding（Claude + Codex）方式开发与重构。

## 截图

| 前台首页 | AI 助手 |
|---------|---------|
| ![首页](docs/screenshots/1.png) | ![AI助手](docs/screenshots/2.png) |

| AI 推荐结果 | 后台 Dashboard |
|------------|---------------|
| ![AI结果](docs/screenshots/3.png) | ![Dashboard](docs/screenshots/4.png) |

| 商品分析 | 商品管理 |
|---------|---------|
| ![商品分析](docs/screenshots/5.png) | ![商品管理](docs/screenshots/6.png) |

| 订单管理 |
|---------|
| ![订单管理](docs/screenshots/7.png) |

## 功能

### 前台用户端
- 宠物商城：商品/宠物浏览、购买下单
- 宠物论坛：发帖、回复
- 宠物相册：按品种分组展示
- 医生风采：宠物医生介绍
- AI 助手：输入养宠需求，调用 MiMo API 推荐宠物品种
- 个人中心：资料修改、余额充值、订单查看
- 登录注册：图形验证码、AJAX 无跳转提示、找回密码

### 后台管理端
- Dashboard：统计卡片 + 柱状图 + 饼图（Chart.js）
- 商品 / 宠物 / 用户 / 医生 / 订单 / 日志 管理
- 深度分析：价格区间筛选、KPI 卡片、Top5 高低价表格
- 订单统计：多表 JOIN + GROUP BY 聚合展示

### APP API（RESTful）
供 uni-app 移动端调用，支持 Bearer Token 鉴权：

| 接口 | 说明 |
|------|------|
| `POST /api/auth/login` | 登录，返回 token |
| `GET /api/auth/me` | 当前用户信息 |
| `POST /api/auth/logout` | 登出并撤销 token |
| `GET /api/catalog/home` | 首页商品+宠物预览 |
| `GET /api/catalog/goods` | 商品列表（分页） |
| `GET /api/catalog/pets` | 宠物列表（分页） |
| `GET /api/orders/index` | 我的订单 |
| `POST /api/orders/create` | 下单 |
| `GET /api/profile/index` | 个人信息 |
| `POST /api/ai/recommend` | AI 宠物推荐 |

## 技术栈

| 类别 | 技术 |
|------|------|
| 后端 | PHP / ThinkPHP 5.x |
| 数据库 | MariaDB 10.4 |
| 前端 | HTML / CSS / JS / Chart.js |
| AI | MiMo API（后端代理，mimo-v2-flash） |
| 移动端 | uni-app（H5 / App） |
| 本地环境 | XAMPP（Apache + MariaDB） |

## 项目结构

```
application/
├── font/          # 前台用户端（9个控制器）
├── index/         # 后台管理端
├── api/           # APP RESTful API
└── common/
    ├── model/     # 数据模型
    └── service/
        ├── DashboardService   # 统计数据 + 缓存
        ├── OrderService       # 下单逻辑
        ├── UploadService      # 图片上传
        ├── LogService         # 操作日志
        ├── ApiTokenService    # Token 签发/验证/撤销
        └── MimoAiService      # MiMo AI 推荐
mobile-app/        # uni-app 移动端
public/
├── static/css/modern/   # 前台 CSS 设计系统
├── static/css/admin-theme.css  # 后台统一样式
└── imgs/          # 图片资源
```

## 架构设计

**统一鉴权基类**：`BaseAdminController` / `BaseUserController`，`_initialize()` 统一检查登录状态，消除各控制器重复 session 判断。

**Service 层**：业务逻辑从控制器中抽离，控制器只做参数处理和响应。

**双重鉴权**：API 模块优先识别 `Authorization: Bearer <token>`，兼容 session 回退，网页端和 APP 共用同一套后端。

**CSS 设计系统**：前台 5 层架构（variables / design-system / components / utilities / theme），所有前台页面引入一个 `theme.css` 即可。

## 安全措施

- 密码 bcrypt 加密（`password_hash` / `password_verify`）
- 参数绑定防 SQL 注入，like 查询先 trim 再判空
- 模板输出 `|htmlspecialchars` 防 XSS，API 返回内容前端 escape 后再插入 DOM
- session 鉴权防越权，充值操作事务 + 行锁防并发覆盖
- API key 从环境变量读取，不硬编码在代码中

## 本地运行

**环境要求**：XAMPP（Apache + MariaDB）、PHP 7.0+

**1. 配置虚拟主机**

`httpd-vhosts.conf` 添加：
```apache
<VirtualHost *:80>
    ServerName pets.local
    DocumentRoot "D:/代码/pets/public"
    <Directory "D:/代码/pets/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

hosts 文件添加：`127.0.0.1 pets.local`

**2. 导入数据库**
```bash
mysql -u root pets < pets_rebuild.sql
mysql -u root pets < pets_data.sql
```

**3. 配置 AI 功能（可选）**

在虚拟主机配置中添加：
```apache
SetEnv MIMO_API_KEY "your_api_key"
SetEnv MIMO_BASE_URL "https://api.xiaomimimo.com/v1"
SetEnv MIMO_MODEL "mimo-v2-flash"
```

**4. 访问**

| 地址 | 说明 |
|------|------|
| `http://pets.local/font/home/index` | 前台 |
| `http://pets.local/index/alogin/index` | 后台（admin / admin123） |

## Vibe Coding 说明

本项目使用 Claude + Codex 以 Vibe Coding 方式开发，主要工作：

- **安全加固**：修复密码明文、SQL 注入、XSS、越权、并发充值等 9 类 37 处问题
- **架构重构**：抽取 Service 层、统一鉴权基类、消除重复代码
- **功能新增**：后台 Dashboard、AI 助手、APP API 模块、订单状态管理
- **前端重构**：建立 CSS 设计系统，统一变量和 BEM 命名规范
- **数据库优化**：添加 7 个索引，N+1 查询改为 GROUP BY 聚合
