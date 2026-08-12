<?php
/**
 * 主题免费不要相信收费的
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/* ============================================================
 * 主题设置面板
 * ============================================================ */
function themeConfig($form) {

    /* 设置分组标签页脚本：把一长串设置项按字段名归类成分组页签，避免从头拉到尾 */
    $cosGroupScript = <<<'COSGROUP'
<script>
document.addEventListener("DOMContentLoaded", function () {
  var form = document.querySelector(".typecho-page-main form") || document.querySelector("form");
  if (!form || !form.querySelector("[name=logo_image]")) return;
  var groups = [
    ["basic", "基础设置", ["layout_mode","logo_image","logo_image_width","logo_image_height","logo_text","tagline","icp","favicon_url","author_name","author_avatar","author_bio","author_location","author_join_date","author_social_links"]],
    ["look", "外观颜色", ["primary_color","page_bg_color","color_scheme","font_family","font_css_url","mono_family","mono_css_url","icon_css_url","light_bg_type","light_bg_image","light_bg_image_opacity","light_bg_dynamic_type","light_bg_dynamic_color1","light_bg_dynamic_color2","light_bg_dynamic_opacity","dark_bg_type","dark_bg_image","dark_bg_image_opacity","dark_bg_dynamic_type","dark_bg_dynamic_color1","dark_bg_dynamic_color2","dark_bg_dynamic_opacity"]],
    ["layout", "布局宽度", ["content_width","sidebar_width","content_gap","toc_width","hs_left_width","hs_right_width","hs_left_banner_show","hs_left_banner","hs_left_banner_height"]],
    ["nav", "导航与顶栏", ["nav_show_categories","nav_categories_count","topbar_clock","topbar_dark","topbar_font","topbar_search","topbar_music","topbar_share","topbar_server","topbar_visitor","topbar_cats","topbar_stats","topbar_archives","topbar_tags","topbar_links","topbar_rss","topbar_colorful_icons"]],
    ["home", "首页设置", ["show_featured","featured_posts","featured_cover","featured_cover_fallback","autoplay","interval","featured_max_count","fallback","mobile_carousel_cover_only"]],
    ["page", "分页加载", ["home_load_mode"]],
    ["sidebar", "侧栏设置", ["show_sidebar","sidebar_modules","post_sidebar_modules","show_author","author_bg_image","author_bg_color","show_announcement","announcement_content","show_tag_cloud","tag_cloud_count","show_recent_comments","recent_comments_count","show_wechat_qr","wechat_qr_image","wechat_qr_title","show_categories","categories_count","show_recent","recent_count","show_sidebar_links","sidebar_links_count","show_hot","hot_count","show_tag3d","tag3d_count","show_bloginfo","show_serverinfo"]],
    ["post", "文章页", ["show_post_cover","default_post_cover"]],
    ["hero", "封面与页面", ["categories_show_hero","categories_cover","category_show_hero","category_cover","tags_show_hero","tags_cover","tag_show_hero","tag_cover","archives_show_hero","archives_cover","links_show_hero","links_cover","links_title","links_subtitle","links_data","links_apply_email"]],
    ["music", "音乐播放器", ["music_server","music_type","music_id","music_local_list","music_order","music_autoplay","music_volume"]],
    ["footer", "页脚设置", ["show_footer_main","show_footer_powered","footer_logo_image","footer_logo_text","footer_tagline","footer_description","privacy_url","terms_url","links_url","about_url","footer_subscribe_action","footer_text"]]
  ];
  var name2group = {};
  groups.forEach(function (g) { g[2].forEach(function (n) { name2group[n] = g[0]; }); });
  var st = document.createElement("style");
  st.textContent = ".cos-group-bar{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}" +
    ".cos-group-tab{padding:7px 16px;border-radius:999px;border:1px solid #d1d5db;background:#fff;cursor:pointer;font-size:13px;color:#374151;transition:all .15s}" +
    ".cos-group-tab:hover{border-color:#10b981;color:#059669}" +
    ".cos-group-tab.on{background:linear-gradient(135deg,#10b981,#059669);color:#fff;border-color:transparent;font-weight:600}" +
    ".cos-group-pane{display:none}.cos-group-pane.on{display:block}";
  document.head.appendChild(st);
  var bar = document.createElement("div");
  bar.className = "cos-group-bar";
  var panes = {}, paneBox = document.createElement("div"), other = document.createElement("div");
  groups.forEach(function (g, i) {
    var t = document.createElement("button");
    t.type = "button";
    t.className = "cos-group-tab" + (i === 0 ? " on" : "");
    t.textContent = g[1];
    t.setAttribute("data-g", g[0]);
    bar.appendChild(t);
    var p = document.createElement("div");
    p.className = "cos-group-pane" + (i === 0 ? " on" : "");
    p.id = "cos-pane-" + g[0];
    panes[g[0]] = p;
  });
  var children = Array.prototype.slice.call(form.children);
  children.forEach(function (w) {
    var input = w.querySelector ? w.querySelector("[name]") : null;
    var g = input ? name2group[input.getAttribute("name")] : null;
    if (g && panes[g]) { panes[g].appendChild(w); } else { other.appendChild(w); }
  });
  groups.forEach(function (g) { if (panes[g[0]].childNodes.length) paneBox.appendChild(panes[g[0]]); });
  form.insertBefore(bar, form.firstChild);
  form.appendChild(paneBox);
  form.appendChild(other);
  bar.addEventListener("click", function (e) {
    var t = e.target && e.target.closest ? e.target.closest(".cos-group-tab") : null;
    if (!t) return;
    Array.prototype.forEach.call(bar.querySelectorAll(".cos-group-tab"), function (x) { x.classList.remove("on"); });
    t.classList.add("on");
    Array.prototype.forEach.call(paneBox.querySelectorAll(".cos-group-pane"), function (p) { p.classList.remove("on"); });
    var p = document.getElementById("cos-pane-" + t.getAttribute("data-g"));
    if (p) p.classList.add("on");
  });
});
</script>
COSGROUP;

    /* ---------- 基础设置 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'layout_mode', array(
            'handsome' => _t('三栏形态（左侧固定导航 + 顶栏小插件，Handsome 风）'),
            'classic'  => _t('两栏形态（经典顶部导航布局）'),
        ), 'handsome', _t('布局形态'), _t('一个主题两种形态，随时切换；配色、侧栏、页脚等设置两种形态共用')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'logo_image', NULL, '', _t('Logo 图片地址'), _t('留空则显示默认的 &lt;/&gt; 代码图标') . $cosGroupScript));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'logo_image_width', NULL, '36', _t('Logo 宽度(px)'), _t('建议 20-80')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'logo_image_height', NULL, '36', _t('Logo 高度(px)'), _t('建议 20-80')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'logo_text', NULL, '酷哇网', _t('Logo 文字'), _t('显示在头部导航栏的站点名称')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'tagline', NULL, '记录技术成长，分享解决方案', _t('站点标语'), _t('显示在 Logo 下方的副标题')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'footer_text', NULL, '', _t('页脚版权文字'), _t('支持 HTML，留空则显示站点标题')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'icp', NULL, '', _t('ICP 备案号'), _t('如：京ICP备XXXXXXXX号，留空不显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'favicon_url', NULL, '', _t('网站图标（favicon）'), _t('留空使用主题自带的徽章图标（assets/images/favicon.png）；可填任意 ico/png 图片地址')));

    /* ---------- 导航设置 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'nav_show_categories', array('1' => '显示', '0' => '隐藏'), '1', _t('导航栏分类菜单'), _t('开启后在"首页"后面自动调用系统分类')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'nav_categories_count', NULL, '6', _t('导航栏分类数量'), _t('导航栏最多显示几个分类，建议 3-8')));

    /* ---------- 页脚设置 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_footer_main', array('1' => '显示', '0' => '隐藏'), '1', _t('页脚主区域'), _t('关闭后仅保留底部版权信息')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_footer_powered', array('1' => '显示', '0' => '隐藏'), '1', _t('Powered by 信息'), _t('页脚底部 Typecho 与主题信息')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'footer_logo_image', NULL, '', _t('页脚 Logo 图片'), _t('留空则使用头部 Logo')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'footer_logo_text', NULL, '', _t('页脚 Logo 名称'), _t('留空则使用头部 Logo 文字')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'footer_tagline', NULL, '', _t('页脚标语'), _t('留空则使用站点标语')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'footer_description', NULL, '', _t('页脚站点简介'), _t('留空则使用页脚标语')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'privacy_url', NULL, '', _t('隐私政策链接'), _t('留空不显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'terms_url', NULL, '', _t('使用条款链接'), _t('留空不显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'links_url', NULL, '/links.html', _t('友情链接页地址'), _t('留空不显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'about_url', NULL, '/about.html', _t('关于我们页地址'), _t('留空不显示')));

    /* ---------- 主题样式 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'primary_color', NULL, '#10B981', _t('主题色'), _t('用于按钮、链接、标签等强调元素')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'color_scheme', array('auto' => '跟随系统', 'light' => '浅色', 'dark' => '暗色'), 'auto', _t('默认配色方案'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'content_width', NULL, '1200', _t('内容最大宽度(px)'), _t('建议 1080-1440，主流博客站点多为 1140-1200')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'sidebar_width', NULL, '320', _t('侧边栏宽度(px)'), _t('建议 260-400')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'content_gap', NULL, '24', _t('内容间距(px)'), _t('内容区与侧边栏间距')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'toc_width', NULL, '', _t('文章目录宽度(px)'), _t('留空自动与首页正文等宽（推荐）；手动填值可单独调宽/调窄文章正文')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'hs_left_width', NULL, '264', _t('三栏 · 左侧栏宽度(px)'), _t('仅三栏形态生效，建议 232-300')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'hs_right_width', NULL, '264', _t('三栏 · 右侧栏宽度(px)'), _t('仅三栏形态生效，建议 240-320；双栏形态的右侧栏用上方「侧边栏宽度」')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'hs_left_banner_show', array('1' => _t('显示'), '0' => _t('隐藏')), '1',
        _t('三栏 · 左栏顶部横幅'), _t('仅三栏形态生效，在左侧栏顶部显示一张装饰横幅图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'hs_left_banner', NULL, '', _t('三栏 · 左栏横幅图片URL'), _t('留空使用主题自带的酷哇网艺术字 Logo（assets/images/logo_text.png，透明底）；可填任意图片地址，透明底的横版 Logo 融合效果最佳')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'hs_left_banner_height', NULL, '56', _t('三栏 · 左栏横幅Logo高度(px)'), _t('仅三栏形态生效，建议 36-64，顶栏高度 54px，超过会轻微向下悬浮（透明底不影响美观）')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_post_cover', array('1' => _t('显示'), '0' => _t('隐藏')), '1',
        _t('文章页顶部封面图'), _t('隐藏后文章页不再显示顶部大图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'default_post_cover', NULL, '', _t('文章缺省封面图'), _t('文章未设置 cover 自定义字段时的默认图。主题 assets/images/covers 目录下有多张图时会优先按文章随机分配（同一篇文章固定同一张），清空该目录后此项才生效，留空用主题内置图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'font_family', NULL, '', _t('正文字体族'), _t('留空使用默认霞鹜文楷')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'font_css_url', NULL, '', _t('字体 CSS 地址'), _t('留空使用默认霞鹜文楷 CDN')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'mono_family', NULL, '', _t('等宽字体族'), _t('留空使用默认 JetBrains Mono')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'mono_css_url', NULL, '', _t('等宽字体 CSS 地址'), _t('留空不额外加载')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'icon_css_url', NULL, '', _t('iconfont CSS 地址'), _t('仅当社交图标/菜单使用 iconfont 图标时需要')));

    /* ---------- 博主信息 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_name', NULL, '', _t('博主昵称'), _t('留空则使用站点标题')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_avatar', NULL, '', _t('博主头像'), _t('建议 1:1 方形图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'author_bio', NULL, '', _t('博主简介'), _t('一句话简介')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_location', NULL, '', _t('博主所在地'), _t('例如：中国·深圳')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_join_date', NULL, '', _t('建站时间'), _t('例如：2023-01-01，留空则自动取最早一篇文章的发布日期')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'author_social_links', NULL, "GitHub|https://github.com|mdi:github\n邮箱|mailto:hi@example.com|mdi:email-outline\nRSS|/feed/|mdi:rss",
        _t('博主社交图标'), _t('每行一个，格式：名称|链接|图标名（Iconify 如 mdi:github；iconfont 以 iconfont 开头）')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'footer_subscribe_action', NULL, '', _t('订阅表单提交地址'), _t('第三方邮件订阅服务地址，留空则仅展示表单')));

    /* ---------- 首页轮播 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_featured', array('1' => '启用', '0' => '关闭'), '1', _t('启用精选轮播'), _t('在首页顶部显示精选文章轮播')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'featured_posts', NULL, '', _t('精选文章 CID 列表'), _t('英文逗号分隔的文章 CID，如 12,8,3；留空则按回退策略显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'featured_cover', NULL, '', _t('轮播默认背景图'), _t('留空使用主题内置默认背景图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'featured_cover_fallback', array('1' => '是', '0' => '否'), '0', _t('优先使用文章封面'), _t('开启后文章有封面图则优先使用')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'autoplay', array('1' => '开启', '0' => '关闭'), '1', _t('自动轮播'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'interval', NULL, '5000', _t('轮播间隔(毫秒)'), _t('最小 1000')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'featured_max_count', NULL, '5', _t('轮播最大文章数'), _t('1-10')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'fallback', array('latest' => '显示最新文章', 'none' => '不显示'), 'latest', _t('无配置时的回退策略'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'home_load_mode', array('pagination' => '分页', 'scroll' => '滚动加载'), 'pagination', _t('首页加载方式'), _t('滚动加载：滚动到底部自动加载更多')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'mobile_carousel_cover_only', array('0' => '关闭', '1' => '开启'), '0', _t('移动端轮播仅显示封面'), _t('开启后移动端隐藏轮播文字内容')));

    /* ---------- 侧边栏 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_sidebar', array('1' => '显示', '0' => '隐藏'), '1', _t('显示侧边栏'), _t('小屏（≤768px）下自动隐藏')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'sidebar_modules', NULL, "author\nannouncement\nhot\nbloginfo\nserverinfo\ntag3d\ncategories\nrecent_comments\nrecent\nlinks",
        _t('侧边栏模块与顺序'), _t('每行一个模块：author 博主 / announcement 公告 / hot 热门文章 / bloginfo 博客信息 / serverinfo 服务器状态 / tag3d 3D标签云 / tag_cloud 热门标签 / wechat 公众号 / categories 专题类别 / recent_comments 最新评论 / recent 近期更新 / links 友情链接')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'post_sidebar_modules', NULL, "author\ntoc\nhot",
        _t('文章页侧栏模块与顺序'), _t('文章页右侧栏，每行一个模块，比首页多一个 toc 文章目录（正文无标题时自动隐藏）；其余模块名与上方首页侧栏完全一致，留空则文章页不显示侧栏模块')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_author', array('1' => '显示', '0' => '隐藏'), '1', _t('博主展示'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_bg_image', NULL, '', _t('博主卡片背景图'), _t('建议深色图片')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'author_bg_color', NULL, '', _t('博主卡片背景色'), _t('与背景图二选一，背景图优先')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_announcement', array('1' => '显示', '0' => '隐藏'), '1', _t('公告栏'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'announcement_content', NULL, '', _t('公告内容'), _t('支持 HTML')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_tag_cloud', array('1' => '显示', '0' => '隐藏'), '1', _t('热门标签'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'tag_cloud_count', NULL, '20', _t('热门标签数量'), _t('5-50')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_recent_comments', array('1' => '显示', '0' => '隐藏'), '1', _t('最新评论'), _t('侧栏 recent_comments 模块开关')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'recent_comments_count', NULL, '5', _t('最新评论数量'), _t('1-20')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_wechat_qr', array('1' => '显示', '0' => '隐藏'), '0', _t('公众号二维码'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'wechat_qr_image', NULL, '', _t('公众号二维码图片'), _t('建议 1:1 正方形')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'wechat_qr_title', NULL, '', _t('公众号名称'), _t('留空显示“扫码关注”')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_categories', array('1' => '显示', '0' => '隐藏'), '1', _t('专题类别'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'categories_count', NULL, '6', _t('分类显示数量'), _t('1-30')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_recent', array('1' => '显示', '0' => '隐藏'), '1', _t('近期更新'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'recent_count', NULL, '5', _t('近期更新数量'), _t('1-30')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_sidebar_links', array('1' => '显示', '0' => '隐藏'), '1', _t('友情链接模块'), _t('数据来自下方“友情链接数据”')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'sidebar_links_count', NULL, '5', _t('侧边栏友链数量'), _t('1-30')));

    /* ---------- Hero 封面 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'categories_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('分类列表页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'categories_cover', NULL, '', _t('分类列表页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'category_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('分类详情页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'category_cover', NULL, '', _t('分类详情页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'tags_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('标签列表页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'tags_cover', NULL, '', _t('标签列表页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'tag_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('标签详情页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'tag_cover', NULL, '', _t('标签详情页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'archives_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('归档页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'archives_cover', NULL, '', _t('归档页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'links_show_hero', array('1' => '显示', '0' => '隐藏'), '1', _t('友情链接页 Hero'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'links_cover', NULL, '', _t('友情链接页封面图'), _t('留空显示主题内置默认图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'links_title', NULL, '友情链接', _t('友链页标题'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'links_subtitle', NULL, '与优秀的开发者们互相学习，共同进步，以下是我精心挑选的技术伙伴们', _t('友链页副标题'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'links_data', NULL, "酷哇网|https://www.kwa.cc||免费开源的 Typecho 双形态主题|官方\nTypecho|https://typecho.org|https://typecho.org/favicon.ico|轻量高效的开源博客程序|官方\nHalo|https://halo.run||强大易用的开源建站工具|官方",
        _t('友情链接数据'), _t('每行一个，格式：名称|URL|Logo地址|描述|分组（后三项可留空）')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'links_apply_email', NULL, '', _t('友链申请邮箱'), _t('留空则不显示“申请友链”按钮')));

    /* ---------- 页面背景 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'light_bg_type', array('none' => '无（默认纯色）', 'image' => '自定义背景图', 'dynamic' => '动态渲染背景'), 'dynamic', _t('浅色模式背景类型'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'light_bg_image', NULL, '', _t('浅色背景图'), _t('建议浅色调、低饱和度图片')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'light_bg_image_opacity', NULL, '0.2', _t('浅色背景图透明度'), _t('0.05-1')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'light_bg_dynamic_type', array('particles' => '粒子连线', 'gradient' => '渐变流光', 'bubbles' => '气泡漂浮', 'stars' => '星空闪烁', 'mesh' => '网格波纹'), 'particles', _t('浅色动态背景类型'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'light_bg_dynamic_color1', NULL, '#10B981', _t('浅色动态背景主色'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'light_bg_dynamic_color2', NULL, '#3B82F6', _t('浅色动态背景辅色'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'light_bg_dynamic_opacity', NULL, '0.15', _t('浅色动态背景透明度'), _t('0.05-0.5')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'dark_bg_type', array('none' => '无（默认纯色）', 'image' => '自定义背景图', 'dynamic' => '动态渲染背景'), 'dynamic', _t('深色模式背景类型'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'dark_bg_image', NULL, '', _t('深色背景图'), _t('建议深色调图片')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'dark_bg_image_opacity', NULL, '0.2', _t('深色背景图透明度'), _t('0.05-1')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'dark_bg_dynamic_type', array('particles' => '粒子连线', 'gradient' => '渐变流光', 'bubbles' => '气泡漂浮', 'stars' => '星空闪烁', 'mesh' => '网格波纹'), 'stars', _t('深色动态背景类型'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'dark_bg_dynamic_color1', NULL, '#10B981', _t('深色动态背景主色'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'dark_bg_dynamic_color2', NULL, '#3B82F6', _t('深色动态背景辅色'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'dark_bg_dynamic_opacity', NULL, '0.15', _t('深色动态背景透明度'), _t('0.05-0.5')));

    /* ---------- 页面纯色背景 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'page_bg_color', NULL, '', _t('页面背景色'), _t('留空使用默认浅灰 #f8fafc；想要目标站那种暖粉可填 #fbf3f1')));

    /* ---------- 顶栏小部件 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_clock', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 日历'), _t('时钟图标下拉展示当月迷你日历，发文日期带标记')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_dark', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 夜间模式'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_font', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 字体切换'), _t('主题默认 / 系统字体 / MiSans 三档切换')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_search', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 搜索'), _t('支持 Ctrl+K 快捷键唤起')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_music', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 音乐播放器'), _t('需在「音乐播放器」分组填写歌单 ID')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_share', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 分享'), _t('复制链接 / 微博 / QQ空间')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_server', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 运行状态'), _t('脉冲图标下拉展示服务器 CPU / 内存 / 磁盘 / 负载等实时状态')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_visitor', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 访客信息'), _t('趋势图标下拉展示访客 IP / 浏览器 / 设备 / 连接类型等')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_cats', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 首页与分类'), _t('三栏模式下在顶栏日历前显示首页图标 + 分类下拉（带小箭头，悬停自动展开）；分类自动调用系统分类，新增分类无需手动添加，数量沿用上方「导航显示分类 / 分类数量」设置')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_stats', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · 站点统计'), _t('柱状图图标下拉展示今日访问 / 今日访客 / 昨日访问 / 累计访问缩略统计；安装 VisitorLoggerPro 插件后自动读取真实访客数据，未安装则回退为主题自带统计')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_archives', array('1' => _t('显示'), '0' => _t('隐藏')), '0', _t('顶栏 · 文章归档'), _t('图标直达使用「文章归档」模板的独立页面，需先创建该页面才会显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_tags', array('1' => _t('显示'), '0' => _t('隐藏')), '0', _t('顶栏 · 文章标签'), _t('图标直达使用「文章标签」模板的独立页面，需先创建该页面才会显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_links', array('1' => _t('显示'), '0' => _t('隐藏')), '0', _t('顶栏 · 友情链接'), _t('图标直达使用「友情链接」模板的独立页面，需先创建该页面才会显示')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_rss', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('顶栏 · RSS 订阅'), _t('图标直达全站 RSS 订阅源')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'topbar_colorful_icons', array('0' => _t('单色（默认）'), '1' => _t('彩色')), '0', _t('顶栏 · 图标风格'), _t('彩色模式下每个顶栏图标拥有独立配色和淡色底，类似应用图标的活泼风格；深色模式下自动适配')));

    /* ---------- 音乐播放器 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Select(
        'music_server', array('local' => '本地音乐（自己的服务器，推荐）', 'netease' => '网易云音乐', 'tencent' => 'QQ音乐', 'kugou' => '酷狗音乐', 'xiami' => '虾米音乐', 'baidu' => '百度音乐'), 'local',
        _t('音乐来源'), _t('本地音乐：音频文件放在自己服务器，不受第三方平台会员/版权限制；其他平台：调用平台歌单（部分歌曲需会员才能播放）')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Select(
        'music_type', array('playlist' => '歌单', 'song' => '单曲', 'album' => '专辑'), 'playlist',
        _t('资源类型'), _t('仅第三方平台歌单需要')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'music_id', NULL, '', _t('歌单 / 资源 ID'), _t('仅第三方平台需要，网易云歌单链接里 playlist?id= 后面的数字，如 3778678')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Textarea(
        'music_local_list', NULL, '', _t('本地音乐列表'), _t('音乐来源选「本地音乐」时生效。每行一首歌，格式：歌名|歌手|音频地址|封面地址(可留空)<br>例如：清晨|轻音乐|https://www.kwa.cc/music/morning.mp3<br>音频建议上传到服务器独立目录（如 /music/），支持 mp3/m4a/ogg/flac，3-8 首为宜')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Select(
        'music_order', array('list' => '列表播放', 'random' => '随机播放'), 'list', _t('播放顺序'), ''));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'music_autoplay', array('0' => _t('关闭'), '1' => _t('开启')), '0', _t('自动播放'), _t('浏览器可能拦截自动播放，建议关闭')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'music_volume', NULL, '0.7', _t('默认音量'), _t('0-1 之间，如 0.7')));

    /* ---------- 侧栏扩展模块 ---------- */
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_hot', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('热门文章模块'), _t('侧栏 hot 模块开关，按浏览量排序带缩略图')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'hot_count', NULL, '5', _t('热门文章数量'), _t('1-10')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_bloginfo', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('博客信息模块'), _t('侧栏 bloginfo 模块开关：文章数/评论数/运行天数/访问量/总字数')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_tag3d', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('3D 标签云模块'), _t('侧栏 tag3d 模块开关，球形旋转标签云')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Text(
        'tag3d_count', NULL, '30', _t('3D 标签云数量'), _t('10-60')));
    $form->addInput(new Typecho_Widget_Helper_Form_Element_Radio(
        'show_serverinfo', array('1' => _t('显示'), '0' => _t('隐藏')), '1', _t('服务器状态模块'), _t('侧栏 serverinfo 模块开关：CPU/内存/磁盘/负载/持续运行/系统信息等，Linux 服务器数据最完整（需在上方“侧边栏模块与顺序”中加入一行 serverinfo）；访客信息请用「导航与顶栏」分组里的顶栏按钮')));
}

