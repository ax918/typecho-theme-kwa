<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$colorScheme = cosolar_opt('color_scheme', 'auto');
$iconCss = cosolar_opt('icon_css_url', '');
$fontCss = cosolar_opt('font_css_url', '');
$monoCss = cosolar_opt('mono_css_url', '');
$fontFamily = cosolar_opt('font_family', '');
$monoFamily = cosolar_opt('mono_family', '');
$primaryColor = cosolar_opt('primary_color', '#10B981');
$contentWidth = cosolar_opt('content_width', '1200');
$sidebarWidth = cosolar_opt('sidebar_width', '320');
$contentGap = cosolar_opt('content_gap', '24');
$tocWidth = cosolar_opt('toc_width', '');
/* 目录宽度留空时自动计算：让文章页正文与首页正文等宽。
   公式推导：首页正文 = 容器 - 侧栏 - 间距；文章页正文 = 容器 - 56(操作条) - 2*间距 - 目录。
   两者相等 → 目录 = 侧栏 - 56 - 间距 */
if (!is_numeric($tocWidth) || intval($tocWidth) <= 0) {
    $tocWidth = max(160, intval($sidebarWidth) - 56 - intval($contentGap));
}

/* Handsome 外壳：页面背景色 + 顶栏小部件开关 + 音乐播放器配置 */
$layoutMode = cosolar_opt('layout_mode', 'handsome');
if ($layoutMode !== 'classic') $layoutMode = 'handsome';
$pageBg = trim(cosolar_opt('page_bg_color', ''));
$tbClock = cosolar_flag('topbar_clock', true);
$tbDark = cosolar_flag('topbar_dark', true);
$tbFont = cosolar_flag('topbar_font', true);
$tbSearch = cosolar_flag('topbar_search', true);
$tbMusic = cosolar_flag('topbar_music', true);
$tbShare = cosolar_flag('topbar_share', true);
$tbServer = cosolar_flag('topbar_server', true);
$tbVisitor = cosolar_flag('topbar_visitor', true);
$tbStats = cosolar_flag('topbar_stats', true);
$tbArchives = cosolar_flag('topbar_archives', false);
$tbTags = cosolar_flag('topbar_tags', false);
$tbLinks = cosolar_flag('topbar_links', false);
$tbRss = cosolar_flag('topbar_rss', true);
/* 归档 / 标签 / 友链直达链接（对应模板页面存在才取得到地址） */
$tbArchivesUrl = $tbArchives ? cosolar_page_url_by_template('archives.php') : '';
$tbTagsUrl = $tbTags ? cosolar_page_url_by_template('tags.php') : '';
$tbLinksUrl = $tbLinks ? cosolar_page_url_by_template('links.php') : '';
$tbRssUrl = $tbRss ? Typecho_Common::url('feed/', $this->options->index) : '';
$musicId = trim(cosolar_opt('music_id', ''));
$musicOn = cosolar_music_on();
$musicServer = cosolar_opt('music_server', 'local');
$musicType = cosolar_opt('music_type', 'playlist');
$musicOrder = cosolar_opt('music_order', 'list');
$musicAutoplay = cosolar_flag('music_autoplay', false) ? 'true' : 'false';
$musicVolume = cosolar_opt('music_volume', '0.7');

/* 页面背景 */
$lightBgType = cosolar_opt('light_bg_type', 'none');
$lightBgImage = cosolar_opt('light_bg_image', '');
$lightBgImageOpacity = cosolar_opt('light_bg_image_opacity', '0.2');
$lightBgDynamicType = cosolar_opt('light_bg_dynamic_type', 'particles');
$lightBgDynamicColor1 = cosolar_opt('light_bg_dynamic_color1', '#10B981');
$lightBgDynamicColor2 = cosolar_opt('light_bg_dynamic_color2', '#3B82F6');
$lightBgDynamicOpacity = cosolar_opt('light_bg_dynamic_opacity', '0.15');
$darkBgType = cosolar_opt('dark_bg_type', 'none');
$darkBgImage = cosolar_opt('dark_bg_image', '');
$darkBgImageOpacity = cosolar_opt('dark_bg_image_opacity', '0.2');
$darkBgDynamicType = cosolar_opt('dark_bg_dynamic_type', 'stars');
$darkBgDynamicColor1 = cosolar_opt('dark_bg_dynamic_color1', '#10B981');
$darkBgDynamicColor2 = cosolar_opt('dark_bg_dynamic_color2', '#3B82F6');
$darkBgDynamicOpacity = cosolar_opt('dark_bg_dynamic_opacity', '0.15');
$hasLightBg = $lightBgType !== 'none';
$hasDarkBg = $darkBgType !== 'none';

