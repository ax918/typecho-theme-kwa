<?php
/**
 * 文章归档
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$showHero = cosolar_flag('archives_show_hero', true);
$cover = cosolar_hero_cover('archives_cover');

/* 全量文章按 年/月 分组 */
$archiveGroups = array();
$totalPosts = 0;
$this->widget('Widget_Contents_Post_Recent@cosolar_archives', 'pageSize=10000')->to($allPosts);
while ($allPosts->next()) {
    $year = date('Y', $allPosts->created);
    $month = intval(date('m', $allPosts->created));
    $archiveGroups[$year][$month][] = array(
        'url' => $allPosts->permalink,
        'title' => $allPosts->title,
        'date' => date('m-d', $allPosts->created),
    );
    $totalPosts++;
}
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
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            <span>归档</span>
          </span>
          <h1>文章归档</h1>
          <p class="page-hero-desc">共 <span><?php echo $totalPosts; ?></span> 篇文章，按时间归档</p>
        </div>
      </section>
      <?php endif; ?>

      <?php foreach ($archiveGroups as $year => $months): ?>
      <div class="archive-timeline">
        <div class="archive-year-dot"></div>
        <div class="archive-year-label"><?php echo $year; ?></div>
        <?php foreach ($months as $month => $posts): ?>
        <div class="archive-month-group">
          <div class="archive-month-dot"></div>
          <div class="archive-month-label"><?php echo $month; ?> 月</div>
          <ul class="archive-post-list">
            <?php foreach ($posts as $post): ?>
            <li>
              <span class="archive-post-date"><?php echo $post['date']; ?></span>
              <a class="archive-post-title" href="<?php echo htmlspecialchars($post['url']); ?>"><?php echo htmlspecialchars($post['title']); ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>

      <?php if ($totalPosts === 0): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p>暂无文章归档</p>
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
