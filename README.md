# Yayu Like 主题说明文档

一个简洁、偏中文写作场景的 WordPress 主题。  
支持博客首页、归档、友链、导航、留言板、页脚徽章管理与深浅色切换。

---

## 一、环境要求

- WordPress >= 6.0
- PHP >= 7.4

---

## 二、主题结构（核心）

```text
yayu-like/
├─ style.css
├─ functions.php
├─ header.php
├─ footer.php
├─ index.php
├─ home.php
├─ single.php
├─ page.php
├─ search.php
├─ archive.php
├─ comments.php
├─ 404.php
├─ assets/
│  ├─ css/main.css
│  ├─ js/main.js
│  └─ admin/
│     ├─ footer-badges.css
│     └─ footer-badges.js
└─ page-templates/
   ├─ archives.php
   ├─ navigation.php
   ├─ links.php
   └─ message-board.php