/* 左栏头像：优先 Logo 图片，其次作者头像设置，最后站名首字 */
$leftAvatar = cosolar_opt('author_avatar', '');
if ($leftAvatar === '') $leftAvatar = cosolar_opt('logo_image', '');
$leftName = cosolar_opt('logo_text', $this->options->title);
$leftTagline = cosolar_opt('tagline', $this->options->description);
/* 三栏左栏顶部横幅：留空用主题自带酷哇网艺术字 Logo */
$hsLeftBannerShow = cosolar_flag('hs_left_banner_show', true);
$hsLeftBanner = trim(cosolar_opt('hs_left_banner', ''));
if ($hsLeftBanner === '') $hsLeftBanner = cosolar_asset('images/logo_text.png');
/* 网站图标：留空用主题自带徽章 */
$faviconUrl = trim(cosolar_opt('favicon_url', ''));
if ($faviconUrl === '') $faviconUrl = cosolar_asset('images/favicon.png');
?>
<!doctype html>
<html lang="zh-CN" data-color-scheme="<?php echo htmlspecialchars($colorScheme); ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($faviconUrl); ?>" />
  <link rel="apple-touch-icon" href="<?php echo cosolar_asset('images/apple-touch-icon.png'); ?>" />
  <title><?php
    if ($this->is('index')) {
        $this->options->title();
    } elseif ($this->is('post') || $this->is('page')) {
        $this->title(); echo ' - '; $this->options->title();
    } elseif ($this->is('archive')) {
        $this->archiveTitle(array('category' => _t('%s'), 'tag' => _t('%s'), 'author' => _t('%s'), 'date' => _t('%s')), '', ' - ');
        $this->options->title();
    } else {
        echo '页面未找到 - '; $this->options->title();
    }
  ?></title>
  <?php $this->header('generator=&pingback=&xmlrpc=&wlw='); ?>

  <!-- 图标库资源加载：Iconify 默认，iconfont 可自定义 CSS -->
  <script src="https://code.iconify.design/iconify-icon/2.3.0/iconify-icon.min.js"></script>
  <?php if ($iconCss): ?>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($iconCss); ?>" />
  <?php endif; ?>

  <?php if ($fontCss): ?>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($fontCss); ?>" media="print" onload="this.media = 'all'" />
  <?php else: ?>
  <link rel="stylesheet" href="//npm.elemecdn.com/lxgw-wenkai-screen-webfont/style.css" media="print" onload="this.media = 'all'" />
  <?php endif; ?>
  <!-- 导航栏字体：小米 MiSans（CDN 异步加载，Regular 400；粗体由浏览器合成） -->
  <link rel="stylesheet" href="https://fastly.jsdelivr.net/npm/misans-webfont@4.3.1/misans/misans-regular/result.min.css" media="print" onload="this.media = 'all'" />
  <?php if ($monoCss): ?>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($monoCss); ?>" media="print" onload="this.media = 'all'" />
  <?php endif; ?>

  <style>
    :root {
      --color-primary: <?php echo htmlspecialchars($primaryColor); ?> !important;
      --container-max: <?php echo intval($contentWidth); ?>px !important;
      --sidebar-width: <?php echo intval($sidebarWidth); ?>px !important;
      --content-gap: <?php echo intval($contentGap); ?>px !important;
      --toc-width: <?php echo intval($tocWidth); ?>px !important;
      <?php if ($fontFamily): ?>--font-sans: <?php echo htmlspecialchars($fontFamily); ?> !important;<?php endif; ?>
      <?php if ($monoFamily): ?>--font-mono: <?php echo htmlspecialchars($monoFamily); ?> !important;<?php endif; ?>
    }
    <?php if ($pageBg): ?>
    /* 自定义页面背景色：只作用于浅色模式，深色模式保持自带背景 */
    html:not([data-theme="dark"]) { --color-bg: <?php echo htmlspecialchars($pageBg); ?> !important; }
    <?php endif; ?>
    /* 三栏形态：左右侧栏宽度（后台「布局宽度」可调） */
    body.hs-mode { --hs-left-w: <?php echo intval(cosolar_opt('hs_left_width', '264')); ?>px !important; }
    body.hs-mode .layout-grid { grid-template-columns: 1fr <?php echo intval(cosolar_opt('hs_right_width', '264')); ?>px !important; }
  </style>

  <!-- 主题色防闪烁：必须在 head 同步执行 -->
  <script>
    (function () {
      var saved = localStorage.getItem("cosolar-theme");
      var scheme = document.documentElement.getAttribute("data-color-scheme") || "auto";
      var theme =
        saved ||
        (scheme === "auto"
          ? window.matchMedia("(prefers-color-scheme: dark)").matches
            ? "dark"
            : "light"
          : scheme);
      document.documentElement.setAttribute("data-theme", theme);
      document.documentElement.setAttribute("data-color-scheme", theme);
    })();
  </script>
  <?php
  if ($this->is('index')) {
      $entryJs = 'index-CMyLYrmF.js';
  } elseif ($this->is('post')) {
      $entryJs = 'post-ST9k_W1B.js';
  } elseif ($this->is('page', 'links')) {
      $entryJs = 'links-NA--M3E0.js';
  } else {
      $entryJs = 'main-DBfME-JV.js';
  }
  ?>
  <script type="module" crossorigin src="<?php echo cosolar_asset($entryJs); ?>"></script>
  <link rel="modulepreload" crossorigin href="<?php echo cosolar_asset('main-DBfME-JV.js'); ?>" />
  <link rel="stylesheet" crossorigin href="<?php echo cosolar_asset('main-FCklYQjC.css'); ?>" />
  <link rel="stylesheet" href="<?php echo cosolar_asset('extra.css'); ?>?v=20260806g" />
  <?php if ($layoutMode === 'handsome'): ?>
  <?php if ($musicOn): ?>
  <link rel="stylesheet" href="<?php echo cosolar_asset('vendor/APlayer.min.css'); ?>" />
  <?php endif; ?>
  <!-- 三栏形态外壳样式：仅三栏模式加载，避免影响经典两栏布局；v 参数用于更新后强制刷新缓存 -->
  <link rel="stylesheet" href="<?php echo cosolar_asset('handsome.css'); ?>?v=20260808d" />
  <?php endif; ?>