/* ============================================================
 * 辅助函数
 * ============================================================ */

/**
 * 读取主题设置，空值返回默认值
 */
function cosolar_opt($name, $default = '') {
    $options = Typecho_Widget::widget('Widget_Options');
    $value = isset($options->$name) ? $options->$name : NULL;
    if ($value === NULL || $value === '') return $default;
    return $value;
}

/**
 * 读取开关型设置（'1' / '0'）
 */
function cosolar_flag($name, $default = true) {
    $v = cosolar_opt($name, $default ? '1' : '0');
    return !($v === '0' || $v === 0 || $v === false);
}

/**
 * 主题资源 URL（注意 themeUrl() 方法是 echo 型，这里改用属性拼接）
 */
function cosolar_asset($path) {
    $themeBase = Typecho_Widget::widget('Widget_Options')->themeUrl;
    return rtrim($themeBase, '/') . '/assets/' . ltrim($path, '/');
}

/**
 * 解析竖线分隔的多行配置（每行 a|b|c|...）
 */
function cosolar_parse_lines($text) {
    $result = array();
    foreach (preg_split('/\r\n|\r|\n/', trim((string)$text)) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $result[] = array_map('trim', explode('|', $line));
    }
    return $result;
}

/**
 * 解析侧栏模块设置：每行一个模块名，返回数组
 */
