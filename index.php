<?php
/**
 * 酷哇网 Kwa — 免费开源的 Typecho 双形态博客主题
 *
 * 一套主题两种形态：三栏（左侧固定导航 + 顶栏小插件）/ 两栏（经典顶栏），
 * 后台分组化设置，内置音乐播放器、3D 标签云、迷你日历等组件。
 * 免费主题，切勿相信收费。
 *
 * @package Kwa
 * @author 酷哇网
 * @version 1.0.0
 * @link https://www.kwa.cc/
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$showSidebar = cosolar_flag('show_sidebar', true);
$loadMode = cosolar_opt('home_load_mode', 'pagination');

/* ---------- 精选轮播数据 ---------- */
$showFeatured = cosolar_flag('show_featured', true);
$maxSlides = max(1, intval(cosolar_opt('featured_max_count', '5')));
$autoplay = cosolar_flag('autoplay', true) ? 'true' : 'false';
$interval = max(1000, intval(cosolar_opt('interval', '5000')));
$mobileCoverOnly = cosolar_flag('mobile_carousel_cover_only', false) ? 'true' : '';
$featuredCids = array_filter(array_map('intval', preg_split('/[,，\s]+/', cosolar_opt('featured_posts', ''))));
$fallback = cosolar_opt('fallback', 'latest');

