<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
/* 共享侧栏模块渲染器：由引入方（sidebar.php / post.php）先设置
   $GLOBALS['cosolar_sidebar_modules']（模块名数组）和 $GLOBALS['cosolar_has_toc']（是否有文章目录），
   再 $this->need() 本文件。need() 内部 require 的作用域是方法局部，局部变量传不进来，必须用 $GLOBALS。
   可用模块：author / announcement / tag_cloud / wechat / recent_comments / categories / recent / links / hot / bloginfo / tag3d / serverinfo / toc（目录，仅文章页有标题时显示） */
$modules = isset($GLOBALS['cosolar_sidebar_modules']) && is_array($GLOBALS['cosolar_sidebar_modules']) ? $GLOBALS['cosolar_sidebar_modules'] : array();
$hasToc = !empty($GLOBALS['cosolar_has_toc']);
$stat = cosolar_stat();
?>
<?php foreach ($modules as $module): ?>

<?php if ($module === 'author' && cosolar_flag('show_author', true)): ?>
  <?php $this->need('sidebar-author.php'); ?>

<?php elseif ($module === 'announcement' && cosolar_flag('show_announcement', true) && cosolar_opt('announcement_content', '') !== ''): ?>
  <!-- Announcement -->
  <div class="widget widget-announcement">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        公告
      </span>
    </div>
    <div class="announcement-content"><?php echo cosolar_opt('announcement_content', ''); ?></div>
  </div>

<?php elseif ($module === 'tag_cloud' && cosolar_flag('show_tag_cloud', true)): ?>
  <!-- Tag Cloud -->
  <div class="widget widget-tag-cloud">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        热门标签
      </span>
      <?php if (cosolar_page_exists('tags')): ?>
      <a class="widget-link" href="<?php echo rtrim($this->options->index, '/'); ?>/tags.html">全部标签 →</a>
      <?php endif; ?>
    </div>
    <div class="tag-cloud-body">
      <?php
      $tagLimit = intval(cosolar_opt('tag_cloud_count', '20'));
      Typecho_Widget::widget('Widget_Metas_Tag_Cloud', 'sort=count&ignoreZeroCount=1&desc=1&limit=' . $tagLimit)->to($tags);
      $ti = 0;
      while ($tags->next()):
          $weight = intval($tags->count);
          $size = $weight >= 30 ? 16 : 11 + $weight * 0.16;
      ?>
      <a href="<?php $tags->permalink(); ?>" class="tag-cloud-item" style="font-size: <?php echo $size; ?>px; animation-delay: <?php echo ($ti * 0.12); ?>s;"><?php $tags->name(); ?></a>
      <?php $ti++; endwhile; ?>
    </div>
  </div>

<?php elseif ($module === 'wechat' && cosolar_flag('show_wechat_qr', false) && cosolar_opt('wechat_qr_image', '') !== ''): ?>
  <!-- WeChat QR -->
  <div class="widget widget-wechat">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        公众号
      </span>
    </div>
    <div class="wechat-qr-body">
      <img class="wechat-qr-img" src="<?php echo htmlspecialchars(cosolar_opt('wechat_qr_image', '')); ?>" alt="公众号二维码" />
      <p class="wechat-qr-text"><?php echo htmlspecialchars(cosolar_opt('wechat_qr_title', '扫码关注')); ?></p>
    </div>
  </div>

