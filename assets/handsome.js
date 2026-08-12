/* handsome.js — Handsome 风外壳交互：顶栏下拉 / 字体切换 / 分享 / 3D标签云 / 音乐播放器 */
(function () {
  "use strict";

  function ready(fn) {
    if (document.readyState !== "loading") fn();
    else document.addEventListener("DOMContentLoaded", fn);
  }

  /* ---------- 顶栏下拉：点击开关，点外部/按 ESC 关闭 ---------- */
  function initDropdowns() {
    var items = document.querySelectorAll(".hs-tb-item");
    if (!items.length) return;
    function closeAll(except) {
      items.forEach(function (it) {
        if (it !== except) it.classList.remove("open");
      });
    }
    items.forEach(function (item) {
      var btn = item.querySelector(".hs-tb-btn");
      if (!btn) return;
      btn.addEventListener("click", function (e) {
        e.stopPropagation();
        var willOpen = !item.classList.contains("open");
        closeAll(item);
        item.classList.toggle("open", willOpen);
      });
      var drop = item.querySelector(".hs-tb-drop");
      if (drop) drop.addEventListener("click", function (e) { e.stopPropagation(); });
    });
    document.addEventListener("click", function () { closeAll(null); });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeAll(null);
    });
  }

  /* ---------- 字体切换：localStorage 记忆 ---------- */
  function initFontSwitch() {
    var saved = null;
    try { saved = localStorage.getItem("hs-font"); } catch (e) {}
    if (saved) document.documentElement.setAttribute("data-font", saved);
    document.querySelectorAll("[data-hs-font]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var v = btn.getAttribute("data-hs-font") || "";
        if (v) document.documentElement.setAttribute("data-font", v);
        else document.documentElement.removeAttribute("data-font");
        try { localStorage.setItem("hs-font", v); } catch (e) {}
        document.querySelectorAll("[data-hs-font]").forEach(function (b) {
          b.classList.toggle("is-active", b === btn);
        });
      });
      if ((saved || "") === (btn.getAttribute("data-hs-font") || "")) btn.classList.add("is-active");
    });
  }

  /* ---------- 分享 ---------- */
  function initShare() {
    document.querySelectorAll("[data-hs-share]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var type = btn.getAttribute("data-hs-share");
        var url = encodeURIComponent(location.href);
        var title = encodeURIComponent(document.title);
        if (type === "copy") {
          var done = function () { toast("链接已复制"); };
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(location.href).then(done, function () { fallbackCopy(done); });
          } else fallbackCopy(done);
        } else if (type === "weibo") {
          window.open("https://service.weibo.com/share/share.php?url=" + url + "&title=" + title, "_blank", "width=600,height=500");
        } else if (type === "qzone") {
          window.open("https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?url=" + url + "&title=" + title, "_blank", "width=600,height=500");
        }
      });
    });
    function fallbackCopy(cb) {
      var ta = document.createElement("textarea");
      ta.value = location.href;
      ta.style.position = "fixed";
      ta.style.opacity = "0";
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand("copy"); cb(); } catch (e) {}
      document.body.removeChild(ta);
    }
  }

  /* ---------- 轻提示 ---------- */
  var toastTimer = null;
  function toast(msg) {
    var el = document.querySelector(".hs-toast");
    if (!el) {
      el = document.createElement("div");
      el.className = "hs-toast";
      document.body.appendChild(el);
    }
    el.textContent = msg;
    el.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.classList.remove("show"); }, 1800);
  }

  /* ---------- 3D 球形标签云（Fibonacci 球面投影 + rAF 旋转） ---------- */
  function initTag3d() {
    var box = document.getElementById("hsTag3d");
    if (!box) return;
    var tags = box.querySelectorAll("a");
    if (!tags.length) return;
    var radius = 0, running = true, angleX = 0, angleY = 0;
    var speedX = 0.0035, speedY = 0.0012;
    var mouseX = 0, mouseY = 0, hovering = false;
    var items = [];
    var n = tags.length;

    tags.forEach(function (tag, i) {
      /* Fibonacci 球面均匀分布 */
      var phi = Math.acos(1 - (2 * (i + 0.5)) / n);
      var theta = Math.PI * (1 + Math.sqrt(5)) * (i + 0.5);
      items.push({
        el: tag,
        x: Math.sin(phi) * Math.cos(theta),
        y: Math.sin(phi) * Math.sin(theta),
        z: Math.cos(phi)
      });
      tag.classList.add("hs-tag3d-item");
    });

    function resize() {
      radius = Math.min(box.clientWidth, box.clientHeight) / 2 - 14;
      if (radius < 40) radius = 40;
    }

    function frame() {
      if (!running) return;
      resize();
      var cx = box.clientWidth / 2, cy = box.clientHeight / 2;
      var vx = hovering ? mouseY * 0.00008 : speedX;
      var vy = hovering ? mouseX * 0.00008 : speedY;
      angleX += vx; angleY += vy;
      var sinX = Math.sin(angleX), cosX = Math.cos(angleX);
      var sinY = Math.sin(angleY), cosY = Math.cos(angleY);
      for (var i = 0; i < items.length; i++) {
        var it = items[i];
        /* 绕 X 轴 */
        var y1 = it.y * cosX - it.z * sinX;
        var z1 = it.z * cosX + it.y * sinX;
        /* 绕 Y 轴 */
        var x2 = it.x * cosY - z1 * sinY;
        var z2 = z1 * cosY + it.x * sinY;
        var scale = 2 / (2 + z2 * 1.2); /* 透视 */
        var alpha = Math.max(0.25, Math.min(1, (1 - z2) / 1.6 + 0.35));
        it.el.style.transform = "translate(-50%,-50%) translate(" + (cx + x2 * radius * scale) + "px," + (cy + y1 * radius * scale) + "px) scale(" + scale + ")";
        it.el.style.opacity = alpha;
        it.el.style.zIndex = Math.round((1 - z2) * 100);
      }
      requestAnimationFrame(frame);
    }

    box.addEventListener("mouseenter", function () { hovering = true; });
    box.addEventListener("mouseleave", function () { hovering = false; });
    box.addEventListener("mousemove", function (e) {
      var r = box.getBoundingClientRect();
      mouseX = e.clientX - r.left - r.width / 2;
      mouseY = e.clientY - r.top - r.height / 2;
    });
    /* 页面不可见时暂停，省电 */
    document.addEventListener("visibilitychange", function () {
      var was = running;
      running = !document.hidden;
      if (running && !was) requestAnimationFrame(frame);
    });
    resize();
    requestAnimationFrame(frame);
  }

  /* ---------- 音乐播放器：接管 Meting/APlayer 实例 ---------- */
  function initMusic() {
    var engine = document.querySelector(".hs-music-engine");
    var ui = document.querySelector(".hs-music");
    if (!engine || !ui) return;

    var cover = ui.querySelector(".hs-music-cover img");
    var name = ui.querySelector(".hs-music-name");
    var artist = ui.querySelector(".hs-music-artist");
    var btnPlay = ui.querySelector(".hs-music-play");
    var btnPrev = ui.querySelector(".hs-music-prev");
    var btnNext = ui.querySelector(".hs-music-next");
    var btnList = ui.querySelector(".hs-music-list-btn");
    var bar = ui.querySelector(".hs-music-progress i");

    var ap = null, tries = 0;
    var timer = setInterval(function () {
      tries++;
      if (window.aplayers && window.aplayers.length) {
        ap = window.aplayers[0];
        clearInterval(timer);
        bind();
      } else if (tries > 60) {
        clearInterval(timer); /* 10 秒还没加载好就放弃（接口失败等） */
        ui.classList.add("is-error");
      }
    }, 160);

    function bind() {
      function syncMeta() {
        if (!ap.list || !ap.list.audios || !ap.list.audios.length) return;
        var a = ap.list.audios[ap.list.index];
        if (!a) return;
        if (name) name.textContent = a.name || "未知曲目";
        if (artist) artist.textContent = a.artist || "";
        if (cover && a.pic) cover.src = a.pic;
      }
      function syncState() {
        var playing = !ap.audio.paused;
        ui.classList.toggle("playing", playing);
        if (btnPlay) btnPlay.setAttribute("aria-label", playing ? "暂停" : "播放");
      }
      syncMeta(); syncState();
      ap.on("play", function () { syncMeta(); syncState(); });
      ap.on("pause", syncState);
      ap.on("listswitch", function () { syncMeta(); });
      ap.on("timeupdate", function () {
        if (bar && ap.audio.duration) {
          bar.style.width = (ap.audio.currentTime / ap.audio.duration * 100) + "%";
        }
      });
      if (btnPlay) btnPlay.addEventListener("click", function () { ap.toggle(); });
      if (btnPrev) btnPrev.addEventListener("click", function () { ap.skipBack(); });
      if (btnNext) btnNext.addEventListener("click", function () { ap.skipForward(); });
    }

    if (btnList) btnList.addEventListener("click", function (e) {
      e.stopPropagation();
      engine.classList.toggle("show-list");
    });
    document.addEventListener("click", function () { engine.classList.remove("show-list"); });
  }

  /* ---------- 左栏底部：回到顶部 / 搜索 / 夜间模式 ---------- */
  function initMisc() {
    document.querySelectorAll("[data-hs-totop]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    });
    /* 左栏底部搜索：复用顶栏搜索按钮的打开逻辑 */
    document.querySelectorAll("[data-hs-search]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var s = document.getElementById("cosolarSearchBtn");
        if (s) s.click();
      });
    });
    /* 左栏底部夜间模式：复用顶栏切换按钮 */
    document.querySelectorAll("[data-hs-dark]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var t = document.getElementById("themeToggle");
        if (t) t.click();
      });
    });
    /* 移动端抽屉：沿用主题内置 JS（#menuToggle/#navBackdrop 切 body.nav-open），此处不重复绑定 */
  }

  ready(function () {
    initDropdowns();
    initFontSwitch();
    initShare();
    initTag3d();
    initMusic();
    initMisc();
  });
})();
