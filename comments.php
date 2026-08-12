<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * 单条评论渲染（主题风格卡片）
 * 注意：Typecho 只认全局函数名 threadedComments，listComments 的 callback 参数无效
 */
function threadedComments($comments, $options) {
    $commentClass = '';
    if ($comments->authorId) {
        $commentClass = $comments->authorId == $comments->ownerId ? ' comment-by-author' : ' comment-by-user';
    }
    $avatarLetter = mb_strtoupper(mb_substr($comments->author, 0, 1, 'UTF-8'), 'UTF-8');
?>
<li id="<?php $comments->theId(); ?>" class="cosolar-comment<?php echo $commentClass; ?>">
  <div class="cosolar-comment-inner">
    <span class="cosolar-comment-avatar"><?php echo htmlspecialchars($avatarLetter); ?></span>
    <div class="cosolar-comment-main">
      <div class="cosolar-comment-head">
        <span class="cosolar-comment-author">
          <?php if ($comments->url): ?>
          <a href="<?php echo $comments->url; ?>" target="_blank" rel="external nofollow"><?php $comments->author(); ?></a>
          <?php else: ?>
          <?php $comments->author(); ?>
          <?php endif; ?>
        </span>
        <?php if ($comments->authorId && $comments->authorId == $comments->ownerId): ?>
        <span class="cosolar-comment-badge">作者</span>
        <?php endif; ?>
        <span class="cosolar-comment-date"><?php $comments->date('Y-m-d H:i'); ?></span>
      </div>
      <div class="cosolar-comment-body">
        <?php if ($comments->status === 'waiting'): ?>
        <p class="cosolar-comment-waiting">评论正在等待审核</p>
        <?php endif; ?>
        <?php $comments->content(); ?>
      </div>
      <div class="cosolar-comment-reply"><?php $comments->reply('回复'); ?></div>
    </div>
  </div>
  <?php if ($comments->children): ?>
  <ul class="cosolar-comment-children">
    <?php $comments->threadedComments(); ?>
  </ul>
  <?php endif; ?>
</li>
<?php } ?>

<div id="comments" class="cosolar-comments">
  <?php $this->comments()->to($comments); ?>

  <h3 class="cosolar-comments-title">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <?php $this->commentsNum(_t('暂无评论'), _t('已有 1 条评论'), _t('已有 %d 条评论')); ?>
  </h3>

  <?php if ($comments->have()): ?>
  <ul class="cosolar-comment-list">
    <?php $comments->listComments(); ?>
  </ul>
  <div class="cosolar-comments-nav">
    <?php $comments->pageNav('&laquo; 上一页', '下一页 &raquo;'); ?>
  </div>
  <?php endif; ?>

  <?php if ($this->allow('comment')): ?>
  <div id="<?php $this->respondId(); ?>" class="cosolar-respond">
    <h3 class="cosolar-respond-title">
      发表评论
      <span class="cosolar-cancel-reply"><?php $comments->cancelReply('取消回复'); ?></span>
    </h3>
    <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" class="cosolar-comment-form" role="form">
      <?php if (!$this->user->hasLogin()): ?>
      <div class="cosolar-form-row">
        <input type="text" name="author" class="cosolar-input" placeholder="昵称 *" value="<?php $this->remember('author'); ?>" required />
        <input type="email" name="mail" class="cosolar-input" placeholder="邮箱<?php echo $this->options->commentsRequireMail ? ' *' : ''; ?>" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail): ?> required<?php endif; ?> />
        <input type="url" name="url" class="cosolar-input" placeholder="网站（选填）" value="<?php $this->remember('url'); ?>" />
      </div>
      <?php else: ?>
      <p class="cosolar-form-logged">
        已登录：<a href="<?php $this->options->adminUrl('profile.php'); ?>"><?php echo htmlspecialchars($this->user->screenName); ?></a>
        <a href="<?php echo rtrim($this->options->index, '/') . '/action/logout'; ?>" class="cosolar-logout">退出</a>
      </p>
      <?php endif; ?>
      <textarea name="text" class="cosolar-textarea" rows="5" placeholder="写下你的想法..." required><?php $this->remember('text'); ?></textarea>
      <div class="cosolar-form-actions">
        <button type="submit" class="btn btn-primary btn-sm">提交评论</button>
      </div>
      <?php $security = $this->widget('Widget_Security'); ?>
      <input type="hidden" name="_" value="<?php echo $security->getToken($this->request->getRequestUrl()); ?>" />
    </form>
  </div>
  <?php else: ?>
  <p class="cosolar-comments-closed">评论已关闭</p>
  <?php endif; ?>
</div>
