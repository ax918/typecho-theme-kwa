<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$showFooterMain = cosolar_flag('show_footer_main', true);
$showFooterPowered = cosolar_flag('show_footer_powered', true);
$subscribeAction = cosolar_opt('footer_subscribe_action', '');
$privacyUrl = cosolar_url(cosolar_opt('privacy_url', ''));
$termsUrl = cosolar_url(cosolar_opt('terms_url', ''));
$linksUrl = cosolar_url(cosolar_opt('links_url', ''));
$aboutUrl = cosolar_url(cosolar_opt('about_url', ''));
$footerLogo = cosolar_opt('footer_logo_image', cosolar_opt('logo_image', ''));
$footerLogoW = intval(cosolar_opt('logo_image_width', '36'));
$footerLogoH = intval(cosolar_opt('logo_image_height', '36'));
$footerName = cosolar_opt('footer_logo_text', cosolar_opt('logo_text', $this->options->title));
$footerTagline = cosolar_opt('footer_tagline', cosolar_opt('tagline', $this->options->description));
$footerDesc = cosolar_opt('footer_description', $footerTagline);
$authorJoinDate = cosolar_opt('author_join_date', '');
$authorLocation = cosolar_opt('author_location', '');
$footerText = cosolar_opt('footer_text', '');
$icp = trim(cosolar_opt('icp', ''));
$stat = cosolar_stat();
$socialLinks = cosolar_parse_lines(cosolar_opt('author_social_links', ''));
$siteRoot = rtrim($this->options->index, '/');
?>
<!-- ===== Footer ===== -->
<footer class="site-footer">
  <div class="container">
    <?php if ($showFooterMain): ?>
    <div class="footer-main">
      <!-- Brand -->
      <div class="footer-brand">
        <a class="footer-logo" href="<?php $this->options->siteUrl(); ?>">
          <?php if ($footerLogo): ?>
          <img class="footer-logo-image" src="<?php echo htmlspecialchars($footerLogo); ?>" width="<?php echo $footerLogoW; ?>" height="<?php echo $footerLogoH; ?>" style="width:<?php echo $footerLogoW; ?>px;height:<?php echo $footerLogoH; ?>px;" alt="Logo" />
          <?php else: ?>
          <span class="footer-logo-icon"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($footerName, 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
          <?php endif; ?>
          <div class="footer-logo-text">
            <span class="footer-logo-name"><?php echo htmlspecialchars($footerName); ?></span>
            <span class="footer-logo-tagline"><?php echo htmlspecialchars($footerTagline); ?></span>
          </div>
        </a>
        <p class="footer-desc"><?php echo htmlspecialchars($footerDesc); ?></p>
        <div class="footer-social">
          <?php foreach ($socialLinks as $link):
              $lName = isset($link[0]) ? $link[0] : '';
              $lUrl = isset($link[1]) ? $link[1] : '';
              $lIcon = isset($link[2]) ? $link[2] : '';
              $isIconfont = $lIcon && strpos($lIcon, 'iconfont') === 0;
              $lUrl = cosolar_url($lUrl);
          ?>
          <a href="<?php echo $lUrl ? htmlspecialchars($lUrl) : '#'; ?>" aria-label="<?php echo htmlspecialchars($lName ? $lName : '社交链接'); ?>" class="footer-social-link<?php echo $lUrl ? '' : ' is-disabled'; ?>" target="_blank" rel="noopener">
            <?php if ($lIcon && !$isIconfont): ?>
            <iconify-icon icon="<?php echo htmlspecialchars($lIcon); ?>" inline></iconify-icon>
            <?php elseif ($lIcon): ?>
            <i class="<?php echo htmlspecialchars($lIcon); ?>"></i>
            <?php endif; ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Middle section: Site Stats -->
      <div class="footer-middle">
        <div class="footer-card footer-profile-card">
          <div class="footer-profile-stats">
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-visit" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['views']); ?></span>
              <span class="footer-stat-cell-label">访问量</span>
            </div>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-comment" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['comments']); ?></span>
              <span class="footer-stat-cell-label">评论数</span>
            </div>
            <?php if (cosolar_page_exists('archives')): ?>
            <a class="footer-stat-cell" href="<?php echo $siteRoot; ?>/archives.html">
              <span class="footer-stat-cell-icon footer-stat-icon-post" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['posts']); ?></span>
              <span class="footer-stat-cell-label">文章数</span>
            </a>
            <?php else: ?>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-post" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['posts']); ?></span>
              <span class="footer-stat-cell-label">文章数</span>
            </div>
            <?php endif; ?>
            <?php if (cosolar_page_exists('categories')): ?>
            <a class="footer-stat-cell" href="<?php echo $siteRoot; ?>/categories.html">
              <span class="footer-stat-cell-icon footer-stat-icon-category" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['categories']); ?></span>
              <span class="footer-stat-cell-label">分类数</span>
            </a>
            <?php else: ?>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-category" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['categories']); ?></span>
              <span class="footer-stat-cell-label">分类数</span>
            </div>
            <?php endif; ?>
            <?php
            /* 建站时间：优先主题设置，否则自动取最早文章日期 */
            $joinDateText = $authorJoinDate !== '' ? $authorJoinDate : $stat['join_date'];
            $joinTsCalc = strtotime($joinDateText);
            if ($joinTsCalc === false || $joinTsCalc <= 0) $joinTsCalc = $stat['join_ts'];
            $runDays = max(1, intval(floor((time() - $joinTsCalc) / 86400)) + 1);
            ?>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-join" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              </span>
              <span class="footer-stat-cell-value footer-stat-cell-value-text"><?php echo htmlspecialchars($joinDateText); ?></span>
              <span class="footer-stat-cell-label">建站时间</span>
            </div>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-like" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($runDays); ?></span>
              <span class="footer-stat-cell-label">运行天数</span>
            </div>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-location" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
              </span>
              <span class="footer-stat-cell-value"><?php echo number_format($stat['words']); ?></span>
              <span class="footer-stat-cell-label">总字数</span>
            </div>
            <?php if ($authorLocation): ?>
            <div class="footer-stat-cell">
              <span class="footer-stat-cell-icon footer-stat-icon-location" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <span class="footer-stat-cell-value footer-stat-cell-value-text"><?php echo htmlspecialchars($authorLocation); ?></span>
              <span class="footer-stat-cell-label">博主地址</span>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Subscribe -->
      <div class="footer-subscribe">
        <h4 class="footer-subscribe-title">订阅更新</h4>
        <p class="footer-subscribe-desc">订阅我们的技术文章，每周精选内容送达你的邮箱</p>
        <form class="footer-subscribe-form" action="<?php echo $subscribeAction ? htmlspecialchars($subscribeAction) : '#'; ?>" method="post">
          <label class="footer-input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <input type="email" name="email" placeholder="输入你的邮箱" required />
          </label>
          <button type="submit" class="footer-subscribe-btn">订阅</button>
        </form>
        <div class="footer-legal">
          <?php $sepNeeded = false; ?>
          <?php if ($privacyUrl): ?>
          <a class="footer-legal-link" href="<?php echo htmlspecialchars($privacyUrl); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            隐私政策
          </a>
          <?php $sepNeeded = true; endif; ?>
          <?php if ($termsUrl): ?>
          <?php if ($sepNeeded): ?><span>|</span><?php endif; ?>
          <a class="footer-legal-link" href="<?php echo htmlspecialchars($termsUrl); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
            使用条款
          </a>
          <?php $sepNeeded = true; endif; ?>
          <?php if ($linksUrl): ?>
          <?php if ($sepNeeded): ?><span>|</span><?php endif; ?>
          <a class="footer-legal-link" href="<?php echo htmlspecialchars($linksUrl); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            友情链接
          </a>
          <?php $sepNeeded = true; endif; ?>
          <?php if ($aboutUrl): ?>
          <?php if ($sepNeeded): ?><span>|</span><?php endif; ?>
          <a class="footer-legal-link" href="<?php echo htmlspecialchars($aboutUrl); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            关于我们
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="footer-bottom">
      <div class="footer-copy">
        <span class="footer-copy-text"><?php echo $footerText !== '' ? $footerText : htmlspecialchars($this->options->title); ?></span>
        <?php if ($icp !== ''): ?>
        <a class="footer-badge" href="https://beian.miit.gov.cn/" title="<?php echo htmlspecialchars($icp); ?>" target="_blank" rel="noopener">
          <svg class="footer-badge-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2 4 5v6c0 5 3.5 8.5 8 11 4.5-2.5 8-6 8-11V5l-8-3z" fill="var(--color-primary)"/>
            <path d="m8.5 12 2.2 2.2 4.3-4.4" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span><?php echo htmlspecialchars($icp); ?></span>
        </a>
        <?php endif; ?>
      </div>
      <?php if ($showFooterPowered): ?>
      <div class="footer-powered">
        <span class="footer-powered-item">
          <svg class="footer-powered-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
          <span>Powered by</span>
          <a href="https://typecho.org" target="_blank" rel="noopener">Typecho</a>
        </span>
        <span class="footer-powered-divider"></span>
        <?php echo cosolar_credit(); ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</footer>