</head>
<body
  class="<?php echo $layoutMode === 'handsome' ? 'hs-mode' : 'classic-mode'; ?>"
  data-light-bg-type="<?php echo htmlspecialchars($lightBgType); ?>"
  data-light-bg-image="<?php echo htmlspecialchars($lightBgImage); ?>"
  data-light-bg-image-opacity="<?php echo htmlspecialchars($lightBgImageOpacity); ?>"
  data-light-bg-dynamic-type="<?php echo htmlspecialchars($lightBgDynamicType); ?>"
  data-light-bg-dynamic-color1="<?php echo htmlspecialchars($lightBgDynamicColor1); ?>"
  data-light-bg-dynamic-color2="<?php echo htmlspecialchars($lightBgDynamicColor2); ?>"
  data-light-bg-dynamic-opacity="<?php echo htmlspecialchars($lightBgDynamicOpacity); ?>"
  data-dark-bg-type="<?php echo htmlspecialchars($darkBgType); ?>"
  data-dark-bg-image="<?php echo htmlspecialchars($darkBgImage); ?>"
  data-dark-bg-image-opacity="<?php echo htmlspecialchars($darkBgImageOpacity); ?>"
  data-dark-bg-dynamic-type="<?php echo htmlspecialchars($darkBgDynamicType); ?>"
  data-dark-bg-dynamic-color1="<?php echo htmlspecialchars($darkBgDynamicColor1); ?>"
  data-dark-bg-dynamic-color2="<?php echo htmlspecialchars($darkBgDynamicColor2); ?>"
  data-dark-bg-dynamic-opacity="<?php echo htmlspecialchars($darkBgDynamicOpacity); ?>"