function cosolar_module_list($raw) {
    $list = array();
    foreach (preg_split('/\r\n|\r|\n/', (string)$raw) as $m) {
        $m = trim($m);
        if ($m !== '') $list[] = $m;
    }
    return $list;
}

/**
 * 站点统计：文章/分类/标签/评论/总阅读量
 */
function cosolar_stat() {
    static $stat = NULL;
    if ($stat !== NULL) return $stat;
    $widgetStat = Typecho_Widget::widget('Widget_Stat');
    $db = Typecho_Db::get();
    $tagNum = $db->fetchObject($db->select(array('COUNT(mid)' => 'num'))->from('table.metas')->where('type = ?', 'tag'))->num;
    $viewRow = $db->fetchObject($db->select(array('SUM(int_value)' => 'num'))->from('table.fields')->where('name = ?', 'views'));
    /* 建站时间：最早一篇已发布文章的创建时间 */
    $firstPost = $db->fetchRow($db->select('created')->from('table.contents')
        ->where('type = ? AND status = ?', 'post', 'publish')
        ->order('created', Typecho_Db::SORT_ASC)->limit(1));
    $joinTs = $firstPost ? intval($firstPost['created']) : time();
    /* 总字数：MySQL/PostgreSQL 用 CHAR_LENGTH（字符数），SQLite 用 LENGTH */
    $adapter = method_exists($db, 'getAdapterName') ? $db->getAdapterName() : 'Mysql';
    $lenFn = stripos($adapter, 'sqlite') !== false ? 'LENGTH' : 'CHAR_LENGTH';
    $wordRow = $db->fetchObject($db->select(array('SUM(' . $lenFn . '(text))' => 'num'))->from('table.contents')
        ->where('type = ? AND status = ?', 'post', 'publish'));
    $stat = array(
        'posts'    => intval($widgetStat->publishedPostsNum),
        'categories' => intval($widgetStat->categoriesNum),
        'tags'     => intval($tagNum),
        'comments' => intval($widgetStat->publishedCommentsNum),
        'views'    => intval($viewRow && $viewRow->num ? $viewRow->num : 0),
        'join_ts'  => $joinTs,
        'join_date' => date('Y-m-d', $joinTs),
        'words'    => intval($wordRow && $wordRow->num ? $wordRow->num : 0),
    );
    return $stat;
}

