<?php
/**
 * 友情链接
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$showHero = cosolar_flag('links_show_hero', true);
$cover = cosolar_hero_cover('links_cover');
$linksTitle = cosolar_opt('links_title', '友情链接');
$linksSubtitle = cosolar_opt('links_subtitle', '与优秀的开发者们互相学习，共同进步，以下是我精心挑选的技术伙伴们');
$applyEmail = cosolar_opt('links_apply_email', '');

/* 解析友链数据并按分组聚合 */
$groups = array();
foreach (cosolar_parse_lines(cosolar_opt('links_data', '')) as $link) {
    $lName = isset($link[0]) ? $link[0] : '';
    if ($lName === '') continue;
    $group = isset($link[4]) && $link[4] !== '' ? $link[4] : '默认分组';
    $groups[$group][] = array(
        'name' => $lName,
        'url' => isset($link[1]) ? $link[1] : '',
        'logo' => isset($link[2]) ? $link[2] : '',
        'desc' => isset($link[3]) ? $link[3] : '',
    );
}
$totalLinks = 0;
foreach ($groups as $g) $totalLinks += count($g);
$totalGroups = count($groups);
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <?php $pageShowSidebar = cosolar_flag('show_sidebar', true); ?>
  <div class="layout-grid<?php echo $pageShowSidebar ? '' : ' no-sidebar'; ?>">
    <div class="content-area">
      <?php if ($showHero): ?>
      <!-- ===== Links Hero ===== -->
      <section class="links-hero">
        <div class="links-hero-bg">
          <img src="<?php echo htmlspecialchars($cover); ?>" alt="" loading="lazy" />
        </div>
        <div class="links-hero-overlay"></div>

        <div class="links-hero-content">
          <div class="links-hero-left">
            <span class="links-hero-eyebrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
              <span><?php echo htmlspecialchars($linksTitle); ?></span>
            </span>
            <h1><?php echo htmlspecialchars($linksTitle); ?></h1>
            <p class="links-hero-desc"><?php echo htmlspecialchars($linksSubtitle); ?></p>

            <!-- 统计栏 -->
            <div class="links-hero-stats">
              <div class="links-hero-stat">
                <div class="links-hero-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <div class="links-hero-stat-text">
                  <span class="links-hero-stat-num"><?php echo $totalLinks; ?></span>
                  <span class="links-hero-stat-label">友链网站</span>
                </div>
              </div>
              <span class="links-hero-stat-divider"></span>
              <div class="links-hero-stat">
                <div class="links-hero-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="links-hero-stat-text">
                  <span class="links-hero-stat-num"><?php echo $totalGroups; ?></span>
                  <span class="links-hero-stat-label">链接分组</span>
                </div>
              </div>
              <span class="links-hero-stat-divider"></span>
              <div class="links-hero-stat">
                <div class="links-hero-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 16a6 6 0 0 1 12 0"/><path d="M6 8a6 6 0 0 1 12 0"/></svg>
                </div>
                <div class="links-hero-stat-text">
                  <span class="links-hero-stat-num">∞</span>
                  <span class="links-hero-stat-label">无限可能</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <?php endif; ?>

      <!-- ===== 友链列表区域 ===== -->
      <section class="links-section">
        <div class="links-section-header">
          <h2>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19.2 2.96c1.4 9.3-4.5 17.04-8.2 17.04z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/></svg>
            友链列表
          </h2>
        </div>

        <?php if ($totalLinks > 0): ?>
        <!-- 筛选 + 搜索 -->
        <div class="links-toolbar">
          <nav class="link-filters" id="linkFilters">
            <button type="button" class="link-filter active" data-group="__all__">
              <span>全部</span>
              <small><?php echo $totalLinks; ?></small>
            </button>
            <?php foreach ($groups as $groupName => $links): ?>
            <button type="button" class="link-filter" data-group="<?php echo htmlspecialchars($groupName); ?>">
              <span><?php echo htmlspecialchars($groupName); ?></span>
              <small><?php echo count($links); ?></small>
            </button>
            <?php endforeach; ?>
          </nav>
          <div class="links-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="linksSearchInput" placeholder="搜索友链..." autocomplete="off" />
          </div>
        </div>

        <!-- 链接分组列表 -->
        <?php foreach ($groups as $groupName => $links): ?>
        <section class="link-group" data-link-group data-group-name="<?php echo htmlspecialchars($groupName); ?>">
          <?php if ($totalGroups > 1): ?>
          <header class="link-group-header">
            <h3><?php echo htmlspecialchars($groupName); ?></h3>
            <small><?php echo count($links); ?> 个站点</small>
          </header>
          <?php endif; ?>
          <div class="link-cards">
            <?php foreach ($links as $link): ?>
            <a href="<?php echo htmlspecialchars($link['url']); ?>" class="link-card" target="_blank" rel="noopener" data-link-item data-name="<?php echo htmlspecialchars($link['name']); ?>" data-desc="<?php echo htmlspecialchars($link['desc']); ?>" data-url="<?php echo htmlspecialchars($link['url']); ?>">
              <div class="link-card-head">
                <div class="link-card-logo">
                  <?php if ($link['logo']): ?>
                  <img src="<?php echo htmlspecialchars($link['logo']); ?>" alt="<?php echo htmlspecialchars($link['name']); ?>" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('is-fallback');" />
                  <?php else: ?>
                  <span class="link-card-logo-fallback"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($link['name'], 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
                  <?php endif; ?>
                </div>
                <div class="link-card-title-row">
                  <span class="link-card-name"><?php echo htmlspecialchars($link['name']); ?></span>
                  <span class="link-card-url"><?php echo htmlspecialchars($link['url']); ?></span>
                </div>
                <svg class="link-card-external" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </div>
              <?php if ($link['desc']): ?>
              <p class="link-card-desc"><?php echo htmlspecialchars($link['desc']); ?></p>
              <?php endif; ?>
              <div class="link-card-footer">
                <span class="link-tag"><?php echo htmlspecialchars($groupName); ?></span>
                <div class="link-card-badges"></div>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endforeach; ?>

        <!-- 搜索无结果提示 -->
        <div class="links-search-empty" id="linksSearchEmpty" style="display: none">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <p>未找到匹配的友链</p>
          <small>尝试使用其他关键词搜索</small>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
          <p>暂无友链，请到主题设置中添加</p>
        </div>
        <?php endif; ?>
      </section>

      <!-- ===== 申请友链 CTA ===== -->
      <section class="links-cta">
        <div class="links-cta-decoration links-cta-decoration--left">
          <svg viewBox="0 0 100 100" fill="none"><path d="M50 95 C50 70 35 50 10 45 C15 70 30 88 50 95 Z" fill="#34D399" opacity="0.18"/><path d="M50 95 C50 75 40 60 20 55" stroke="#10B981" stroke-width="1.5" stroke-linecap="round" opacity="0.35" fill="none"/><path d="M35 70 C30 65 25 62 18 60" stroke="#10B981" stroke-width="1.2" stroke-linecap="round" opacity="0.25" fill="none"/><ellipse cx="32" cy="62" rx="6" ry="3" fill="#6EE7B7" opacity="0.2" transform="rotate(-30 32 62)"/></svg>
        </div>
        <div class="links-cta-decoration links-cta-decoration--right">
          <svg viewBox="0 0 80 80" fill="none"><path d="M30 5 C35 25 30 50 15 70 C10 50 15 25 30 5 Z" fill="#5EEAD4" opacity="0.15"/><path d="M28 10 C30 28 27 48 18 62" stroke="#2DD4BF" stroke-width="1.2" stroke-linecap="round" opacity="0.3" fill="none"/><ellipse cx="22" cy="35" rx="5" ry="2.5" fill="#6EE7B7" opacity="0.18" transform="rotate(40 22 35)"/></svg>
        </div>
        <div class="links-cta-decoration links-cta-decoration--leaf1">
          <svg viewBox="0 0 30 30" fill="none"><path d="M5 25 C8 15 15 8 25 5 C22 15 15 22 5 25 Z" fill="#34D399" opacity="0.12"/></svg>
        </div>
        <div class="links-cta-decoration links-cta-decoration--leaf2">
          <svg viewBox="0 0 24 24" fill="none"><path d="M3 20 C6 12 12 6 21 4 C18 12 12 18 3 20 Z" fill="#6EE7B7" opacity="0.1"/></svg>
        </div>
        <div class="links-cta-inner">
          <?php if ($applyEmail): ?>
          <a class="links-cta-btn" href="mailto:<?php echo htmlspecialchars($applyEmail); ?>?subject=<?php echo rawurlencode('申请友链 - ' . $this->options->title); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            <span>申请友链</span>
          </a>
          <?php endif; ?>
          <p>如果您的网站符合本站友链要求，欢迎申请交换友链，一起构建更好的技术社区！</p>
        </div>
      </section>
    </div>

    <?php if ($pageShowSidebar): ?>
    <!-- ===== Sidebar ===== -->
    <?php $this->need('sidebar.php'); ?>
    <?php endif; ?>
  </div>

  </div>
</main>

<?php $this->need('footer.php'); ?>
