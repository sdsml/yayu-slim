=== Yayu Slim ===
Contributors: sdsml
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

雅余风格极简博客主题：单栏窄版、米白纸感、明暗自动切换。

== 描述 ==

Yayu Slim 是「思迈时光」在用的自建主题，骨架取自雅余 YAYU THEME，重写了页眉页脚、
评论区、明暗切换与站点标识，并增加了光影集照片流。

主要特性：

* 单栏 800px 正文宽度，正文 16px / 行高 1.9，无卡片、无侧栏
* 明暗双色，跟随系统 prefers-color-scheme 自动切换，颜色集中定义在 :root 变量
* 页眉三段式（菜单 / 站点信息 / 搜索），窄屏自动收紧
* 页脚「网站导航」菜单化 + 徽章墙（后台可增删、拖动排序）
* 光影集：photo 自定义文章类型，后台「光影集」菜单管理，页面模板 page-templates/photos.php
* 站点图标双色自适应（黑书 / 白书两套 PNG，靠 media 属性切换），APP 用实心黑圆版
* 11 个页面模板：关于、归档、友链、留言板、版权、网站导航、好链、标签、搜索、光影集等

== 安装 ==

1. 将 yayu-slim 目录上传到 /wp-content/themes/
2. 后台「外观 → 主题」启用
3. 「设置 → 固定链接」保存一次，刷新建模
4. 菜单：外观 → 菜单，分别绑定「顶部导航」「页脚导航」

== 文件结构 ==

assets/css/main.css      全部样式（约 980 行，含 :root 变量与深色覆盖）
assets/js/main.js        交互（菜单、搜索、返回顶部）
assets/js/customizer-preview.js  定制器实时预览
assets/img/              LOGO、图标、分享封面
page-templates/          页面模板
style.css                主题元数据
functions.php            主题启动、资源加载、CPT、菜单、评论等
header.php / footer.php  页眉 / 页脚

== 更新日志 ==

= 1.1.0 =
* 新增站点 LOGO（书与光）、双色站点图标、页脚徽章
* 新增光影集 CPT 与页面模板
* 页脚导航改为后台菜单管理
* 补全主题元数据（作者、描述、标签）
* 新增社交分享卡片与 manifest

= 1.0.1 =
* 基于雅余 YAYU THEME 1.0.1 精简

== 版权 ==

主题骨架来自雅余 YAYU THEME（https://yayu.net/），遵循 CC BY-NC-ND 4.0，
按其要求保留页脚与「关于」页的署名，请勿删除。