/**
 * 文章浏览数
 */
function cosolar_views($cid) {
    $db = Typecho_Db::get();
    $row = $db->fetchRow($db->select('int_value')->from('table.fields')->where('cid = ? AND name = ?', intval($cid), 'views'));
    return $row ? intval($row['int_value']) : 0;
}

/**
 * 文章浏览数 +1（在文章页调用）
 */
function cosolar_add_view($cid) {
    $cid = intval($cid);
    if ($cid <= 0) return;
    $db = Typecho_Db::get();
    $exists = $db->fetchRow($db->select('cid')->from('table.fields')->where('cid = ? AND name = ?', $cid, 'views'));
    if ($exists) {
        $db->query($db->update('table.fields')->expression('int_value', 'int_value + 1')->where('cid = ? AND name = ?', $cid, 'views'));
    } else {
        $db->query($db->insert('table.fields')->rows(array(
            'cid' => $cid, 'name' => 'views', 'type' => 'int',
            'str_value' => '', 'int_value' => 1, 'float_value' => 0
        )));
    }
}

/**
 * 热门文章：按浏览量排序取前 N 篇；浏览数据不足时用最新文章补齐
 * 返回 array(array('url'=>, 'title'=>, 'views'=>), ...)
 */
function cosolar_hot_posts($limit = 5) {
    $limit = max(1, intval($limit));
    $db = Typecho_Db::get();
    $cids = array();
    $rows = $db->fetchAll($db->select('cid', 'int_value')->from('table.fields')
        ->where('name = ? AND int_value > ?', 'views', 0)
        ->order('int_value', Typecho_Db::SORT_DESC)->limit($limit * 2));
    foreach ($rows as $row) {
        $cid = intval($row['cid']);
        if ($cid > 0 && !in_array($cid, $cids)) $cids[] = $cid;
        if (count($cids) >= $limit) break;
    }
    if (count($cids) < $limit) {
        $recent = $db->fetchAll($db->select('cid')->from('table.contents')
            ->where('type = ? AND status = ?', 'post', 'publish')
            ->order('created', Typecho_Db::SORT_DESC)->limit($limit));
        foreach ($recent as $p) {
            $cid = intval($p['cid']);
            if ($cid > 0 && !in_array($cid, $cids)) $cids[] = $cid;
            if (count($cids) >= $limit) break;
        }
    }
    $result = array();
    foreach ($cids as $k => $cid) {
        Typecho_Widget::widget('Widget_Archive@cosolar_hot_' . $k . '_' . $cid, 'pageSize=1&type=post', 'cid=' . $cid)->to($hp);
        if ($hp->have()) {
            $hp->next();
            $result[] = array(
                'url' => $hp->permalink,
                'title' => $hp->title,
                'views' => cosolar_views($cid),
                'cover' => cosolar_cover($hp),
                'date' => date('Y-m-d', $hp->created),
            );
        }
    }
    return $result;
}

/**
 * 文章封面：cover / thumb 自定义字段 → 正文第一张图片 → 随机封面池 → 主题默认封面 → 内置图
 */
function cosolar_cover($archive) {
    $cover = '';
    if (isset($archive->fields->cover) && $archive->fields->cover) $cover = $archive->fields->cover;
    if (!$cover && isset($archive->fields->thumb) && $archive->fields->thumb) $cover = $archive->fields->thumb;
    if (!$cover) $cover = cosolar_content_first_image($archive);
    if (!$cover) $cover = cosolar_random_cover($archive);
    if (!$cover) $cover = cosolar_opt('default_post_cover', '');
    if (!$cover) $cover = cosolar_asset('images/default_post_cover.png');
    return $cover;
}

/**
 * 提取正文第一张图片：兼容 HTML <img> 和 Markdown ![](url) 两种写法，
 * 跳过 svg/ico 图标和 base64 内联图；正文无图返回空，由调用方继续回退。
 */
function cosolar_content_first_image($archive) {
    $text = isset($archive->text) ? (string)$archive->text : '';
    if ($text === '') return '';
    if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $text, $m)) {
        foreach ($m[1] as $u) {
            if (stripos($u, 'data:') === 0) continue;
            if (preg_match('/\.(svg|ico)(\?|$)/i', $u)) continue;
            return $u;
        }
    }
    if (preg_match('/!\[[^\]]*\]\(([^)\s]+)[^)]*\)/', $text, $m)) {
        return $m[1];
    }
    return '';
}

/**
 * 随机封面池：扫描 assets/images/covers 目录下的图片，
 * 按文章 cid 取模确定性分配——同一篇文章永远显示同一张图，刷新不闪变。
 * 目录无图时返回空，由调用方回退到后台设置项或内置默认图。
 */