<script src="<?php echo cosolar_asset('extra.js'); ?>"></script>
<?php if (cosolar_music_on()): ?>
<script src="<?php echo cosolar_asset('vendor/APlayer.min.js'); ?>"></script>
<?php if (cosolar_opt('music_server', 'local') === 'local'): ?>
<!-- 本地音乐模式：自建音频列表，不加载 Meting（第三方平台接口） -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.APlayer || !document.getElementById('hsLocalAPlayer')) return;
  var audioList = <?php
    $hsSongs = cosolar_music_local_songs();
    $hsAudio = array();
    foreach ($hsSongs as $s) {
        $hsAudio[] = array(
            'name' => $s['name'],
            'artist' => $s['artist'],
            'url' => $s['url'],
            'cover' => $s['cover'] !== '' ? $s['cover'] : cosolar_asset('images/default_post_cover.png'),
        );
    }
    echo json_encode($hsAudio, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  ?>;
  var ap = new APlayer({
    container: document.getElementById('hsLocalAPlayer'),
    listFolded: true,
    listMaxHeight: '220px',
    autoplay: <?php echo cosolar_flag('music_autoplay', false) ? 'true' : 'false'; ?>,
    volume: <?php echo floatval(cosolar_opt('music_volume', '0.7')); ?>,
    order: <?php echo cosolar_opt('music_order', 'list') === 'random' ? "'random'" : "'list'"; ?>,
    audio: audioList
  });
  window.aplayers = window.aplayers || [];
  window.aplayers.push(ap);
});
</script>
<?php else: ?>
<script src="<?php echo cosolar_asset('vendor/Meting.min.js'); ?>"></script>
<?php endif; ?>
<?php endif; ?>
<!-- handsome.js：两种形态都加载（3D标签云交互依赖它）；顶栏/音乐相关逻辑找不到元素会自动跳过 -->
<script src="<?php echo cosolar_asset('handsome.js'); ?>?v=20260808a"></script>
<?php $this->footer(); ?>
</body>
</html>