<?php elseif ($module === 'recent_comments' && cosolar_flag('show_recent_comments', true)): ?>
  <!-- 最新评论 -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        最新评论
      </span>
    </div>
    <div class="comment-mini-list">
      <?php
      $rcLimit = max(1, intval(cosolar_opt('recent_comments_count', '5')));
      Typecho_Widget::widget('Widget_Comments_Recent', 'pageSize=' . $rcLimit)->to($rc);
      while ($rc->next()):
      ?>
      <a class="comment-mini-item" href="<?php $rc->permalink(); ?>">
        <span class="comment-mini-avatar"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($rc->author, 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
        <span class="comment-mini-info">
          <span class="comment-mini-head"><b><?php echo htmlspecialchars($rc->author); ?></b><i><?php $rc->date('m-d H:i'); ?></i></span>
          <span class="comment-mini-text"><?php $rc->excerpt(40, '…'); ?></span>
        </span>
      </a>
      <?php endwhile; ?>
    </div>
  </div>

<?php elseif ($module === 'categories' && cosolar_flag('show_categories', true)): ?>
  <!-- Categories -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        专题类别
      </span>
      <?php if (cosolar_page_exists('categories')): ?>
      <a class="widget-link" href="<?php echo rtrim($this->options->index, '/'); ?>/categories.html">全部类别 →</a>
      <?php endif; ?>
    </div>
    <div class="category-grid">
      <?php
      $catLimit = intval(cosolar_opt('categories_count', '6'));
      Typecho_Widget::widget('Widget_Metas_Category_List', 'ignoreZeroCount=1&limit=' . $catLimit)->to($cats);
      while ($cats->next()):
      ?>
      <a href="<?php $cats->permalink(); ?>" class="category-item">
        <span class="category-icon">
          <svg viewBox="0 0 48 48" fill="none"><path fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 6h34s4 2 4 7s-4 7-4 7H5s4-2 4-7s-4-7-4-7m38 22H9s-4 2-4 7s4 7 4 7h34s-4-2-4-7s4-7 4-7"/></svg>
        </span>
        <span class="category-info">
          <span class="category-name"><?php $cats->name(); ?></span>
          <span class="category-count"><?php $cats->count(); ?> 篇</span>
        </span>
      </a>
      <?php endwhile; ?>
    </div>
  </div>

<?php elseif ($module === 'recent' && cosolar_flag('show_recent', true)): ?>
  <!-- Recent Updates -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        近期更新
      </span>
      <?php if (cosolar_page_exists('archives')): ?>
      <a class="widget-link" href="<?php echo rtrim($this->options->index, '/'); ?>/archives.html">查看全部 →</a>
      <?php endif; ?>
    </div>
    <div class="recent-list">
      <?php
      $recentLimit = intval(cosolar_opt('recent_count', '5'));
      Typecho_Widget::widget('Widget_Contents_Post_Recent', 'pageSize=' . $recentLimit)->to($recent);
      while ($recent->next()):
      ?>
      <div class="recent-item">
        <span class="recent-badge">NEW</span>
        <div class="recent-info">
          <div class="recent-title"><a href="<?php $recent->permalink(); ?>"><?php $recent->title(); ?></a></div>
          <div class="recent-date"><?php $recent->date('Y-m-d'); ?></div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>

<?php elseif ($module === 'links' && cosolar_flag('show_sidebar_links', true)): ?>
  <?php
  $allLinks = cosolar_parse_lines(cosolar_opt('links_data', ''));
  if (count($allLinks) > 0):
      shuffle($allLinks);
      $linksLimit = intval(cosolar_opt('sidebar_links_count', '5'));
      $showLinks = array_slice($allLinks, 0, $linksLimit);
      $linksPage = cosolar_url(cosolar_opt('links_url', '/links.html'));
  ?>
  <!-- 友情链接 -->
  <div class="widget widget-sidebar-links">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        友情链接
      </span>
      <?php if (cosolar_page_exists('links')): ?>
      <a class="widget-link" href="<?php echo htmlspecialchars($linksPage); ?>">全部友链 →</a>
      <?php endif; ?>
    </div>
    <div class="sidebar-links-list">
      <?php foreach ($showLinks as $link):
          $lName = isset($link[0]) ? $link[0] : '';
          $lUrl = isset($link[1]) ? $link[1] : '';
          $lLogo = isset($link[2]) ? $link[2] : '';
          $lDesc = isset($link[3]) ? $link[3] : '';
      ?>
      <a href="<?php echo htmlspecialchars($lUrl); ?>" class="sidebar-link-item" target="_blank" rel="noopener">
        <span class="sidebar-link-logo">
          <?php if ($lLogo): ?>
          <img src="<?php echo htmlspecialchars($lLogo); ?>" alt="<?php echo htmlspecialchars($lName); ?>" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('is-fallback');" />
          <?php else: ?>
          <span class="sidebar-link-logo-fallback"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($lName, 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
          <?php endif; ?>
        </span>
        <span class="sidebar-link-info">
          <span class="sidebar-link-name"><?php echo htmlspecialchars($lName); ?></span>
          <?php if ($lDesc): ?>
          <span class="sidebar-link-desc"><?php echo htmlspecialchars($lDesc); ?></span>
          <?php endif; ?>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

<?php elseif ($module === 'hot' && cosolar_flag('show_hot', true)): ?>
  <!-- 热门文章（按浏览量，带缩略图） -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
        热门文章
      </span>
    </div>
    <div class="hs-hot-list">
      <?php
      $hotLimit = max(1, intval(cosolar_opt('hot_count', '5')));
      foreach (cosolar_hot_posts($hotLimit) as $hp):
      ?>
      <a class="hs-hot-item" href="<?php echo htmlspecialchars($hp['url']); ?>">
        <img class="hs-hot-thumb" src="<?php echo htmlspecialchars($hp['cover']); ?>" alt="" loading="lazy" onerror="this.style.visibility='hidden';" />
        <span class="hs-hot-info">
          <span class="hs-hot-title"><?php echo htmlspecialchars($hp['title']); ?></span>
          <span class="hs-hot-views"><?php echo number_format($hp['views']); ?> 阅读 · <?php echo htmlspecialchars($hp['date']); ?></span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

<?php elseif ($module === 'bloginfo' && cosolar_flag('show_bloginfo', true)): ?>
  <!-- 博客信息 -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        博客信息
      </span>
    </div>
    <div class="hs-info-list">
      <?php
      $biJoin = cosolar_opt('author_join_date', '');
      $biTs = $biJoin !== '' ? strtotime($biJoin) : $stat['join_ts'];
      if ($biTs === false || $biTs <= 0) $biTs = $stat['join_ts'];
      $biDays = max(1, intval(floor((time() - $biTs) / 86400)) + 1);
      ?>
      <div class="hs-info-row">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        文章数目 <b><?php echo number_format($stat['posts']); ?> 篇</b>
      </div>
      <div class="hs-info-row">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        评论数目 <b><?php echo number_format($stat['comments']); ?> 条</b>
      </div>
      <div class="hs-info-row">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        累计访问 <b><?php echo number_format($stat['views']); ?> 次</b>
      </div>
      <div class="hs-info-row">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
        全站字数 <b><?php echo number_format($stat['words']); ?> 字</b>
      </div>
      <div class="hs-info-row">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        运行天数 <b><?php echo number_format($biDays); ?> 天</b>
      </div>
    </div>
  </div>

<?php elseif ($module === 'tag3d' && cosolar_flag('show_tag3d', true)): ?>
  <!-- 3D 球形标签云（handsome.js 驱动旋转） -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        标签云
      </span>
      <?php if (cosolar_page_exists('tags')): ?>
      <a class="widget-link" href="<?php echo rtrim($this->options->index, '/'); ?>/tags.html">全部标签 →</a>
      <?php endif; ?>
    </div>
    <div class="hs-tag3d" id="hsTag3d">
      <?php
      $tag3dLimit = max(5, intval(cosolar_opt('tag3d_count', '30')));
      Typecho_Widget::widget('Widget_Metas_Tag_Cloud', 'sort=count&ignoreZeroCount=1&desc=1&limit=' . $tag3dLimit)->to($tags3d);
      while ($tags3d->next()):
          $w3 = intval($tags3d->count);
          $size3 = $w3 >= 30 ? 15 : 11 + $w3 * 0.13;
      ?>
      <a href="<?php $tags3d->permalink(); ?>" style="font-size: <?php echo $size3; ?>px;"><?php $tags3d->name(); ?></a>
      <?php endwhile; ?>
    </div>
  </div>

<?php elseif ($module === 'toc' && !empty($hasToc)): ?>
  <!-- 文章目录（仅文章页；正文无 h2-h4 标题时整个模块不渲染） -->
  <div class="toc-widget">
    <div class="toc-title">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px"><line x1="8" y1="6" x2="21" y2="6" /><line x1="8" y1="12" x2="21" y2="12" /><line x1="8" y1="18" x2="21" y2="18" /><line x1="3" y1="6" x2="3.01" y2="6" /><line x1="3" y1="12" x2="3.01" y2="12" /><line x1="3" y1="18" x2="3.01" y2="18" /></svg>
      <span>目录</span>
    </div>
    <nav class="toc-nav" id="tocNav"></nav>
  </div>

<?php elseif ($module === 'serverinfo' && cosolar_flag('show_serverinfo', true)): ?>
  <!-- 服务器状态（数据来自服务器 /proc 与 PHP 内置函数，读不到的项自动隐藏；访客信息在顶栏按钮里） -->
  <div class="widget">
    <div class="widget-title">
      <span class="title-text">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
        运行状态
      </span>
    </div>
    <div class="hs-srv-body">
      <?php echo cosolar_server_bars_html(); ?>
      <?php echo cosolar_server_rows_html(); ?>
    </div>
  </div>

<?php endif; ?>
<?php endforeach; ?>