function cosolar_random_cover($archive) {
    static $pool = null;
    if ($pool === null) {
        $pool = array();
        $dir = dirname(__FILE__) . '/assets/images/covers';
        if (is_dir($dir)) {
            foreach (glob($dir . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) as $f) {
                $pool[] = basename($f);
            }
            sort($pool);
        }
    }
    if (!$pool) return '';
    $cid = isset($archive->cid) ? (int)$archive->cid : 0;
    if ($cid <= 0) $cid = crc32(isset($archive->title) ? (string)$archive->title : uniqid());
    return cosolar_asset('images/covers/' . $pool[$cid % count($pool)]);
}

/**
 * AI 摘要卡片：读取 AiComment 插件写入的 ai_summary 自定义字段并渲染。
 * 渲染后置全局标记，插件的 contentEx 注入会检查该标记避免重复显示。
 */
function cosolar_ai_summary_card($archive) {
    if (empty($archive->fields->ai_summary)) return;
    $summary = trim($archive->fields->ai_summary);
    if ($summary === '') return;
    $GLOBALS['ai_summary_rendered'] = true;
?>
<div class="ai-summary-card">
  <div class="ai-summary-head">
    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
    <span>AI 摘要</span>
    <span class="ai-summary-note">由 AI 生成，仅供参考</span>
  </div>
  <div class="ai-summary-body"><?php echo nl2br(htmlspecialchars($summary)); ?></div>
</div>
<?php
}

/**
 * 纯文本摘要
 */
function cosolar_excerpt($archive, $len = 130) {
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags($archive->text)));
    $text = preg_replace('/^<!--more-->/', '', $text);
    if (function_exists('mb_strimwidth')) {
        return htmlspecialchars(mb_strimwidth($text, 0, $len * 2, '...', 'UTF-8'));
    }
    return htmlspecialchars(substr($text, 0, $len * 2));
}

/**
 * 轮播默认背景图
 */
function cosolar_featured_cover($archive = NULL) {
    $usePostCover = cosolar_flag('featured_cover_fallback', false);
    if ($usePostCover && $archive && isset($archive->fields)) {
        $c = '';
        if (isset($archive->fields->cover) && $archive->fields->cover) $c = $archive->fields->cover;
        if (!$c && isset($archive->fields->thumb) && $archive->fields->thumb) $c = $archive->fields->thumb;
        if ($c) return $c;
    }
    $cover = cosolar_opt('featured_cover', '');
    if ($cover) return $cover;
    return cosolar_asset('images/featured-default.png');
}

/**
 * Hero 区封面（配置 → 内置默认图）
 */
function cosolar_hero_cover($optName) {
    $cover = cosolar_opt($optName, '');
    return $cover ? $cover : cosolar_asset('images/featured-default.png');
}

/**
 * 分页 URL 构造（基于当前路径，/page/n/ 形式）
 */
function cosolar_page_url($n) {
    $options = Typecho_Widget::widget('Widget_Options');
    $request = Typecho_Request::getInstance();
    $path = $request->getPathInfo();
    $path = preg_replace('#/page/\d+/?#', '/', $path);
    $path = '/' . trim($path, '/') . '/';
    $path = str_replace('//', '/', $path);
    if ($n > 1) $path .= 'page/' . intval($n) . '/';
    return rtrim($options->index, '/') . $path;
}

/**
 * 输出与原版一致的分页导航
 */
function cosolar_pagination($archive) {
    $pageSize = intval($archive->parameter->pageSize);
    if ($pageSize <= 0) $pageSize = 10;
    $current = intval($archive->_currentPage);
    $total = 0;
    if (method_exists($archive, 'getTotal')) $total = intval($archive->getTotal());
    if ($total <= 0 && isset($archive->_total)) $total = intval($archive->_total);
    if ($total <= 0) {
        $stat = cosolar_stat();
        $total = $stat['posts'];
    }
    $totalPages = max(1, intval(ceil($total / $pageSize)));
    if ($totalPages <= 1) return;

    $hasPrev = $current > 1;
    $hasNext = $current < $totalPages;

    echo '<nav class="pagination" data-current="' . $current . '" data-total="' . $totalPages . '">';
    if ($hasPrev) {
        echo '<a class="page-first" href="' . cosolar_page_url(1) . '" aria-label="首页"><span class="page-arrow">«</span><span class="page-label">首页</span></a>';
        echo '<a class="page-prev" href="' . cosolar_page_url($current - 1) . '" aria-label="上一页"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><polyline points="15 18 9 12 15 6"/></svg></a>';
    }
    echo '<span class="page-num is-current">' . $current . '</span>';
    if ($hasNext) {
        echo '<a class="page-next" href="' . cosolar_page_url($current + 1) . '" aria-label="下一页"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><polyline points="9 18 15 12 9 6"/></svg></a>';
        echo '<a class="page-last" href="' . cosolar_page_url($totalPages) . '" aria-label="末页"><span class="page-label">末页</span><span class="page-arrow">»</span></a>';
    }
    echo '<form class="pagination-jump" aria-label="跳转页码" data-base="' . htmlspecialchars(cosolar_page_url(999999)) . '"><span class="jump-text">跳至</span><input type="number" class="jump-input" min="1" max="' . $totalPages . '" placeholder="页码" /><span class="jump-text">页</span><button type="submit" class="jump-btn" aria-label="跳转">Go</button></form>';
    echo '</nav>';
}

/**
 * 导航菜单：首页 + 系统分类（可在主题设置关闭）+ 独立页面（slug 匹配内置图标）
 */
function cosolar_nav($archive) {
    $options = Typecho_Widget::widget('Widget_Options');
    $icons = array(
        'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-4M9 22V12h6v10"/></svg>',
        'categories' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>',
        'tags' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
        'archives' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>',
        'links' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
        'page' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
    );
    echo '<a href="' . $options->siteUrl . '"' . ($archive->is('index') ? ' class="active"' : '') . '>' . $icons['home'] . '<span>首页</span></a>';

    /* 自动调用系统分类（参考用户旧模板：首页后紧跟分类菜单），图标按名称智能匹配 */
    if (cosolar_flag('nav_show_categories', true)) {
        $navCatLimit = max(1, intval(cosolar_opt('nav_categories_count', '6')));
        Typecho_Widget::widget('Widget_Metas_Category_List', 'ignoreZeroCount=1&limit=' . $navCatLimit)->to($navCats);
        $navIdx = 0;
        while ($navCats->next()) {
            $active = $archive->is('category', $navCats->slug) ? ' class="active"' : '';
            echo '<a href="' . $navCats->permalink . '"' . $active . '>' . cosolar_nav_icon($navCats->name, $navCats->slug, $navIdx) . '<span>' . htmlspecialchars($navCats->name) . '</span></a>';
            $navIdx++;
        }
    }

    Typecho_Widget::widget('Widget_Contents_Page_List')->to($pages);
    while ($pages->next()) {
        $slug = $pages->slug;
        $icon = isset($icons[$slug]) ? $icons[$slug] : cosolar_nav_icon($pages->title, $slug, 0, $icons['page']);
        $active = $archive->is('page', $slug) ? ' class="active"' : '';
        echo '<a href="' . $pages->permalink . '"' . $active . '>' . $icon . '<span>' . htmlspecialchars($pages->title) . '</span></a>';
    }
}

/**
 * 导航图标智能匹配：按分类/页面名称与 slug 中的关键词返回对应 SVG，
 * 匹配不到时按序号轮换一组图标，保证每项看起来都不一样。
 */
