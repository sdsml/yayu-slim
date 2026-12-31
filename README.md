# Yayu Slim — 雅余风格极简博客主题


![主题预览](screenshot.jpg)

一个给「认真写字」准备的 WordPress 单栏主题。800px 窄版、米白纸感、无卡片堆叠，读起来像纸。
骨架取自 [雅余 YAYU THEME](https://yayu.net/)，按作者署名要求标注来源，在此之上做了排版、性能与功能层面的定制。

- 站点演示：<https://blog.sdsml.top>
- 主题版本：1.1.0
- 环境要求：WordPress ≥ 6.0，PHP ≥ 7.4

---

## 特性

| 能力 | 说明 |
| --- | --- |
| 单栏排版 | 正文 800px 窄版，标题字重 700，正文 17px / 行高 1.8，接近纸质阅读节奏 |
| 系统字体 | 不加载任何 webfont，直接走系统字体栈（苹方 / 微软雅黑 / 思源黑），首屏零字体请求 |
| 明暗双色 | 跟随系统 `prefers-color-scheme` 自动切换，也可手动固定 |
| 徽章墙 | 页脚徽章后台增删、拖动排序，图标随明暗换色 |
| 光影集 | 照片流页面，后台增删与排序 |
| 页面模板 | 归档、导航、友链、留言板等独立模板 |
| 无障碍 | 跳转链接、焦点样式、语义化标签（`accessibility-ready`） |
| 性能向 | 无 jQuery 依赖的前台脚本、懒加载图片、CSS 单文件输出 |

---

## 安装

### 方式一：后台上传

1. 把主题目录压缩为 `yayu-slim.zip`（压缩包内顶层目录必须是 `yayu-slim/`）
2. 后台 → 外观 → 主题 → 添加新主题 → 上传主题 → 选择 zip → 立即安装
3. 启用主题

### 方式二：直接放目录

```bash
cd wp-content/themes
git clone https://github.com/sdsml/yayu-slim.git yayu-slim
```

后台「外观 → 主题」中启用即可。

---

## 常用自定义

### 字体

主题不含字体文件，字体栈写在 `assets/css/main.css` 的 `body` 规则里，与 yayu.net 保持一致：

```css
font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Ubuntu,
  "Helvetica Neue", Helvetica, Arial, "PingFang SC", "Hiragino Sans GB",
  "Microsoft Yahei", "Source Han Sans CN", "Lantinghei SC",
  "WenQuanYi Micro Hei", sans-serif;
```

想换字体，只改这一处即可全站生效。

### 配色

主色、正文色、背景色都以 CSS 变量声明在 `main.css` 顶部（`--text`、`--bg`、`--link` 等），明暗两套分别覆盖。

### 徽章墙 / 光影集

后台「外观 → 自定义」与对应页面模板中维护，数据存于主题选项。

---

## 目录结构

```text
yayu-slim/
├─ style.css              # 主题元信息
├─ functions.php          # 主题功能注册
├─ header.php / footer.php
├─ index.php / home.php / single.php / page.php
├─ archive.php / search.php / comments.php / 404.php
├─ page-templates/        # 归档、导航、友链、留言板等模板
└─ assets/
   ├─ css/main.css        # 全站样式（唯一 CSS 入口）
   ├─ js/main.js
   └─ admin/              # 后台徽章管理等脚本
```

---

## 许可与致谢

- 许可：GNU General Public License v2.0 or later，见 [LICENSE](LICENSE)
- 骨架：雅余 [YAYU THEME](https://yayu.net/)，感谢原作者
- 定制：思迈时光（<https://blog.sdsml.top/about/>）

## 更新日志

### 1.1.0

- 字体统一为系统默认字体栈，移除自托管 webfont，首屏字体请求降为 0
- 正文统一 17px / 行高 1.8，与 yayu.net 对齐
- 标题字重校正：h1/h2 700、h3/h4 600、正文 400、代码等宽
- 修复登录页因资源裁剪导致的 `jQuery is not defined`
