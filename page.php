<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>
<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <?php $pageShowSidebar = cosolar_flag('show_sidebar', true); ?>
  <div class="layout-grid<?php echo $pageShowSidebar ? '' : ' no-sidebar'; ?>">
    <div class="content-area">
      <article class="article-detail">
        <header class="article-detail-header">
          <h1 class="article-detail-title"><?php $this->title(); ?></h1>
        </header>
        <div class="prose">
          <?php $this->content(); ?>
        </div>
      </article>

      <?php if ($this->allow('comment')): ?>
      <div style="margin-top: 24px">
        <?php $this->need('comments.php'); ?>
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