function cosolar_nav_icon($name, $slug = '', $index = 0, $fallback = '') {
    static $map = NULL;
    static $pool = NULL;
    if ($map === NULL) {
        $svg = function($inner) {
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';
        };
        $map = array(
            /* 生活日常 */
            array(array('生活', '日常', '随笔', '日记', '记录', 'life', 'daily', 'note'),
                '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>'),
            /* 技术代码 */
            array(array('技术', '代码', '编程', '开发', '教程', '前端', '后端', 'tech', 'code', 'dev', 'coding'),
                '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>'),
            /* AI 智能 */
            array(array('智能', 'ai', '机器人', '机器学习', '深度学习', 'gpt', 'chatgpt', 'model'),
                '<rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>'),
            /* 关于 */
            array(array('关于', 'about', 'contact', '联系'),
                '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'),
            /* 资源分享 */
            array(array('分享', '资源', '收藏', '推荐', 'share', 'resource'),
                '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>'),
            /* 旅行 */
            array(array('旅行', '旅游', '出行', 'travel'),
                '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>'),
            /* 阅读读书 */
            array(array('读书', '阅读', '书', 'book', 'read'),
                '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>'),
            /* 音乐 */
            array(array('音乐', 'music', '歌'),
                '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>'),
            /* 摄影图片 */
            array(array('摄影', '照片', '图片', '相册', 'photo', 'camera'),
                '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>'),
            /* 影视 */
            array(array('电影', '影视', '视频', 'movie', 'film', 'video'),
                '<rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="7" x2="7" y2="7"/><line x1="2" y1="17" x2="7" y2="17"/><line x1="17" y1="17" x2="22" y2="17"/><line x1="17" y1="7" x2="22" y2="7"/>'),
            /* 杂项其他 */
            array(array('杂', '其他', '默认', 'misc', 'other', 'default'),
                '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'),
        );
        foreach ($map as $k => $v) { $map[$k][1] = $svg($v[1]); }
        /* 轮换池：未命中关键词时按序号取用，彼此不同 */
        $pool = array(
            $svg('<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>'),
            $svg('<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>'),
            $svg('<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>'),
            $svg('<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>'),
        );
    }
    $text = function_exists('mb_strtolower') ? mb_strtolower($name . ' ' . $slug, 'UTF-8') : strtolower($name . ' ' . $slug);
    foreach ($map as $entry) {
        foreach ($entry[0] as $kw) {
            if ($kw !== '' && (function_exists('mb_strpos') ? mb_strpos($text, $kw, 0, 'UTF-8') !== false : strpos($text, $kw) !== false)) {
                return $entry[1];
            }
        }
    }
    if ($fallback !== '') return $fallback;
    return $pool[$index % count($pool)];
}

/**
 * 搜索 / 用户区使用的站点入口
 */
function cosolar_search_url($keyword = '') {
    $options = Typecho_Widget::widget('Widget_Options');
    return rtrim($options->index, '/') . '/search/' . urlencode($keyword) . '/';
}

/**
 * 站内链接补全：以 / 开头的相对路径统一拼到站点入口（含 index.php，兼容未开启伪静态）；
 * 绝对 URL（http/https/mailto 等）与空值原样返回。
 */
function cosolar_url($path) {
    $path = trim(strval($path));
    if ($path === '' || preg_match('#^(https?:)?//#i', $path) || preg_match('#^(mailto|tel|javascript):#i', $path)) {
        return $path;
    }
    $options = Typecho_Widget::widget('Widget_Options');
    return rtrim($options->index, '/') . '/' . ltrim($path, '/');
}

/**
 * 判断指定 slug 的独立页面是否存在（用于门控指向自定义页面的链接，避免 404）
 */
function cosolar_page_exists($slug) {
    static $slugs = NULL;
    if ($slugs === NULL) {
        $slugs = array();
        Typecho_Widget::widget('Widget_Contents_Page_List')->to($cosolarPs);
        while ($cosolarPs->next()) $slugs[] = $cosolarPs->slug;
    }
    return in_array($slug, $slugs);
}

/**
 * 上一篇 / 下一篇文章（上一篇 = 发布时间更早，下一篇 = 更新）
 * 返回 array('prev' => array('url'=>, 'title'=>) 或 NULL, 'next' => ...)
 */
function cosolar_prev_next($archive) {
    $db = Typecho_Db::get();
    $options = Typecho_Widget::widget('Widget_Options');
    $build = function ($row) use ($options) {
        if (!$row) return NULL;
        $row['year'] = date('Y', $row['created']);
        $row['month'] = date('m', $row['created']);
        $row['day'] = date('d', $row['created']);
        return array(
            'url' => Typecho_Router::url('post', $row, $options->index),
            'title' => $row['title'],
        );
    };
    $prev = $db->fetchRow($db->select('cid', 'title', 'slug', 'created')->from('table.contents')
        ->where('created < ? AND type = ? AND status = ?', $archive->created, 'post', 'publish')
        ->order('created', Typecho_Db::SORT_DESC)->limit(1));
    $next = $db->fetchRow($db->select('cid', 'title', 'slug', 'created')->from('table.contents')
        ->where('created > ? AND type = ? AND status = ?', $archive->created, 'post', 'publish')
        ->order('created', Typecho_Db::SORT_ASC)->limit(1));
    return array('prev' => $build($prev), 'next' => $build($next));
}

/**
 * 顶栏迷你日历：当月日历网格，有文章的日期加标记点。
 * 直接 echo HTML，配合 handsome.css 的 .hs-cal-* 样式。
 */
function cosolar_mini_calendar() {
    $ts = time();
    $year = intval(date('Y', $ts));
    $month = intval(date('n', $ts));
    $today = intval(date('j', $ts));
    $firstW = intval(date('w', mktime(0, 0, 0, $month, 1, $year))); /* 1号是星期几(0=周日) */
    $days = intval(date('t', mktime(0, 0, 0, $month, 1, $year)));

    /* 当月文章日期（取时间戳在 PHP 侧归组，兼容 MySQL/SQLite） */
    $start = mktime(0, 0, 0, $month, 1, $year);
    $end = mktime(0, 0, 0, $month + 1, 1, $year);
    $postDays = array();
    $db = Typecho_Db::get();
    $rows = $db->fetchAll($db->select('created')->from('table.contents')
        ->where('created >= ? AND created < ? AND type = ? AND status = ?', $start, $end, 'post', 'publish')
        ->limit(300));
    foreach ($rows as $r) {
        $postDays[intval(date('j', intval($r['created'])))] = true;
    }

    echo '<div class="hs-cal">';
    echo '<div class="hs-cal-head">' . $year . ' 年 ' . $month . ' 月</div>';
    echo '<div class="hs-cal-grid">';
    $weeks = array('日', '一', '二', '三', '四', '五', '六');
    foreach ($weeks as $w) echo '<span class="hs-cal-w">' . $w . '</span>';
    for ($i = 0; $i < $firstW; $i++) echo '<span class="hs-cal-d is-empty"></span>';
    for ($d = 1; $d <= $days; $d++) {
        $cls = 'hs-cal-d';
        if ($d === $today) $cls .= ' is-today';
        $dot = isset($postDays[$d]) ? '<i class="hs-cal-dot"></i>' : '';
        echo '<span class="' . $cls . '">' . $d . $dot . '</span>';
    }
    echo '</div>';
    echo '<div class="hs-cal-foot"><i class="hs-cal-dot"></i> 当天有发布文章</div>';
    echo '</div>';
}

/**
 * 服务器运行状态 + 访客信息
 * Linux 优先读 /proc 与 disk_* 函数，每一项都有降级（读不到显示「未知」或不渲染），
 * 免费虚拟主机 / Windows 环境也不会报错。
 */