>
<!-- 页面背景层 -->
<?php if ($hasLightBg || $hasDarkBg): ?>
<div class="site-bg">
  <?php if ($hasLightBg): ?>
  <div class="site-bg-light">
    <?php if ($lightBgType === 'image' && $lightBgImage): ?>
    <div class="site-bg-image-light" style="background-image: url(<?php echo htmlspecialchars($lightBgImage); ?>); --site-bg-img-opacity: <?php echo htmlspecialchars($lightBgImageOpacity); ?>;"></div>
    <?php endif; ?>
    <?php if ($lightBgType === 'dynamic'): ?>
    <canvas class="site-bg-canvas-light"></canvas>
    <?php endif; ?>
  </div>
  <?php endif; ?>
  <?php if ($hasDarkBg): ?>
  <div class="site-bg-dark">
    <?php if ($darkBgType === 'image' && $darkBgImage): ?>
    <div class="site-bg-image-dark" style="background-image: url(<?php echo htmlspecialchars($darkBgImage); ?>); --site-bg-img-opacity: <?php echo htmlspecialchars($darkBgImageOpacity); ?>;"></div>
    <?php endif; ?>
    <?php if ($darkBgType === 'dynamic'): ?>
    <canvas class="site-bg-canvas-dark"></canvas>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($layoutMode === 'classic'): ?>
