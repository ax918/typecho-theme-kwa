/* Cosolar Typecho 补充脚本：搜索弹层 / 分页跳转 / 点赞本地化 / 订阅表单 */
(function () {
  /* ========== 搜索弹层 ========== */
  var searchBtn = document.getElementById('cosolarSearchBtn');
  var searchMask = document.getElementById('cosolarSearchMask');
  var searchModal = document.getElementById('cosolarSearchModal');
  var searchForm = document.getElementById('cosolarSearchForm');
  var searchInput = document.getElementById('cosolarSearchInput');

  function openSearch() {
    if (!searchModal) return;
    searchMask.classList.add('show');
    searchModal.classList.add('show');
    setTimeout(function () { searchInput && searchInput.focus(); }, 120);
  }
  function closeSearch() {
    if (!searchModal) return;
    searchMask.classList.remove('show');
    searchModal.classList.remove('show');
  }

  if (searchBtn) {
    searchBtn.addEventListener('click', openSearch);
    searchBtn.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openSearch(); }
    });
  }
  if (searchMask) searchMask.addEventListener('click', closeSearch);
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
      e.preventDefault();
      searchModal && searchModal.classList.contains('show') ? closeSearch() : openSearch();
    }
    if (e.key === 'Escape') closeSearch();
  });
  if (searchForm) {
    searchForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var kw = (searchInput.value || '').trim();
      if (!kw) return;
      var base = searchForm.getAttribute('action');
      window.location.href = base + encodeURIComponent(kw) + '/';
    });
  }

  /* ========== 分页跳转 ========== */
  document.querySelectorAll('.pagination-jump').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var input = form.querySelector('.jump-input');
      var base = form.getAttribute('data-base') || '';
      var n = parseInt(input && input.value, 10);
      var max = parseInt(input && input.getAttribute('max'), 10) || 1;
      if (!n || n < 1) n = 1;
      if (n > max) n = max;
      if (base) window.location.href = base.replace(/page\/999999\//, 'page/' + n + '/');
    });
  });

  /* ========== 点赞按钮本地化（原 Halo 点赞 API 在 Typecho 下不可用） ========== */
  var upvoteBtn = document.getElementById('upvoteBtn');
  if (upvoteBtn) {
    var postId = upvoteBtn.getAttribute('data-post') || '0';
    var storeKey = 'cosolar-upvote-' + postId;
    var countEl = document.getElementById('upvoteCount');
    var saved = 0;
    try { saved = parseInt(localStorage.getItem(storeKey) || '0', 10) || 0; } catch (err) {}
    if (countEl) countEl.textContent = String(saved);
    if (saved > 0) upvoteBtn.classList.add('active');

    document.addEventListener('click', function (e) {
      var btn = e.target && e.target.closest ? e.target.closest('#upvoteBtn') : null;
      if (!btn) return;
      e.stopImmediatePropagation();
      e.preventDefault();
      try {
        var cur = parseInt(localStorage.getItem(storeKey) || '0', 10) || 0;
        if (cur > 0) {
          cur = 0;
          btn.classList.remove('active');
        } else {
          cur = 1;
          btn.classList.add('active');
        }
        localStorage.setItem(storeKey, String(cur));
        if (countEl) countEl.textContent = String(cur);
      } catch (err) {}
    }, true);
  }

  /* ========== 订阅表单（未配置提交地址时仅提示） ========== */
  document.querySelectorAll('.footer-subscribe-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var action = form.getAttribute('action') || '#';
      if (action === '#') {
        e.preventDefault();
        var btn = form.querySelector('.footer-subscribe-btn');
        if (btn) {
          var old = btn.textContent;
          btn.textContent = '暂未开放';
          setTimeout(function () { btn.textContent = old; }, 1500);
        }
      }
    });
  });

  /* ========== 评论按钮滚动到评论区 ========== */
  var commentBtn = document.getElementById('commentBtn');
  if (commentBtn) {
    commentBtn.addEventListener('click', function () {
      var target = document.getElementById('comments');
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
})();