function cosolar_server_info() {
    static $cache = null;
    if ($cache !== null) return $cache;

    $info = array(
        'os'          => '未知',
        'cpu_cores'   => 0,
        'cpu_percent' => null,
        'mem_total'   => 0,
        'mem_used'    => 0,
        'mem_percent' => null,
        'mem_buffers' => 0,
        'mem_cached'  => 0,
        'disk_total'  => 0,
        'disk_used'   => 0,
        'disk_percent'=> null,
        'load'        => null,
        'uptime'      => '',
        'server_soft' => isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : '未知',
        'protocol'    => isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.1',
        'php_version' => PHP_VERSION,
    );

    /* 操作系统：只显示发行版名 + 版本号，简短大概即可（如 Debian 12 / Ubuntu 22.04） */
    if (is_readable('/etc/os-release')) {
        $osr = @file_get_contents('/etc/os-release');
        $name = ''; $ver = '';
        if ($osr && preg_match('/^NAME="?([^"\n]+)"?/m', $osr, $m)) $name = trim($m[1]);
        if ($osr && preg_match('/^VERSION_ID="?([^"\n]+)"?/m', $osr, $m)) $ver = trim($m[1]);
        if ($name !== '') {
            $name = preg_replace('/\s.*$/', '', $name); /* 只取第一个单词：Debian GNU/Linux → Debian */
            $info['os'] = trim($name . ($ver !== '' ? ' ' . $ver : ''));
        }
    }
    if ($info['os'] === '未知') {
        $info['os'] = php_uname('s'); /* 兜底只写系统大类（Linux），不带内核版本 */
    }

    /* CPU 核心数 */
    if (is_readable('/proc/cpuinfo')) {
        $ci = @file_get_contents('/proc/cpuinfo');
        if ($ci) $info['cpu_cores'] = preg_match_all('/^processor\s*:/m', $ci, $mm);
    }

    /* CPU 使用率：两次采样 /proc/stat，间隔 0.1 秒 */
    if (is_readable('/proc/stat')) {
        $readCpu = function () {
            $s = @file('/proc/stat', FILE_IGNORE_NEW_LINES);
            if (!$s || !preg_match('/^cpu\s+(.+)$/', $s[0], $m)) return null;
            $v = preg_split('/\s+/', trim($m[1]));
            $idle = (float)$v[3] + (float)(isset($v[4]) ? $v[4] : 0);
            $total = 0.0;
            foreach ($v as $x) $total += (float)$x;
            return array($idle, $total);
        };
        $a = $readCpu();
        if ($a) {
            usleep(100000);
            clearstatcache();
            $b = $readCpu();
            if ($b && $b[1] > $a[1]) {
                $info['cpu_percent'] = max(0, min(100, round((1 - ($b[0] - $a[0]) / ($b[1] - $a[1])) * 100, 1)));
            }
        }
    }

    /* 内存 */
    if (is_readable('/proc/meminfo')) {
        $mi = @file_get_contents('/proc/meminfo');
        if ($mi) {
            $getKb = function ($k) use ($mi) {
                return preg_match('/^' . $k . ':\s+(\d+)\s*kB/m', $mi, $m) ? (float)$m[1] * 1024 : 0;
            };
            $total = $getKb('MemTotal');
            $avail = $getKb('MemAvailable');
            $info['mem_buffers'] = $getKb('Buffers');
            $info['mem_cached']  = $getKb('Cached');
            if ($total > 0) {
                $used = $avail > 0 ? ($total - $avail) : ($total - $getKb('MemFree'));
                $info['mem_total']   = $total;
                $info['mem_used']    = max(0, $used);
                $info['mem_percent'] = round($used / $total * 100, 1);
            }
        }
    }

    /* 磁盘（站点所在分区） */
    $dt = @disk_total_space(__TYPECHO_ROOT_DIR__);
    $df = @disk_free_space(__TYPECHO_ROOT_DIR__);
    if ($dt > 0 && $df !== false) {
        $info['disk_total']   = $dt;
        $info['disk_used']    = $dt - $df;
        $info['disk_percent'] = round(($dt - $df) / $dt * 100, 1);
    }

    /* 系统负载（1 / 5 / 15 分钟） */
    if (function_exists('sys_getloadavg')) {
        $la = @sys_getloadavg();
        if (is_array($la) && isset($la[0])) {
            $info['load'] = round($la[0], 2) . ' / ' . round($la[1], 2) . ' / ' . round($la[2], 2);
        }
    }

    /* 持续运行时间 */
    if (is_readable('/proc/uptime')) {
        $up = @file_get_contents('/proc/uptime');
        if ($up) {
            $parts = explode(' ', trim($up));
            $sec = (int)floatval($parts[0]);
            $d = floor($sec / 86400);
            $h = floor(($sec % 86400) / 3600);
            $m2 = floor(($sec % 3600) / 60);
            $info['uptime'] = ($d > 0 ? $d . ' 天 ' : '') . $h . ' 小时 ' . $m2 . ' 分钟';
        }
    }

    /* 访客信息 */
    $ip = '';
    foreach (array('HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR') as $k) {
        if (!empty($_SERVER[$k])) { $ip = trim(explode(',', $_SERVER[$k])[0]); break; }
    }
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $browser = '未知浏览器';
    if (preg_match('/Edg(e|A|iOS)?\/([\d.]+)/', $ua, $m)) $browser = 'Edge ' . $m[2];
    elseif (preg_match('/Chrome\/([\d.]+)/', $ua, $m) && !preg_match('/Edg/i', $ua)) $browser = 'Chrome ' . $m[1];
    elseif (preg_match('/Firefox\/([\d.]+)/', $ua, $m)) $browser = 'Firefox ' . $m[1];
    elseif (preg_match('/Version\/([\d.]+).*Safari/', $ua, $m)) $browser = 'Safari ' . $m[1];
    $device = '桌面设备';
    if (preg_match('/iPad|Tablet/i', $ua)) $device = '平板设备';
    elseif (preg_match('/Mobile|iPhone|Android|HarmonyOS/i', $ua)) $device = '移动设备';
    $lang = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? trim(explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'])[0]) : '未知';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    $info['visitor'] = array(
        'ip'      => $ip !== '' ? $ip : '未知',
        'browser' => $browser,
        'device'  => $device,
        'method'  => isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET',
        'scheme'  => $https ? 'HTTPS' : 'HTTP',
        'host'    => isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '未知',
        'lang'    => $lang !== '' ? $lang : '未知',
    );

    $cache = $info;
    return $info;
}

/** 字节数人性化显示 */
function cosolar_fmt_bytes($b) {
    $b = (float)$b;
    if ($b >= 1099511627776) return round($b / 1099511627776, 1) . ' TB';
    if ($b >= 1073741824)    return round($b / 1073741824, 1) . ' GB';
    if ($b >= 1048576)       return round($b / 1048576, 1) . ' MB';
    if ($b >= 1024)          return round($b / 1024, 1) . ' KB';
    return $b . ' B';
}

/** 运行状态：占用进度条（CPU / 内存 / 磁盘），返回 HTML */
function cosolar_server_bars_html() {
    $srv = cosolar_server_info();
    $bars = array(
        array('CPU 占用', $srv['cpu_percent'], $srv['cpu_cores'] > 0 ? $srv['cpu_cores'] . ' 核心' : ''),
        array('内存占用', $srv['mem_percent'], $srv['mem_total'] > 0 ? cosolar_fmt_bytes($srv['mem_used']) . ' / ' . cosolar_fmt_bytes($srv['mem_total']) : ''),
        array('磁盘占用', $srv['disk_percent'], $srv['disk_total'] > 0 ? cosolar_fmt_bytes($srv['disk_used']) . ' / ' . cosolar_fmt_bytes($srv['disk_total']) : ''),
    );
    $html = '';
    foreach ($bars as $bar) {
        if ($bar[1] === null) continue;
        $w = min(100, max(0, $bar[1]));
        $html .= '<div class="hs-srv-bar"><div class="hs-srv-bar-head"><span>' . $bar[0] . '</span><b>'
            . $bar[1] . '%' . ($bar[2] !== '' ? ' · ' . htmlspecialchars($bar[2]) : '') . '</b></div>'
            . '<div class="hs-srv-bar-track"><span style="width: ' . $w . '%"></span></div></div>';
    }
    return $html;
}

/** 运行状态：文字信息行（负载 / 持续运行 / 系统 / WEB / PHP / 协议），返回 HTML */
function cosolar_server_rows_html() {
    $srv = cosolar_server_info();
    $icons = array(
        'load'   => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'uptime' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'os'     => '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
        'soft'   => '<rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/>',
        'php'    => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        'proto'  => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    );
    $rows = array();
    if ($srv['load'] !== null)   $rows[] = array('load', '系统负载', $srv['load']);
    if ($srv['uptime'] !== '')   $rows[] = array('uptime', '持续运行', $srv['uptime']);
    $rows[] = array('os', '操作系统', $srv['os']);
    $rows[] = array('soft', 'WEB 服务器', 'PHP ' . $srv['php_version']);
    $rows[] = array('proto', '通信协议', $srv['protocol']);

    $html = '<div class="hs-info-list">';
    foreach ($rows as $r) {
        $html .= '<div class="hs-info-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
            . $icons[$r[0]] . '</svg>' . $r[1] . ' <b>' . htmlspecialchars($r[2]) . '</b></div>';
    }
    $html .= '</div>';
    return $html;
}

/** 顶栏：查找使用指定自定义模板的已发布独立页面，返回永久链接（不存在返回空串） */
function cosolar_page_url_by_template($template) {
    static $cache = array();
    if (array_key_exists($template, $cache)) return $cache[$template];
    $db = Typecho_Db::get();
    $row = $db->fetchRow($db->select('cid', 'slug')->from('table.contents')
        ->where('type = ? AND status = ? AND template = ?', 'page', 'publish', $template)
        ->order('cid', Typecho_Db::SORT_ASC)->limit(1));
    $url = '';
    if ($row) {
        $options = Typecho_Widget::widget('Widget_Options');
        $name = trim($row['slug']) !== '' ? $row['slug'] : $row['cid'];
        $url = Typecho_Common::url($name . '.html', $options->index);
    }
    $cache[$template] = $url;
    return $url;
}