<!-- ===== Header（经典两栏形态） ===== -->
<header class="site-header">
  <div class="header-inner container">
    <!-- Logo -->
    <a class="header-logo" href="<?php $this->options->siteUrl(); ?>">
      <?php
      $logoImage = cosolar_opt('logo_image', '');
      $logoW = intval(cosolar_opt('logo_image_width', '36'));
      $logoH = intval(cosolar_opt('logo_image_height', '36'));
      ?>
      <?php if ($logoImage): ?>
      <img class="logo-image" src="<?php echo htmlspecialchars($logoImage); ?>" width="<?php echo $logoW; ?>" height="<?php echo $logoH; ?>" alt="Logo" />
      <?php else: ?>
      <span class="logo-icon">&lt;/&gt;</span>
      <?php endif; ?>
      <span class="logo-text">
        <span class="logo-name"><?php echo htmlspecialchars(cosolar_opt('logo_text', $this->options->title)); ?></span>
        <span class="logo-tagline"><?php echo htmlspecialchars(cosolar_opt('tagline', $this->options->description)); ?></span>
      </span>
    </a>

    <!-- Navigation -->
    <nav class="header-nav" id="headerNav">
      <?php cosolar_nav($this); ?>
    </nav>

    <!-- Actions -->
    <div class="header-actions">
      <!-- Search -->
      <div class="search-box" id="cosolarSearchBtn" role="button" tabindex="0" aria-label="搜索文章">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <span class="search-placeholder">搜索文章</span>
        <span class="search-kbd">Ctrl K</span>
      </div>

      <!-- Theme Toggle -->
      <button class="icon-btn" id="themeToggle" aria-label="切换主题">
        <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
        </svg>
        <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="5" />
          <line x1="12" y1="1" x2="12" y2="3" />
          <line x1="12" y1="21" x2="12" y2="23" />
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
          <line x1="1" y1="12" x2="3" y2="12" />
          <line x1="21" y1="12" x2="23" y2="12" />
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
        </svg>
      </button>

      <!-- Login / User Menu -->
      <?php if ($this->user->hasLogin()): ?>
      <div class="user-menu">
        <button class="action-login is-logged-in" type="button" aria-label="用户菜单" aria-haspopup="true">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <g fill="currentColor" fill-opacity="0" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
              <path stroke-dasharray="22" d="M12 5c1.66 0 3 1.34 3 3c0 1.66 -1.34 3 -3 3c-1.66 0 -3 -1.34 -3 -3c0 -1.66 1.34 -3 3 -3Z"></path>
              <path stroke-dasharray="38" stroke-dashoffset="38" d="M12 14c4 0 7 2 7 3v2h-14v-2c0 -1 3 -3 7 -3Z"></path>
            </g>
          </svg>
        </button>
        <div class="user-dropdown" role="menu">
          <a class="user-dropdown-item" href="<?php $this->options->adminUrl('write-post.php'); ?>" role="menuitem" target="_blank">
            <div class="item-content">
              <span class="item-title">发布文章</span>
            </div>
          </a>
          <a class="user-dropdown-item" href="<?php $this->options->adminUrl(); ?>" role="menuitem">
            <div class="item-content">
              <span class="item-title">控制台</span>
            </div>
          </a>
          <div class="user-dropdown-divider"></div>
          <a class="user-dropdown-item user-dropdown-item-danger" href="<?php echo rtrim($this->options->index, '/') . '/action/logout'; ?>" role="menuitem">
            <div class="item-content">
              <span class="item-title">退出登录</span>
            </div>
          </a>
        </div>
      </div>
      <?php else: ?>
      <a class="action-login" href="<?php $this->options->adminUrl('login.php'); ?>" aria-label="登录">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
          <g fill="currentColor" fill-opacity="0" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
            <path stroke-dasharray="22" d="M12 5c1.66 0 3 1.34 3 3c0 1.66 -1.34 3 -3 3c-1.66 0 -3 -1.34 -3 -3c0 -1.66 1.34 -3 3 -3Z"></path>
            <path stroke-dasharray="38" stroke-dashoffset="38" d="M12 14c4 0 7 2 7 3v2h-14v-2c0 -1 3 -3 7 -3Z"></path>
          </g>
        </svg>
      </a>
      <?php endif; ?>

      <!-- Mobile Menu Toggle -->
      <button class="menu-toggle" id="menuToggle" aria-label="菜单">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<?php else: ?>
<!-- ===== 左侧固定导航（Handsome 风） ===== -->
<?php if ($hsLeftBannerShow): ?>
<!-- 左上角装饰横幅（与顶栏同一高度，点缀左栏上方留白） -->
<a class="hs-left-banner" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php echo htmlspecialchars($leftName); ?>">
  <img src="<?php echo htmlspecialchars($hsLeftBanner); ?>" alt="" loading="lazy" style="height: <?php echo intval(cosolar_opt('hs_left_banner_height', '56')); ?>px" />
