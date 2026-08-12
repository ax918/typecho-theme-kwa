<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
cosolar_add_view($this->cid);
$postNav = cosolar_prev_next($this);
/* 正文是否含 h2-h4 标题（决定目录小部件是否显示） */
$hasToc = preg_match('/<h[2-4][\s>]/i', $this->content) === 1;
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <div class="post-layout">
    <!-- Floating Action Bar -->
    <aside class="post-actions" id="postActions">
      <div class="post-actions-inner">
      <!-- 阅读进度条 -->
      <div class="reading-progress" id="readingProgress" aria-hidden="true"></div>
      <button class="action-btn action-toc" id="tocBtn" title="目录" aria-label="打开目录">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6" /><line x1="8" y1="12" x2="21" y2="12" /><line x1="8" y1="18" x2="21" y2="18" /><line x1="3" y1="6" x2="3.01" y2="6" /><line x1="3" y1="12" x2="3.01" y2="12" /><line x1="3" y1="18" x2="3.01" y2="18" /></svg>
        <span class="action-count toc-percent" id="tocPercent">0%</span>
      </button>
      <button class="action-btn action-upvote" id="upvoteBtn" data-post="<?php echo $this->cid; ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 10v12" /><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" /></svg>
        <span class="action-count" id="upvoteCount">0</span>
      </button>
      <button class="action-btn action-comment" id="commentBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" /></svg>
        <span class="action-count"><?php $this->commentsNum('%d'); ?></span>
      </button>
      <button class="action-btn action-share" id="shareBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3" /><circle cx="6" cy="12" r="3" /><circle cx="18" cy="19" r="3" /><line x1="8.59" y1="13.51" x2="15.42" y2="17.49" /><line x1="15.41" y1="6.51" x2="8.59" y2="10.49" /></svg>
      </button>
      <div class="action-share-menu" id="shareMenu">
        <button class="share-item" data-share="wechat" title="微信分享">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8.5 13.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm6 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2zM8.69 4C4.44 4 1 6.94 1 10.6c0 2.1 1.14 3.95 2.9 5.15L3 19l3.2-1.7c.79.2 1.63.3 2.49.3.2 0 .4 0 .6-.02-.16-.5-.25-1.02-.25-1.58 0-3.36 3.2-6.1 7.15-6.1.2 0 .4 0 .6.02C16.3 6.32 12.86 4 8.69 4zM21 12.5C21 9.46 18.14 7 14.6 7s-6.4 2.46-6.4 5.5 2.86 5.5 6.4 5.5c.7 0 1.36-.1 2-.28L19 19l-.6-1.9c1.6-.96 2.6-2.5 2.6-4.6z" /></svg>
          <span>微信</span>
        </button>
        <button class="share-item" data-share="weibo" title="微博分享">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.31 8.17c-3.43.34-6.04 2.6-6.04 5.07 0 2.64 3.88 4.4 8.17 3.95 4.28-.44 7.42-2.92 7.42-5.56 0-2.64-3.14-4.4-7.42-3.96-.05 0-.09.02-.13.02zM7.5 17.5c-2.2.13-4.1-1.3-4.23-2.9-.13-1.6 1.55-3.05 3.75-3.18 2.2-.13 4.1 1.3 4.23 2.9.13 1.6-1.55 3.05-3.75 3.18zm5.75-7.83c-.2-.05-.34-.08-.24-.35.23-.6.25-1.12.01-1.49-.46-.7-1.72-.67-3.16-.02 0 0-.45.2-.34-.16.22-.7.19-1.3-.15-1.64-.81-.81-2.96.03-4.8 1.88-1.38 1.38-2.18 2.96-2.18 4.27 0 2.52 3.23 4.05 6.39 4.05 4.14 0 6.9-2.4 6.9-4.31 0-1.15-.97-1.81-1.72-2.08zm6.45-2.08c-.7-.78-1.69-1.13-2.62-.97-.26.04-.43.29-.39.55.04.26.29.43.55.39.61-.1 1.26.13 1.71.63s.64 1.18.52 1.78c-.05.26.12.51.38.56.03.01.06.01.09.01.23 0 .43-.16.47-.39.18-.87-.07-1.78-.71-2.5zm1.8-1.64c-1.42-1.57-3.5-2.19-5.42-1.83-.3.06-.5.34-.44.64.06.3.34.5.64.44 1.5-.28 3.12.2 4.23 1.43 1.11 1.23 1.43 2.88.99 4.34-.09.29.07.6.36.69.05.02.11.02.16.02.24 0 .46-.15.53-.39.57-1.87.17-3.98-1.21-5.52zM7.62 15.06c-.42.1-.88-.07-1.02-.38-.14-.31.07-.65.48-.78.42-.13.88.04 1.02.35.14.31-.07.71-.48.81zm1.57-1.3c-.15.1-.34.1-.43-.02-.09-.12-.05-.31.1-.41.15-.1.34-.1.43.02.09.12.05.31-.1.41zm-.42-3.49c-2.2.13-3.88 1.58-3.75 3.18.13 1.6 2.03 3.03 4.23 2.9 2.2-.13 3.88-1.58 3.75-3.18-.13-1.6-2.03-3.03-4.23-2.9z" /></svg>
          <span>微博</span>
        </button>
        <button class="share-item" data-share="copy" title="复制链接">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
          <span>复制链接</span>
        </button>
      </div>
      <button class="action-btn action-backtop" id="backtopBtn" title="回到顶部">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="19" x2="12" y2="5" /><polyline points="5 12 12 5 19 12" /></svg>
      </button>
      </div>
    </aside>

    <div class="content-area">
      <article class="article-detail">
        <!-- Cover（可在主题设置关闭） -->
        <?php if (cosolar_flag('show_post_cover', true)): ?>
        <div class="article-detail-cover">
          <img src="<?php echo htmlspecialchars(cosolar_cover($this)); ?>" alt="" />
        </div>
        <?php endif; ?>

        <!-- Header -->
        <header class="article-detail-header">
          <h1 class="article-detail-title"><?php $this->title(); ?></h1>
          <div class="article-detail-meta">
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
              <span><?php echo cosolar_views($this->cid); ?> 阅读</span>
            </span>
            <span class="meta-item" id="postWordCount" hidden>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /><line x1="8" y1="13" x2="16" y2="13" /><line x1="8" y1="17" x2="16" y2="17" /></svg>
              <span class="word-count-text"></span>
            </span>
            <span class="meta-item" id="postReadTime" hidden>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
              <span class="read-time-text"></span>
            </span>
            <?php if ($this->commentsNum > 0): ?>
            <span class="meta-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" /></svg>
              <span><?php $this->commentsNum('%d'); ?> 评论</span>
            </span>
            <?php endif; ?>
            <?php if (!empty($this->categories)): ?>
            <span class="meta-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" /></svg>
              <?php foreach ($this->categories as $cat): ?>
              <a href="<?php echo rtrim($this->options->index, '/'); ?>/category/<?php echo urlencode($cat['slug']); ?>/" style="color: inherit; margin-right: 4px"><?php echo htmlspecialchars($cat['name']); ?></a>
              <?php endforeach; ?>
            </span>
            <?php endif; ?>
          </div>
        </header>

        <!-- AI 摘要卡片（AiComment 插件生成的自定义字段，主题直接渲染） -->
        <?php cosolar_ai_summary_card($this); ?>

        <!-- Content -->
        <div class="prose">
          <?php $this->content(); ?>
        </div>

        <!-- Footer -->
        <footer class="article-footer">
          <!-- Tags -->
          <?php if (!empty($this->tags)): ?>
          <div class="article-tags-row">
            <?php foreach ($this->tags as $tag): ?>
            <a href="<?php echo rtrim($this->options->index, '/'); ?>/tag/<?php echo urlencode($tag['slug']); ?>/" class="tag"><?php echo htmlspecialchars($tag['name']); ?></a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <!-- Prev/Next Navigation -->
          <div class="post-nav">
            <?php if ($postNav['prev']): ?>
            <a class="post-nav-item" href="<?php echo htmlspecialchars($postNav['prev']['url']); ?>">
              <span class="post-nav-label">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px; display: inline; vertical-align: middle"><polyline points="15 18 9 12 15 6" /></svg>
                上一篇
              </span>
              <span class="post-nav-title"><?php echo htmlspecialchars($postNav['prev']['title']); ?></span>
            </a>
            <?php else: ?>
            <span class="post-nav-item" style="opacity: 0.4">
              <span class="post-nav-label">上一篇</span>
              <span class="post-nav-title">没有了</span>
            </span>
            <?php endif; ?>
            <?php if ($postNav['next']): ?>
            <a class="post-nav-item next" href="<?php echo htmlspecialchars($postNav['next']['url']); ?>">
              <span class="post-nav-label">
                下一篇
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 12px; height: 12px; display: inline; vertical-align: middle"><polyline points="9 18 15 12 9 6" /></svg>
              </span>
              <span class="post-nav-title"><?php echo htmlspecialchars($postNav['next']['title']); ?></span>
            </a>
            <?php else: ?>
            <span class="post-nav-item next" style="opacity: 0.4">
              <span class="post-nav-label">下一篇</span>
              <span class="post-nav-title">没有了</span>
            </span>
            <?php endif; ?>
          </div>
        </footer>
      </article>

      <!-- Comments -->
      <?php if ($this->allow('comment')): ?>
      <div style="margin-top: 24px">
        <?php $this->need('comments.php'); ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- TOC Sidebar（模块可在主题设置「文章页侧栏模块」自定义） -->
    <aside class="toc-sidebar" id="tocSidebar">
      <?php
      /* 同 sidebar.php：通过 $GLOBALS 传参给 need() 包含的共享渲染器 */
      $GLOBALS['cosolar_sidebar_modules'] = cosolar_module_list(cosolar_opt('post_sidebar_modules', "author\ntoc\nhot"));
      $GLOBALS['cosolar_has_toc'] = !empty($hasToc);
      $this->need('sidebar-modules.php');
      ?>
    </aside>
  </div>

  <!-- 移动端目录抽屉 -->
  <div class="toc-drawer-mask" id="tocDrawerMask"></div>
  <aside class="toc-drawer" id="tocDrawer" aria-hidden="true">
    <div class="toc-drawer-header">
      <span class="toc-drawer-title">目录</span>
      <button class="toc-drawer-close" id="tocDrawerClose" aria-label="关闭目录">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" /></svg>
      </button>
    </div>
    <nav class="toc-drawer-nav" id="tocDrawerNav"></nav>
  </aside>

  </div>
</main>

<?php $this->need('footer.php'); ?>