$slides = array();
if ($showFeatured) {
    if (!empty($featuredCids)) {
        foreach ($featuredCids as $fcid) {
            $this->widget('Widget_Archive@cosolar_feat_' . $fcid, 'pageSize=1&type=post', 'cid=' . $fcid)->to($fp);
            if ($fp->have()) {
                $fp->next();
                $slides[] = array(
                    'url' => $fp->permalink,
                    'title' => htmlspecialchars($fp->title),
                    'excerpt' => cosolar_excerpt($fp, 80),
                    'cover' => cosolar_featured_cover($fp),
                    'hasPostCover' => (isset($fp->fields->cover) && $fp->fields->cover) || (isset($fp->fields->thumb) && $fp->fields->thumb),
                    'postCover' => cosolar_cover($fp),
                    'author' => $fp->author ? htmlspecialchars($fp->author->screenName) : '',
                    'date' => date('Y-m-d', $fp->created),
                    'views' => cosolar_views($fp->cid),
                    'badge' => '精选推荐',
                    'tags' => array(),
                );
            }
        }
    } elseif ($fallback === 'latest') {
        $this->widget('Widget_Archive@cosolar_feat_latest', 'pageSize=' . $maxSlides . '&type=post')->to($fp);
        while ($fp->next()) {
            $slides[] = array(
                'url' => $fp->permalink,
                'title' => htmlspecialchars($fp->title),
                'excerpt' => cosolar_excerpt($fp, 80),
                'cover' => cosolar_featured_cover($fp),
                'hasPostCover' => (isset($fp->fields->cover) && $fp->fields->cover) || (isset($fp->fields->thumb) && $fp->fields->thumb),
                'postCover' => cosolar_cover($fp),
                'author' => $fp->author ? htmlspecialchars($fp->author->screenName) : '',
                'date' => date('Y-m-d', $fp->created),
                'views' => cosolar_views($fp->cid),
                'badge' => '最新发布',
                'tags' => array(),
            );
        }
    }
    $slides = array_slice($slides, 0, $maxSlides);
}
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">
  <div class="layout-grid<?php echo $showSidebar ? '' : ' no-sidebar'; ?>">
    <!-- ===== Content Area ===== -->
    <div class="content-area" data-load-mode="<?php echo htmlspecialchars($loadMode); ?>">

      <?php if (!empty($slides)): ?>
      <!-- Featured Carousel -->
      <div class="featured-carousel" data-autoplay="<?php echo $autoplay; ?>" data-interval="<?php echo $interval; ?>" data-max-slides="<?php echo $maxSlides; ?>"<?php echo $mobileCoverOnly ? ' data-mobile-cover-only="true"' : ''; ?>>
        <!-- Slides -->
        <div class="carousel-track">
          <?php foreach ($slides as $si => $slide): ?>
          <div class="featured-card card carousel-slide<?php echo $si === 0 ? ' active' : ''; ?>">
            <div class="featured-bg" style="background-image:url(<?php echo htmlspecialchars($slide['cover']); ?>)"></div>
            <?php if ($slide['hasPostCover']): ?>
            <div class="featured-bg-post" style="background-image:url(<?php echo htmlspecialchars($slide['postCover']); ?>)"></div>
            <?php endif; ?>
            <div class="featured-overlay"></div>
            <a class="featured-cover-link" href="<?php echo $slide['url']; ?>" aria-label="阅读文章"></a>
            <div class="featured-content">
              <span class="featured-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" /></svg>
                <span><?php echo $slide['badge']; ?></span>
              </span>
              <h2 class="featured-title"><a href="<?php echo $slide['url']; ?>"><?php echo $slide['title']; ?></a></h2>
              <p class="featured-desc"><?php echo $slide['excerpt']; ?></p>
              <div style="display: flex; align-items: center; gap: 16px; margin-top: 8px; flex-wrap: wrap;">
                <a class="btn btn-primary btn-sm" href="<?php echo $slide['url']; ?>">
                  阅读全文
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </a>
                <div class="featured-meta">
                  <?php if ($slide['author']): ?>
                  <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                    <span><?php echo $slide['author']; ?></span>
                  </span>
                  <?php endif; ?>
                  <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                    <time><?php echo $slide['date']; ?></time>
                  </span>
                  <span class="meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" /></svg>
                    <span><?php echo $slide['views']; ?></span>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <?php if (count($slides) > 1): ?>
        <!-- Navigation Arrows -->
        <button class="carousel-arrow carousel-prev" aria-label="上一篇">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
        <button class="carousel-arrow carousel-next" aria-label="下一篇">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6" /></svg>
        </button>

        <!-- Dots Indicator -->
        <div class="carousel-dots">
          <?php foreach ($slides as $di => $slide): ?>
          <button class="carousel-dot<?php echo $di === 0 ? ' active' : ''; ?>" data-index="<?php echo $di; ?>" aria-label="切换到第 <?php echo $di + 1; ?> 个"></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Article List Section -->
      <div class="section-header">
        <h2 class="section-title">最新文章</h2>
        <div class="section-header-actions">
          <div class="filter-tabs">
            <button class="filter-tab active" data-sort="latest">最新</button>
            <button class="filter-tab" data-sort="hot">最热</button>
            <button class="filter-tab" data-sort="recommend">推荐</button>
          </div>
          <div class="view-toggle" title="切换视图">
            <button class="view-toggle-btn active" data-view="list" aria-label="列表视图">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6" /><line x1="8" y1="12" x2="21" y2="12" /><line x1="8" y1="18" x2="21" y2="18" /><line x1="3" y1="6" x2="3.01" y2="6" /><line x1="3" y1="12" x2="3.01" y2="12" /><line x1="3" y1="18" x2="3.01" y2="18" /></svg>
            </button>
            <button class="view-toggle-btn" data-view="grid" aria-label="卡片视图">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" /><rect x="14" y="3" width="7" height="7" /><rect x="3" y="14" width="7" height="7" /><rect x="14" y="14" width="7" height="7" /></svg>
            </button>
          </div>
        </div>
      </div>

      <?php if ($this->have()): ?>
      <!-- Article Cards -->
      <div class="article-list">
        <?php while ($this->next()): ?>
        <article class="article-card" data-visit="<?php echo cosolar_views($this->cid); ?>" data-upvote="0" data-time="<?php echo date('YmdHis', $this->created); ?>">
          <a class="article-thumb" href="<?php $this->permalink(); ?>">
            <img src="<?php echo htmlspecialchars(cosolar_cover($this)); ?>" alt="" loading="lazy" />
          </a>
          <div class="article-body">
            <h3 class="article-card-title">
              <?php if (!empty($this->isSticky)): ?><span class="pinned-badge">置顶</span><?php endif; ?>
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
              <?php if (!empty($this->categories)): ?>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" /></svg>
                <a href="<?php echo rtrim($this->options->index, '/'); ?>/category/<?php echo urlencode($this->categories[0]['slug']); ?>/" style="color: inherit"><?php echo htmlspecialchars($this->categories[0]['name']); ?></a>
              </span>
              <?php endif; ?>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                <time><?php $this->date('Y-m-d'); ?></time>
              </span>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" /></svg>
                <span><?php echo cosolar_views($this->cid); ?></span>
              </span>
              <?php if ($this->commentsNum > 0): ?>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" /></svg>
                <span><?php $this->commentsNum('%d'); ?></span>
              </span>
              <?php endif; ?>
            </div>
          </div>
        </article>
        <?php endwhile; ?>
      </div>
      <?php else: ?>
      <!-- Empty State -->
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /></svg>
        <p>暂无文章，敬请期待</p>
      </div>
      <?php endif; ?>

      <?php if ($loadMode === 'scroll'): ?>
      <!-- 滚动加载模式 -->
      <?php if ($this->_currentPage < ceil(cosolar_stat()['posts'] / intval($this->parameter->pageSize))): ?>
      <div class="mt-4 text-center">
        <a class="btn btn-outline" href="<?php echo cosolar_page_url($this->_currentPage + 1); ?>">
          查看更多文章
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
        </a>
      </div>
      <div class="load-sentinel text-center" data-next-url="<?php echo cosolar_page_url($this->_currentPage + 1); ?>">
        <span class="sentinel-text">向下滚动加载更多</span>
      </div>
      <?php endif; ?>
      <?php else: ?>
      <!-- 分页模式：翻页导航 -->
      <?php cosolar_pagination($this); ?>
      <?php endif; ?>
    </div>

    <?php if ($showSidebar): ?>
    <!-- ===== Sidebar ===== -->
    <?php $this->need('sidebar.php'); ?>
    <?php endif; ?>
  </div>

  </div>
</main>

<?php $this->need('footer.php'); ?>