</a>
<?php endif; ?>
<aside class="hs-left" id="hsLeft">
  <a class="hs-left-brand" href="<?php $this->options->siteUrl(); ?>">
    <span class="hs-left-avatar">
      <?php if ($leftAvatar): ?>
      <img src="<?php echo htmlspecialchars($leftAvatar); ?>" alt="<?php echo htmlspecialchars($leftName); ?>" />
      <?php else: ?>
      <?php echo htmlspecialchars(mb_strtoupper(mb_substr($leftName, 0, 1, 'UTF-8'), 'UTF-8')); ?>
      <?php endif; ?>
    </span>
    <span class="hs-left-name"><?php echo htmlspecialchars($leftName); ?></span>
    <span class="hs-left-tagline"><?php echo htmlspecialchars($leftTagline); ?></span>
  </a>

  <!-- 站点统计行：文章 / 分类 / 标签 -->
  <?php $hsStat = cosolar_stat(); $hsRoot = rtrim($this->options->index, '/'); ?>
  <div class="hs-left-stats">
    <?php if (cosolar_page_exists('archives')): ?>
    <a href="<?php echo $hsRoot; ?>/archives.html"><b><?php echo number_format($hsStat['posts']); ?></b><span>文章</span></a>
    <?php else: ?>
    <span class="hs-stat-cell"><b><?php echo number_format($hsStat['posts']); ?></b><span class="hs-stat-label">文章</span></span>
    <?php endif; ?>
    <?php if (cosolar_page_exists('categories')): ?>
    <a href="<?php echo $hsRoot; ?>/categories.html"><b><?php echo number_format($hsStat['categories']); ?></b><span>分类</span></a>
    <?php else: ?>
    <span class="hs-stat-cell"><b><?php echo number_format($hsStat['categories']); ?></b><span class="hs-stat-label">分类</span></span>
    <?php endif; ?>
    <?php if (cosolar_page_exists('tags')): ?>
    <a href="<?php echo $hsRoot; ?>/tags.html"><b><?php echo number_format($hsStat['tags']); ?></b><span>标签</span></a>
    <?php else: ?>
    <span class="hs-stat-cell"><b><?php echo number_format($hsStat['tags']); ?></b><span class="hs-stat-label">标签</span></span>
    <?php endif; ?>
  </div>

  <nav class="hs-left-nav" id="headerNav">
    <?php cosolar_nav($this); ?>
  </nav>

  <div class="hs-left-tools">
    <?php if ($this->user->hasLogin()): ?>
    <a href="<?php $this->options->adminUrl(); ?>" aria-label="控制台" title="控制台" target="_blank">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82V15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
    </a>
    <a href="<?php $this->options->adminUrl('write-post.php'); ?>" aria-label="写文章" title="写文章" target="_blank">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
    </a>
    <?php else: ?>
    <a href="<?php $this->options->adminUrl('login.php'); ?>" aria-label="登录" title="登录">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </a>
    <?php endif; ?>
    <a href="<?php $this->options->feedUrl(); ?>" aria-label="RSS 订阅" title="RSS 订阅" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>
    </a>
    <button type="button" data-hs-search aria-label="搜索" title="搜索">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    </button>
    <button type="button" data-hs-dark aria-label="夜间模式" title="切换夜间模式">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    <?php $hsToolStats = cosolar_page_url_by_template('visitor-stats.php'); $hsToolArchives = cosolar_page_url_by_template('archives.php'); ?>
    <?php if ($hsToolStats !== ''): ?>
    <a href="<?php echo htmlspecialchars($hsToolStats); ?>" aria-label="站点统计" title="站点统计">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
    </a>
    <?php elseif ($hsToolArchives !== ''): ?>
    <a href="<?php echo htmlspecialchars($hsToolArchives); ?>" aria-label="文章归档" title="文章归档">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="5" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
    </a>
    <?php endif; ?>
    <button type="button" data-hs-totop aria-label="回到顶部" title="回到顶部">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
    </button>
  </div>
</aside>