/** 顶栏 · 站点统计缩略面板：优先读取 VisitorLoggerPro 访客日志表（今日/昨日/累计 PV、今日 UV），无表时回退主题自带统计 */
function cosolar_stats_panel_html() {
    $db = Typecho_Db::get();
    $todayPV = $todayUV = $ydayPV = $totalPV = NULL;
    try {
        $today    = date('Y-m-d 00:00:00');
        $tomorrow = date('Y-m-d 00:00:00', strtotime('+1 day'));
        $yday     = date('Y-m-d 00:00:00', strtotime('-1 day'));
        $todayPV = intval($db->fetchObject($db->select(array('COUNT(*)' => 'num'))->from('table.visitor_log')
            ->where('time >= ? AND time < ?', $today, $tomorrow))->num);
        $todayUV = intval($db->fetchObject($db->select(array('COUNT(DISTINCT ip)' => 'num'))->from('table.visitor_log')
            ->where('time >= ? AND time < ?', $today, $tomorrow))->num);
        $ydayPV = intval($db->fetchObject($db->select(array('COUNT(*)' => 'num'))->from('table.visitor_log')
            ->where('time >= ? AND time < ?', $yday, $today))->num);
        $totalPV = intval($db->fetchObject($db->select(array('COUNT(*)' => 'num'))->from('table.visitor_log'))->num);
    } catch (Exception $e) {
        $todayPV = $todayUV = $ydayPV = $totalPV = NULL;
    }

    $cards = array();
    if ($todayPV !== NULL) {
        $cards = array(
            array('今日访问', $todayPV),
            array('今日访客', $todayUV),
            array('昨日访问', $ydayPV),
            array('累计访问', $totalPV),
        );
    } else {
        $stat = cosolar_stat();
        $cards = array(
            array('文章数目', $stat['posts']),
            array('评论数目', $stat['comments']),
            array('累计访问', $stat['views']),
            array('运行天数', max(1, intval((time() - $stat['join_ts']) / 86400) + 1)),
        );
    }

    $html = '<div class="hs-mini-stats">';
    foreach ($cards as $c) {
        $html .= '<div class="hs-mini-stat"><b>' . $c[1] . '</b><span>' . $c[0] . '</span></div>';
    }
    $html .= '</div>';

    $statsUrl = cosolar_page_url_by_template('visitor-stats.php');
    if ($statsUrl !== '') {
        $html .= '<a class="hs-mini-more" href="' . htmlspecialchars($statsUrl) . '">查看详细统计'
            . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></a>';
    }
    return $html;
}

/** 访客信息行（IP / 浏览器 / 设备 / 连接 / 语言 / 域名），返回 HTML */
function cosolar_visitor_rows_html() {
    $srv = cosolar_server_info();
    $vis = $srv['visitor'];
    $icons = array(
        'ip'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'browser' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="4.93" y1="4.93" x2="9.17" y2="9.17"/><line x1="14.83" y1="14.83" x2="19.07" y2="19.07"/><line x1="14.83" y1="9.17" x2="19.07" y2="4.93"/><line x1="4.93" y1="19.07" x2="9.17" y2="14.83"/>',
        'device'  => '<rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
        'link'    => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'lang'    => '<path d="M3 11l19-9-9 19-2-8-8-2z"/>',
        'host'    => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    );
    $rows = array(
        array('ip', '您的 IP', $vis['ip']),
        array('browser', '浏览器', $vis['browser']),
        array('device', '您的设备', $vis['device']),
        array('link', '连接类型', $vis['scheme'] . ' · ' . $vis['method']),
        array('lang', '服务语言', $vis['lang']),
        array('host', '当前域名', $vis['host']),
    );
    $html = '<div class="hs-info-list">';
    foreach ($rows as $r) {
        $html .= '<div class="hs-info-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
            . $icons[$r[0]] . '</svg>' . $r[1] . ' <b>' . htmlspecialchars($r[2]) . '</b></div>';
    }
    $html .= '</div>';
    return $html;
}

/** 本地音乐列表解析：每行「歌名|歌手|音频地址|封面地址(可选)」，返回歌曲数组 */
function cosolar_music_local_songs() {
    static $songs = NULL;
    if ($songs !== NULL) return $songs;
    $songs = array();
    $raw = trim(cosolar_opt('music_local_list', ''));
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $parts = array_map('trim', explode('|', $line));
        if (count($parts) < 3 || $parts[2] === '') continue;
        $songs[] = array(
            'name'   => $parts[0] !== '' ? $parts[0] : '未知曲目',
            'artist' => $parts[1],
            'url'    => $parts[2],
            'cover'  => isset($parts[3]) ? $parts[3] : '',
        );
    }
    return $songs;
}

/** 音乐播放器是否启用：三栏形态 + 顶栏音乐开关 + 有可用音源（本地列表或第三方歌单 ID） */
function cosolar_music_on() {
    if (cosolar_opt('layout_mode', 'handsome') === 'classic') return false;
    if (!cosolar_flag('topbar_music', true)) return false;
    if (cosolar_opt('music_server', 'local') === 'local') {
        return count(cosolar_music_local_songs()) > 0;
    }
    return trim(cosolar_opt('music_id', '')) !== '';
}

/**
 * 主题版权信息（酷哇网 Kwa）
 * 发布版做混淆处理：内容 base64 分段存放，运行时解码输出；
 * 附带温和自检：页脚版权被移除时，自动在页面底部补回一条简化署名。
 * 请保留页脚版权与官网链接，这是对免费开源作者最基本的支持。
 */
function cosolar_credit() {
    $p = array(
        'PHNwYW4gY2xhc3M9ImZvb3Rlci1wb3dlcmVkLWl0ZW0iIGl',
        'kPSJrd2EtY3JlZGl0Ij48c3Bhbj5UaGVtZTwvc3Bhbj48YS',
        'BocmVmPSJodHRwczovL3d3dy5rd2EuY2MvIiB0YXJnZXQ9I',
        'l9ibGFuayIgcmVsPSJub29wZW5lciI+6YW35ZOH572RIEt3',
        'YTwvYT48L3NwYW4+',
    );
    $j = array(
        'KGZ1bmN0aW9uKCl7ZnVuY3Rpb24gX29rKCl7dmFyIGU9ZG9',
        'jdW1lbnQuZ2V0RWxlbWVudEJ5SWQoJ2t3YS1jcmVkaXQnKT',
        'tyZXR1cm4gISEoZSYmZS5xdWVyeVNlbGVjdG9yKCdhW2hyZ',
        'WYqPSJrd2EuY2MiXScpKTt9ZnVuY3Rpb24gX2ZpeCgpe2lm',
        'KF9vaygpKXJldHVybjt2YXIgZD1kb2N1bWVudC5jcmVhdGV',
        'FbGVtZW50KCdkaXYnKTtkLnN0eWxlLmNzc1RleHQ9J3RleH',
        'QtYWxpZ246Y2VudGVyO2ZvbnQtc2l6ZToxMnB4O3BhZGRpb',
        'mc6OHB4IDA7b3BhY2l0eTouNjUnO2QuaW5uZXJIVE1MPWF0',
        'b2IoJ1BHRWdhSEpsWmowaWFIUjBjSE02THk5M2QzY3VhM2R',
        'oTG1Oakx5SWdkR0Z5WjJWMFBTSmZZbXhoYm1zaUlISmxiRD',
        'BpYm05dmNHVnVaWElpSUhOMGVXeGxQU0pqYjJ4dmNqcHBib',
        'WhsY21sMElqNVVhR1Z0WlNCaWVTRHBoYmZsazRmbnZaRWdT',
        'M2RoUEM5aFBnPT0nKTtkb2N1bWVudC5ib2R5LmFwcGVuZEN',
        'oaWxkKGQpO31pZihkb2N1bWVudC5yZWFkeVN0YXRlPT09J2',
        'xvYWRpbmcnKXtkb2N1bWVudC5hZGRFdmVudExpc3RlbmVyK',
        'CdET01Db250ZW50TG9hZGVkJyxmdW5jdGlvbigpe3NldFRp',
        'bWVvdXQoX2ZpeCw2MDApO30pO31lbHNle3NldFRpbWVvdXQ',
        'oX2ZpeCw2MDApO319KSgpOw==',
    );
    $html = base64_decode(implode('', $p));
    $js = base64_decode(implode('', $j));
    return $html . '<script>' . $js . '</script>';
}
