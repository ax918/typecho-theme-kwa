<?php
/**
 * 文章标签
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$showHero = cosolar_flag('tags_show_hero', true);
$cover = cosolar_hero_cover('tags_cover');
Typecho_Widget::widget('Widget_Metas_Tag_Cloud', 'sort=count&ignoreZeroCount=1&desc=1&limit=500')->to($tags);
$tagCount = Typecho_Db::get()->fetchObject(Typecho_Db::get()->select(['COUNT(mid)' => 'num'])->from('table.metas')->where('type = ? AND count > 0', 'tag'))->num;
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
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            <span>标签</span>
          </span>
          <h1>文章标签</h1>
          <p class="page-hero-desc">共 <span><?php echo $tagCount; ?></span> 个标签</p>
        </div>
      </section>
      <?php endif; ?>

      <?php if ($tagCount > 0): ?>
      <div class="tag-cards">
        <?php while ($tags->next()): ?>
        <a href="<?php $tags->permalink(); ?>" class="tag-card">
          <div class="tag-card-icon">
            <svg viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M5.5 9A1.5 1.5 0 0 0 7 7.5A1.5 1.5 0 0 0 5.5 6A1.5 1.5 0 0 0 4 7.5A1.5 1.5 0 0 0 5.5 9m11.91 2.58c.36.36.59.86.59 1.42c0 .55-.22 1.05-.59 1.41l-5 5a1.996 1.996 0 0 1-2.83 0l-6.99-6.99C2.22 12.05 2 11.55 2 11V6c0-1.11.89-2 2-2h5c.55 0 1.05.22 1.41.58zm-3.87-5.87l1-1l6.87 6.87c.37.36.59.87.59 1.42s-.22 1.05-.58 1.41l-5.38 5.38l-1-1L20.75 13z"/></svg>
          </div>
          <div class="tag-card-text">
            <div class="tag-card-name"><?php $tags->name(); ?></div>
            <div class="tag-card-count"><?php $tags->count(); ?> 篇文章</div>
          </div>
          <?php if (trim($tags->description) !== ''): ?>
          <div class="tag-card-desc"><?php echo htmlspecialchars($tags->description); ?></div>
          <?php endif; ?>
          <svg class="tag-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
        <?php endwhile; ?>
      </div>
      <?php else: ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/></svg>
        <p>暂无标签</p>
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