<!-- ===== 顶部工具栏 ===== -->
<div class="hs-topbar<?php echo cosolar_flag('topbar_colorful_icons', false) ? ' hs-colorful' : ''; ?>">
  <!-- 移动端抽屉按钮 -->
  <button class="hs-menu-btn" id="menuToggle" aria-label="菜单"><span></span><span></span><span></span></button>

  <?php if (cosolar_flag('topbar_cats', true)): ?>
  <!-- 首页图标 -->
  <a class="hs-tb-btn hs-tb-cat<?php echo $this->is('index') ? ' active' : ''; ?>" href="<?php $this->options->siteUrl(); ?>" title="首页" aria-label="首页">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
  </a>

  <?php if (cosolar_flag('nav_show_categories', true)): ?>
  <!-- 分类下拉（带小箭头，悬停自动展开；分类自动调用系统分类，与左栏导航同源） -->
  <div class="hs-tb-item hs-tb-item--hover">
    <button class="hs-tb-btn" type="button" aria-label="分类">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop">
      <?php
      Typecho_Widget::widget('Widget_Metas_Category_List', 'ignoreZeroCount=1&limit=' . max(1, intval(cosolar_opt('nav_categories_count', '6'))))->to($tbCats);
      $tbCatIdx = 0;
      while ($tbCats->next()):
      ?>
      <a class="hs-drop-item<?php echo $this->is('category', $tbCats->slug) ? ' active' : ''; ?>" href="<?php echo $tbCats->permalink; ?>">
        <?php echo cosolar_nav_icon($tbCats->name, $tbCats->slug, $tbCatIdx); ?>
        <?php echo htmlspecialchars($tbCats->name); ?>
      </a>
      <?php $tbCatIdx++; endwhile; ?>
    </div>
  </div>
  <?php endif; ?>
  <?php endif; ?>

  <?php if ($tbArchivesUrl): ?>
  <!-- 文章归档直达 -->
  <a class="hs-tb-btn hs-tb-link" href="<?php echo htmlspecialchars($tbArchivesUrl); ?>" title="文章归档" aria-label="文章归档">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="5" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
  </a>
  <?php endif; ?>

  <?php if ($tbTagsUrl): ?>
  <!-- 文章标签直达 -->
  <a class="hs-tb-btn hs-tb-link" href="<?php echo htmlspecialchars($tbTagsUrl); ?>" title="文章标签" aria-label="文章标签">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
  </a>
  <?php endif; ?>

  <?php if ($tbLinksUrl): ?>
  <!-- 友情链接直达 -->
  <a class="hs-tb-btn hs-tb-link" href="<?php echo htmlspecialchars($tbLinksUrl); ?>" title="友情链接" aria-label="友情链接">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
  </a>
  <?php endif; ?>

  <?php if ($tbRssUrl): ?>
  <!-- RSS 订阅直达 -->
  <a class="hs-tb-btn hs-tb-link" href="<?php echo htmlspecialchars($tbRssUrl); ?>" title="RSS 订阅" aria-label="RSS 订阅" target="_blank" rel="noopener">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>
  </a>
  <?php endif; ?>

  <?php if ($tbClock): ?>
  <!-- 日历 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="日历">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop">
      <?php cosolar_mini_calendar(); ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($tbServer): ?>
  <!-- 运行状态 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="运行状态">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop hs-tb-drop--panel">
      <div class="hs-tb-panel-title">运行状态</div>
      <?php echo cosolar_server_bars_html(); ?>
      <?php echo cosolar_server_rows_html(); ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($tbVisitor): ?>
  <!-- 访客信息 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="访客信息">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop hs-tb-drop--panel">
      <div class="hs-tb-panel-title">访客信息</div>
      <?php echo cosolar_visitor_rows_html(); ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($tbStats): ?>
  <!-- 站点统计 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="站点统计" title="站点统计">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop hs-tb-drop--panel">
      <div class="hs-tb-panel-title">站点统计</div>
      <?php echo cosolar_stats_panel_html(); ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($tbFont): ?>
  <!-- 字体切换 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="字体">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop">
      <button class="hs-drop-item" type="button" data-hs-font="">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
        默认字体（主题）
      </button>
      <button class="hs-drop-item" type="button" data-hs-font="system">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        系统默认（黑体）
      </button>
      <button class="hs-drop-item" type="button" data-hs-font="misans">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        MiSans（现代）
      </button>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($tbDark): ?>
  <!-- 夜间模式 -->
  <button class="hs-tb-btn" id="themeToggle" type="button" aria-label="切换主题">
    <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
    </svg>
    <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="12" cy="12" r="5" />
      <line x1="12" y1="1" x2="12" y2="3" />
      <line x1="12" y1="21" x2="12" y2="23" />
      <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
      <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
      <line x1="1" y1="12" x2="3" y2="12" />
      <line x1="21" y1="12" x2="23" y2="12" />
      <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
      <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
    </svg>
  </button>
  <?php endif; ?>

  <div class="hs-spacer"></div>

  <?php if ($tbSearch): ?>
  <!-- 搜索 -->
  <div class="search-box" id="cosolarSearchBtn" role="button" tabindex="0" aria-label="搜索文章">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="11" cy="11" r="8" />
      <line x1="21" y1="21" x2="16.65" y2="16.65" />
    </svg>
    <span class="search-placeholder">搜索文章</span>
    <span class="search-kbd">Ctrl K</span>
  </div>
  <?php endif; ?>

  <?php if ($musicOn): ?>
  <!-- 音乐播放器（Meting 引擎隐藏，自定义紧凑 UI） -->
  <div class="hs-music">
    <span class="hs-music-cover"><img src="<?php echo cosolar_asset('images/default_post_cover.png'); ?>" alt="封面" /></span>
    <span class="hs-music-meta">
      <span class="hs-music-name">加载中…</span>
      <span class="hs-music-artist"></span>
    </span>
    <span class="hs-music-ctrl">
      <button class="hs-music-prev" type="button" aria-label="上一首">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 20L9 12l10-8v16z"/><path d="M5 4h2v16H5z"/></svg>
      </button>
      <button class="hs-music-play" type="button" aria-label="播放">
        <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
        <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor"><path d="M6 4h4v16H6z"/><path d="M14 4h4v16h-4z"/></svg>
      </button>
      <button class="hs-music-next" type="button" aria-label="下一首">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M5 4l10 8-10 8V4z"/><path d="M17 4h2v16h-2z"/></svg>
      </button>
      <button class="hs-music-list-btn" type="button" aria-label="播放列表">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
      </button>
    </span>
    <span class="hs-music-progress"><i></i></span>
  </div>
  <div class="hs-music-engine">
    <?php if ($musicServer === 'local'): ?>
    <!-- 本地音乐：APlayer 直接加载自建音频列表（初始化脚本在 footer） -->
    <div id="hsLocalAPlayer"></div>
    <?php else: ?>
    <meting-js
      server="<?php echo htmlspecialchars($musicServer); ?>"
      type="<?php echo htmlspecialchars($musicType); ?>"
      id="<?php echo htmlspecialchars($musicId); ?>"
      order="<?php echo htmlspecialchars($musicOrder); ?>"
      autoplay="<?php echo $musicAutoplay; ?>"
      volume="<?php echo htmlspecialchars($musicVolume); ?>"
      list-folded="true"
      fixed="false"
      mini="false"></meting-js>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($tbShare): ?>
  <!-- 分享 -->
  <div class="hs-tb-item">
    <button class="hs-tb-btn" type="button" aria-label="分享">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
      <svg class="hs-tb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="hs-tb-drop hs-drop-right">
      <button class="hs-drop-item" type="button" data-hs-share="copy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        复制链接
      </button>
      <button class="hs-drop-item" type="button" data-hs-share="weibo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        分享到微博
      </button>
      <button class="hs-drop-item" type="button" data-hs-share="qzone">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        分享到 QQ 空间
      </button>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Mobile Nav Backdrop -->
<div class="nav-backdrop" id="navBackdrop"></div>

<!-- 搜索弹层（Typecho 原生搜索） -->
<div class="cosolar-search-mask" id="cosolarSearchMask"></div>
<div class="cosolar-search-modal" id="cosolarSearchModal" role="dialog" aria-label="搜索文章">
  <form class="cosolar-search-form" id="cosolarSearchForm" action="<?php echo rtrim($this->options->index, '/'); ?>/search/" method="get">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="11" cy="11" r="8" />
      <line x1="21" y1="21" x2="16.65" y2="16.65" />
    </svg>
    <input type="text" id="cosolarSearchInput" placeholder="搜索文章..." autocomplete="off" />
    <span class="search-kbd">ESC</span>
  </form>
  <p class="cosolar-search-tip">输入关键词后按回车搜索</p>
</div>
