<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
/* 博客信息卡片（作者资料）：主页侧边栏与文章页侧栏共用 */
$authorName = cosolar_opt('author_name', $this->options->title);
$authorAvatar = cosolar_opt('author_avatar', '');
$authorBio = cosolar_opt('author_bio', '');
$authorBg = cosolar_opt('author_bg_image', '');
$authorBgCol = cosolar_opt('author_bg_color', '');
$hasBg = $authorBg !== '';
$hasBgCol = $authorBgCol !== '';
$bgStyle = $hasBg ? 'background:url(' . htmlspecialchars($authorBg) . ') center/cover no-repeat;' : ($hasBgCol ? 'background:' . htmlspecialchars($authorBgCol) . ';' : '');
$authorStat = cosolar_stat();
$siteRoot = rtrim($this->options->index, '/');
?>
<!-- Author Profile -->
<div class="widget widget-author<?php echo ($hasBg || $hasBgCol) ? ' has-bg' : ''; ?>" style="<?php echo $bgStyle; ?>">
  <div class="author-profile">
    <div class="author-avatar">
      <?php if ($authorAvatar): ?>
      <img src="<?php echo htmlspecialchars($authorAvatar); ?>" alt="<?php echo htmlspecialchars($authorName); ?>" />
      <?php else: ?>
      <span class="author-avatar-fallback"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($authorName, 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
      <?php endif; ?>
    </div>
    <h3 class="author-name"><?php echo htmlspecialchars($authorName); ?></h3>
    <?php if ($authorBio): ?>
    <p class="author-bio"><?php echo htmlspecialchars($authorBio); ?></p>
    <?php endif; ?>
    <div class="author-divider"></div>
    <div class="author-stats">
      <?php if (cosolar_page_exists('archives')): ?>
      <a class="author-stat" href="<?php echo $siteRoot; ?>/archives.html">
        <span class="author-stat-num"><?php echo $authorStat['posts']; ?></span>
        <span class="author-stat-label">文章</span>
      </a>
      <?php else: ?>
      <span class="author-stat">
        <span class="author-stat-num"><?php echo $authorStat['posts']; ?></span>
        <span class="author-stat-label">文章</span>
      </span>
      <?php endif; ?>
      <?php if (cosolar_page_exists('categories')): ?>
      <a class="author-stat" href="<?php echo $siteRoot; ?>/categories.html">
        <span class="author-stat-num"><?php echo $authorStat['categories']; ?></span>
        <span class="author-stat-label">分类</span>
      </a>
      <?php else: ?>
      <span class="author-stat">
        <span class="author-stat-num"><?php echo $authorStat['categories']; ?></span>
        <span class="author-stat-label">分类</span>
      </span>
      <?php endif; ?>
      <?php if (cosolar_page_exists('tags')): ?>
      <a class="author-stat" href="<?php echo $siteRoot; ?>/tags.html">
        <span class="author-stat-num"><?php echo $authorStat['tags']; ?></span>
        <span class="author-stat-label">标签</span>
      </a>
      <?php else: ?>
      <span class="author-stat">
        <span class="author-stat-num"><?php echo $authorStat['tags']; ?></span>
        <span class="author-stat-label">标签</span>
      </span>
      <?php endif; ?>
    </div>
    <div class="author-meta">
      <?php
      $socialLinks = cosolar_parse_lines(cosolar_opt('author_social_links', ''));
      foreach ($socialLinks as $link):
          $lName = isset($link[0]) ? $link[0] : '';
          $lUrl = isset($link[1]) ? $link[1] : '';
          $lIcon = isset($link[2]) ? $link[2] : '';
          $isIconfont = $lIcon && strpos($lIcon, 'iconfont') === 0;
          $lUrl = cosolar_url($lUrl);
      ?>
      <a href="<?php echo $lUrl ? htmlspecialchars($lUrl) : '#'; ?>" aria-label="<?php echo htmlspecialchars($lName ? $lName : '社交链接'); ?>" class="author-link<?php echo $lUrl ? '' : ' is-disabled'; ?>" target="_blank" rel="noopener">
        <?php if ($lIcon && !$isIconfont): ?>
        <iconify-icon icon="<?php echo htmlspecialchars($lIcon); ?>" inline></iconify-icon>
        <?php elseif ($lIcon): ?>
        <i class="<?php echo htmlspecialchars($lIcon); ?>"></i>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
