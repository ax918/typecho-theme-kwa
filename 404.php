<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <div class="layout-grid no-sidebar">
    <div class="content-area">
      <section class="page-hero">
        <div class="page-hero-bg">
          <img src="<?php echo htmlspecialchars(cosolar_hero_cover('archives_cover')); ?>" alt="" loading="lazy" />
        </div>
        <div class="page-hero-overlay"></div>
        <div class="page-hero-inner">
          <span class="page-hero-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>404</span>
          </span>
          <h1>页面走丢了</h1>
          <p class="page-hero-desc">你访问的页面不存在或已被移除</p>
        </div>
      </section>

      <div class="empty-state" style="padding: 48px 0;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <p>没有找到相关内容，试试返回首页或搜索文章</p>
        <p style="margin-top: 16px;">
          <a class="btn btn-primary btn-sm" href="<?php $this->options->siteUrl(); ?>">返回首页</a>
        </p>
      </div>
    </div>
  </div>

  </div>
</main>

<?php $this->need('footer.php'); ?>
