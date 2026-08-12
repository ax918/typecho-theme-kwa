<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$showSidebar = cosolar_flag('show_sidebar', true);
$isCategory = $this->is('category');
$isTag = $this->is('tag');
$isDate = $this->is('date') || $this->is('year') || $this->is('month') || $this->is('day');
$isSearch = $this->is('search');

/* Hero 配置 */
$showHero = true;
$cover = '';
$eyebrow = '归档';
$eyebrowIcon = '<path d="M3 6h18M3 12h18M3 18h18"/>';
$heroTitle = '';
$heroDesc = '';
$metaDesc = '';

/* archiveTitle 只有 3 个参数且始终直接输出，用输出缓冲捕获文本 */
ob_start();
$this->archiveTitle(array('category' => '%s', 'tag' => '%s', 'author' => '%s', 'date' => '%s'), '', '');
$archiveTitleText = trim(ob_get_clean());

if ($isCategory) {
    $showHero = cosolar_flag('category_show_hero', true);
    $cover = cosolar_hero_cover('category_cover');
    $eyebrow = '专题';
    $eyebrowIcon = '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>';
    $heroTitle = $archiveTitleText;
    $db = Typecho_Db::get();
    $metaRow = $db->fetchRow($db->select('description')->from('table.metas')->where('slug = ? AND type = ?', $this->getArchiveSlug(), 'category'));
    $metaDesc = $metaRow ? trim($metaRow['description']) : '';
    $heroDesc = $metaDesc !== '' ? $metaDesc : '记录此分类下的每一次思考与沉淀';
} elseif ($isTag) {
    $showHero = cosolar_flag('tag_show_hero', true);
    $cover = cosolar_hero_cover('tag_cover');
    $eyebrow = '标签';
    $eyebrowIcon = '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>';
    $heroTitle = $archiveTitleText;
    $heroDesc = '探索此标签下的所有文章';
} elseif ($isSearch) {
    $showHero = cosolar_flag('archives_show_hero', true);
    $cover = cosolar_hero_cover('archives_cover');
    $eyebrow = '搜索';
    $eyebrowIcon = '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>';
    $heroTitle = '搜索：' . $archiveTitleText;
    $heroDesc = '以下是包含关键词的所有文章';
} else {
    $showHero = cosolar_flag('archives_show_hero', true);
    $cover = cosolar_hero_cover('archives_cover');
    $eyebrow = '归档';
    $heroTitle = $archiveTitleText;
    $heroDesc = '按时间整理的所有文章';
}

$archiveTotal = method_exists($this, 'getTotal') ? intval($this->getTotal()) : intval($this->size);
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <div class="layout-grid<?php echo $showSidebar ? '' : ' no-sidebar'; ?>">
    <div class="content-area">
      <?php if ($showHero): ?>
      <!-- 专题封面 Header -->
      <section class="topic-hero">
        <div class="topic-hero-bg">
          <img src="<?php echo htmlspecialchars($cover); ?>" alt="" loading="lazy" />
        </div>
        <div class="topic-hero-overlay"></div>

        <div class="topic-hero-inner">
          <span class="topic-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?php echo $eyebrowIcon; ?></svg>
            <span><?php echo $eyebrow; ?></span>
          </span>

          <h1 class="topic-title"><?php echo htmlspecialchars($heroTitle); ?></h1>

          <p class="topic-desc"><?php echo htmlspecialchars($heroDesc); ?></p>

          <div class="topic-stats">
            <span class="topic-stat">
              <span class="topic-stat-num"><?php echo $archiveTotal; ?></span>
              <span class="topic-stat-label">篇文章</span>
            </span>
            <span class="topic-stat-divider"></span>
            <span class="topic-stat">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="topic-stat-icon"><?php echo $eyebrowIcon; ?></svg>
              <span class="topic-stat-label"><?php echo $isTag ? '标签归档' : '专题归档'; ?></span>
            </span>
          </div>
        </div>
      </section>
      <?php endif; ?>

      <div class="section-header">
        <h2 class="section-title">文章列表</h2>
      </div>

      <?php if ($this->have()): ?>
      <div class="article-list">
        <?php while ($this->next()): ?>
        <article class="article-card">
          <a class="article-thumb" href="<?php $this->permalink(); ?>">
            <img src="<?php echo htmlspecialchars(cosolar_cover($this)); ?>" alt="" loading="lazy" />
          </a>
          <div class="article-body">
            <h3 class="article-card-title">
              <a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
            </h3>
            <div class="article-card-text">
              <p class="article-card-excerpt"><?php echo cosolar_excerpt($this, 100); ?></p>
              <?php if (!empty($this->tags)): ?>
              <div class="article-card-tags">
                <?php foreach ($this->tags as $tag): ?>
                <a href="<?php echo rtrim($this->options->index, '/'); ?>/tag/<?php echo urlencode($tag['slug']); ?>/" class="tag"><?php echo htmlspecialchars($tag['name']); ?></a>
                <?php endforeach; ?>
              </div>
              <?php endif; ?>
            </div>
            <div class="article-card-meta">
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                <span><?php $this->author(); ?></span>
              </span>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                <time><?php $this->date('Y-m-d'); ?></time>
              </span>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" /></svg>
                <span><?php echo cosolar_views($this->cid); ?></span>
              </span>
            </div>
          </div>
        </article>
        <?php endwhile; ?>
      </div>
      <?php else: ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /></svg>
        <p>该分类下暂无文章</p>
      </div>
      <?php endif; ?>

      <?php cosolar_pagination($this); ?>
    </div>

    <?php if ($showSidebar): ?>
    <?php $this->need('sidebar.php'); ?>
    <?php endif; ?>
  </div>

  </div>
</main>

<?php $this->need('footer.php'); ?>
