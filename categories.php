<?php
/**
 * 专题类别
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$showHero = cosolar_flag('categories_show_hero', true);
$cover = cosolar_hero_cover('categories_cover');
Typecho_Widget::widget('Widget_Metas_Category_List', 'ignoreZeroCount=1&limit=200')->to($cats);
$catCount = Typecho_Db::get()->fetchObject(Typecho_Db::get()->select(['COUNT(mid)' => 'num'])->from('table.metas')->where('type = ? AND count > 0', 'category'))->num;
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <?php $pageShowSidebar = cosolar_flag('show_sidebar', true); ?>
  <div class="layout-grid<?php echo $pageShowSidebar ? '' : ' no-sidebar'; ?>">
    <div class="content-area">
      <?php if ($showHero): ?>
      <section class="page-hero">
        <div class="page-hero-bg">
          <img src="<?php echo htmlspecialchars($cover); ?>" alt="" loading="lazy" />
        </div>
        <div class="page-hero-overlay"></div>
        <div class="page-hero-inner">
          <span class="page-hero-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            <span>专栏</span>
          </span>
          <h1>专题类别</h1>
          <p class="page-hero-desc">共 <span><?php echo $catCount; ?></span> 个类别</p>
        </div>
      </section>
      <?php endif; ?>

      <?php if ($catCount > 0): ?>
      <div class="category-cards">
        <?php while ($cats->next()): ?>
        <a href="<?php $cats->permalink(); ?>" class="category-card">
          <div class="cat-body">
            <div class="cat-info">
              <div class="cat-icon">
                <svg viewBox="0 0 48 48" fill="none"><path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 6h34s4 2 4 7s-4 7-4 7H5s4-2 4-7s-4-7-4-7m38 22H9s-4 2-4 7s4 7 4 7h34s-4-2-4-7s4-7 4-7"/></svg>
              </div>
              <div class="cat-text">
                <div class="cat-name"><?php $cats->name(); ?></div>
                <div class="cat-count"><?php $cats->count(); ?> 篇文章</div>
              </div>
            </div>
            <?php if (trim($cats->description) !== ''): ?>
            <div class="cat-desc"><?php echo htmlspecialchars($cats->description); ?></div>
            <?php endif; ?>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
      <?php else: ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        <p>暂无分类</p>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($pageShowSidebar): ?>
    <!-- ===== Sidebar ===== -->
    <?php $this->need('sidebar.php'); ?>
    <?php endif; ?>
  </div>

  </div>
</main>

<?php $this->need('footer.php'); ?>
