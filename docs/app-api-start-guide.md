# APP API 启动说明

## 目标

这次改动不复制整个 `pets` 项目，而是在原项目里新增一个 `api` 模块，专门给未来手机 APP 使用。

结构现在是：

```text
pets/
  application/
    font/   # 现有前台网页
    index/  # 现有后台管理
    api/    # 新增 APP 接口
  mobile-app/ # 未来的 uni-app 前端
```

## 为什么这样拆

1. 网页和 APP 共用同一套数据库、模型、Service。
2. 不需要维护两份后端代码。
3. 现有网页功能可以继续使用，不会因为做 APP 被推倒重来。

## 当前 API 架构

### 公共基类

文件：[BaseApiController.php](</D:/代码/pets/application/api/controller/BaseApiController.php:1>)

职责：

- 统一成功/失败 JSON 结构
- 读取当前登录用户
- 优先识别 `Bearer Token`
- 兼容旧 `session('usersId')` 回退

这意味着：

- APP 请求应该优先使用 Token
- 浏览器本地联调暂时仍可继续用 session

### Token 服务

文件：[ApiTokenService.php](</D:/代码/pets/application/common/service/ApiTokenService.php:1>)

职责：

- 登录后签发 access token
- 用缓存保存 token 和用户映射
- 支持按 token 识别用户
- 支持退出时撤销 token

当前 token 默认有效期为 7 天（604800 秒）。如需自定义，在 `application/extra/` 下新建配置文件并设置 `api_token.expire_seconds`。

## 当前可用接口

### 健康检查

- `GET /api/index/index`
- `GET /api/index/ping`

### 登录相关

- `POST /api/auth/login`
- `GET /api/auth/me`
- `POST /api/auth/logout`

登录请求示例：

```json
{
  "userAccount": "test",
  "userPwd": "123456"
}
```

登录成功后会返回：

- `user`
- `auth.mode`
- `auth.token`
- `auth.expiresAt`
- `auth.expiresIn`

### 商品与宠物

- `GET /api/catalog/home`
- `GET /api/catalog/goods?page=1&pageSize=10`
- `GET /api/catalog/pets?page=1&pageSize=10`
- `GET /api/catalog/goodsDetail?id=1`
- `GET /api/catalog/petDetail?id=1`

### 订单

- `GET /api/orders/index`
- `POST /api/orders/create`

请求示例：

```json
{
  "type": "goods",
  "itemId": 1
}
```

### 个人信息

- `GET /api/profile/index`

## 旧页面和新 API 的关系

- 原网页商品页：`font/Goods/index`
- 新 APP 商品数据：`api/Catalog/goods`

- 原网页个人中心：`font/Personal/index`
- 新 APP 个人信息：`api/Profile/index`

- 原网页下单：`font/Goods/order` / `font/Goods/pets`
- 新 APP 下单：`api/Orders/create`

也就是说：

- 原来 Controller 负责“查数据 + 渲染 HTML”
- 现在 API Controller 负责“查数据 + 返回 JSON”

## 当前阶段适合做什么

1. 用浏览器、Postman、Apifox 先调通接口。
2. 在 [mobile-app](</D:/代码/pets/mobile-app>) 里继续搭 `uni-app` 页面。
3. 用登录返回的 token 去请求需要鉴权的接口。

## 下一阶段建议

1. 逐步让纯 APP 接口只认 Token，不再依赖 session。
2. 增加统一路由定义，减少默认路由依赖。
3. 给接口补参数校验、限流和错误码规范。
