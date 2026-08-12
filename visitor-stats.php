<?php
/**
 * 访客统计页面（数据来自 VisitorLoggerPro 插件，已适配本主题明暗双色）
 *
 * @package custom
 * Template Name: 访客统计
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

// 如果管理员尝试删除当前IP数据
if ($this->user->hasLogin() && $this->user->group == 'administrator' && isset($_POST['delete_ip_data'])) {
    // 获取真实IP，优先使用CDN转发的IP
    $ip_to_delete = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ?
        explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0] :
        (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');

    $response = ['success' => false, 'message' => '未知错误'];
    if (!empty($ip_to_delete)) {
        try {
            // 根据Typecho版本选择正确的方式获取Db实例
            if (class_exists('\\Typecho\\Db')) {
                $db = \Typecho\Db::get();
            } else if (class_exists('Typecho_Db')) {
                $db = Typecho_Db::get();
            } else {
                throw new Exception('无法获取数据库连接');
            }

            // 从访问日志表中删除该IP的所有记录
            $db->query($db->delete('table.visitor_log')->where('ip = ?', $ip_to_delete));
            $response = ['success' => true, 'message' => '已成功删除您当前IP（' . htmlspecialchars($ip_to_delete) . '）的所有访问记录！'];
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => '删除失败: ' . $e->getMessage()];
        }
    } else {
        $response = ['success' => false, 'message' => '无法获取当前IP地址'];
    }
    // 返回JSON响应
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// 处理IP过滤配置的保存
$serverFilteredIPs = [];
if ($this->user->hasLogin() && $this->user->group == 'administrator') {
    // 配置文件路径
    $configFile = __DIR__ . '/ip_filters.json';

    // 保存IP过滤配置
    if (isset($_POST['save_ip_filter'])) {
        // 获取真实IP，优先使用CDN转发的IP
        $currentIP = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ?
            explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0] :
            (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');

        $action = $_POST['action']; // 'exclude' 或 'include'

        // 读取现有配置
        $filters = [];
        if (file_exists($configFile)) {
            $filters = json_decode(file_get_contents($configFile), true) ?: [];
        }

        // 更新配置
        if ($action === 'exclude' && !in_array($currentIP, $filters)) {
            $filters[] = $currentIP;
        } else if ($action === 'include') {
            $filters = array_diff($filters, [$currentIP]);
        }

        // 保存配置
        file_put_contents($configFile, json_encode($filters));
    }

    // 读取当前配置
    if (file_exists($configFile)) {
        $serverFilteredIPs = json_decode(file_get_contents($configFile), true) ?: [];
    }
}

$this->need('header.php');
?>

<!-- 智能加载ECharts：优先CDN，失败时自动回退到本地 -->
<script>
// 添加超时机制的脚本加载函数
function loadScriptWithTimeout(src, timeout = 2000) {
    return new Promise((resolve, reject) => {
        const timer = setTimeout(() => {
            reject(new Error('Timeout'));
        }, timeout);

        const script = document.createElement('script');
        script.src = src;
        script.onload = () => {
            clearTimeout(timer);
            resolve();
        };
        script.onerror = () => {
            clearTimeout(timer);
            reject(new Error('Failed to load'));
        };
        document.head.appendChild(script);
    });
}

// 优化后的ECharts加载函数
function loadEChartsWithFallback() {
    return new Promise((resolve, reject) => {
        // 优先尝试CDN，2秒超时
        loadScriptWithTimeout('https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js', 2000)
        .then(() => {
            console.log('✅ ECharts CDN加载成功');
            resolve('cdn');
        })
        .catch(() => {
            console.warn('⚠️ ECharts CDN加载超时或失败，立即尝试本地文件');
            // CDN失败，立即加载本地文件
            const localScript = document.createElement('script');
            localScript.src = '<?php echo $this->options->pluginUrl; ?>/VisitorLoggerPro/js/echarts.min.js';
            localScript.onload = () => {
                console.log('✅ ECharts 本地文件加载成功');
                resolve('local');
            };
            localScript.onerror = () => {
                console.error('❌ ECharts 本地文件加载失败');
                reject('both_failed');
            };
            document.head.appendChild(localScript);
        });
    });
}

// 立即开始加载
loadEChartsWithFallback().then(result => {
    console.log('📊 ECharts加载完成:', result);
    window.echartsReady = true;
}).catch(error => {
    console.error('❌ ECharts加载完全失败:', error);
    window.echartsReady = false;
});
</script>

<!-- ===== Main Content ===== -->
<main class="site-main">
  <div class="container">

  <?php $vsShowSidebar = cosolar_flag('show_sidebar', true); ?>
  <div class="layout-grid<?php echo $vsShowSidebar ? '' : ' no-sidebar'; ?>">
    <div class="content-area">
      <article class="article-detail">
        <header class="article-detail-header">
          <h1 class="article-detail-title"><?php $this->title(); ?></h1>
        </header>

        <div class="visitor-stats-container">
            <!-- 日期筛选 -->
            <div class="vs-card date-filter-container">
                <span class="vs-filter-label">日期范围</span>
                <input type="date" id="startDate">
                <span class="vs-filter-sep">-</span>
                <input type="date" id="endDate">
                <button id="filterBtn" class="filter-btn">查询</button>
                <div class="vs-quick-btns">
                    <button id="resetBtn" class="date-btn">今天</button>
                    <button id="last7DaysBtn" class="date-btn">最近7天</button>
                    <button id="last30DaysBtn" class="date-btn">最近30天</button>
                    <button id="allTimeBtn" class="date-btn">全部</button>
                </div>
            </div>

            <!-- 数据概览 -->
            <div id="loadingStatus" class="filter-status">
                <span class="vs-stat-ico">📊</span>
                统计数据：共 <b id="totalVisits">0</b> 次访问，
                来自 <b id="totalCountries">0</b> 个国家/地区
                <span class="vs-stat-note">（已排除管理员登录设备IP）</span>
            </div>

            <!-- 调试信息（默认隐藏，Ctrl+Shift+D 开启） -->
            <div id="debugInfo" class="vs-debug" style="display:none;">
                <p><strong>图表加载状态：</strong> <span id="chartLoadStatus">未初始化</span></p>
                <p><strong>数据加载状态：</strong> <span id="dataLoadStatus">未加载</span></p>
                <p><strong>加载尝试次数：</strong> <span id="loadAttempts">0</span></p>
                <button id="toggleDebug" class="vs-mini-btn">隐藏调试信息</button>
                <button id="forceReload" class="vs-mini-btn primary">强制重新加载</button>
            </div>

            <!-- 管理员设备排除 -->
            <div class="vs-card self-exclude-container">
                <?php if ($this->user->hasLogin() && $this->user->group == 'administrator'): ?>
                    <div class="vs-exclude-row">
                        <span class="vs-exclude-tip">管理员选项：</span>
                        <button id="excludeSelfBtn" class="vs-mini-btn">将此设备从统计中排除</button>
                        <button id="includeSelfBtn" class="vs-mini-btn" style="display:none;">取消排除此设备</button>
                        <button type="button" id="deleteDataBtn" class="vs-mini-btn danger">删除本设备数据</button>
                    </div>
                    <p id="selfExcludeStatus" class="vs-exclude-status"></p>
                <?php else: ?>
                    <p class="vs-exclude-status"><i>管理员登录后可开启本设备排除或删除选项</i></p>
                <?php endif; ?>

                <form id="deleteIpForm" method="post" style="display:none;">
                    <input type="hidden" name="delete_ip_data" value="1">
                </form>
                <form id="ipFilterForm" method="post" style="display:none;">
                    <input type="hidden" name="save_ip_filter" value="1">
                    <input type="hidden" name="action" id="filterAction" value="">
                </form>
            </div>

            <!-- 标签页切换 -->
            <div class="stats-tabs">
                <button class="tab-btn active" data-tab="country">国家/地区统计</button>
                <button class="tab-btn" data-tab="province">省份统计（中国）</button>
            </div>

            <!-- 国家访问统计部分 -->
            <div id="countryTab" class="stats-tab-content active">
                <div class="stats-card">
                    <div class="stats-card-header">
                        <h3>访问国家/地区统计（Top 30）</h3>
                        <div class="header-controls">
                            <div class="view-toggle">
                                <button data-view="chart" data-target="country" class="active-view">环形图</button>
                                <button data-view="list" data-target="country">列表</button>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card-content">
                        <div id="countryChart" class="chart-view active"></div>
                        <div id="countryList" class="list-view">
                            <table class="stats-table">
                                <thead>
                                    <tr>
                                        <th>国家/地区</th>
                                        <th>访问次数</th>
                                        <th>占比</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 省份访问统计部分 -->
            <div id="provinceTab" class="stats-tab-content">
                <div class="stats-card">
                    <div class="stats-card-header">
                        <h3>省份访问统计（中国）</h3>
                        <div class="header-controls">
                            <div class="view-toggle">
                                <button data-view="chart" data-target="province" class="active-view">环形图</button>
                                <button data-view="list" data-target="province">列表</button>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card-content">
                        <div id="provinceChart" class="chart-view active"></div>
                        <div id="provinceList" class="list-view">
                            <table class="stats-table">
                                <thead>
                                    <tr>
                                        <th>省份/地区</th>
                                        <th>访问次数</th>
                                        <th>占比</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="errorStatus" class="vs-error" style="display:none;">
                <p>加载数据时出现问题，请刷新页面重试或联系管理员。</p>
            </div>

            <!-- 隐私声明 -->
            <div class="vs-privacy">
                <p><strong>隐私声明：</strong>本页面展示的访问统计数据已进行匿名化处理，不会显示具体 IP 地址。所有 IP 地址信息仅用于统计目的，不会用于识别个人身份。</p>
            </div>
        </div>
      </article>

      <?php if ($this->allow('comment')): ?>
      <div style="margin-top: 24px">
        <?php $this->need('comments.php'); ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($vsShowSidebar): ?>
    <!-- ===== Sidebar ===== -->
    <?php $this->need('sidebar.php'); ?>
    <?php endif; ?>
  </div>

  </div>
</main>

<style>
.visitor-stats-container { margin-top: 4px; font-size: 14px; }

/* 通用卡片 */
.vs-card {
    background: var(--color-card);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    padding: 14px 16px;
    margin-bottom: 16px;
}

/* 日期筛选 */
.date-filter-container { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
.vs-filter-label { color: var(--color-text-secondary); font-size: 13px; font-weight: 600; }
.vs-filter-sep { color: var(--color-text-muted); }
.date-filter-container input[type="date"] {
    background: var(--color-bg);
    border: 1px solid var(--color-border);
    color: var(--color-text);
    border-radius: var(--radius-md);
    padding: 6px 10px;
    font-size: 13px;
    outline: none;
}
.date-filter-container input[type="date"]:focus { border-color: var(--color-primary); }
.filter-btn {
    background: var(--color-primary);
    color: #fff;
    border: none;
    border-radius: var(--radius-md);
    padding: 7px 18px;
    font-size: 13px;
    cursor: pointer;
    transition: background .2s;
}
.filter-btn:hover { background: var(--color-primary-hover); }
.vs-quick-btns { display: flex; flex-wrap: wrap; gap: 8px; }
.date-btn {
    background: var(--color-bg);
    border: 1px solid var(--color-border);
    color: var(--color-text-secondary);
    border-radius: var(--radius-md);
    padding: 6px 12px;
    font-size: 13px;
    cursor: pointer;
    transition: all .2s;
}
.date-btn:hover { border-color: var(--color-primary); color: var(--color-primary); }
.date-btn.active { background: var(--color-primary); border-color: var(--color-primary); color: #fff; }

/* 数据概览 */
.filter-status {
    display: none;
    color: var(--color-text-secondary);
    font-size: 13px;
    padding: 12px 14px;
    background: var(--color-card);
    border: 1px dashed var(--color-border);
    border-radius: var(--radius-md);
    margin-bottom: 16px;
}
.filter-status b { color: var(--color-primary); font-size: 16px; margin: 0 2px; }
.vs-stat-ico { margin-right: 4px; }
.vs-stat-note { color: var(--color-text-muted); font-size: 12px; margin-left: 4px; }

/* 调试面板 */
.vs-debug {
    margin-bottom: 16px;
    padding: 10px 14px;
    background: var(--color-card);
    border: 1px dashed var(--color-border);
    border-radius: var(--radius-md);
    color: var(--color-text-muted);
    font-size: 12px;
}
.vs-debug p { margin: 2px 0; }

/* 小按钮 */
.vs-mini-btn {
    margin: 4px 6px 0 0;
    padding: 3px 10px;
    font-size: 12px;
    background: var(--color-bg);
    color: var(--color-text-secondary);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all .2s;
}
.vs-mini-btn:hover { border-color: var(--color-primary); color: var(--color-primary); }
.vs-mini-btn.primary { background: var(--color-primary); border-color: var(--color-primary); color: #fff; }
.vs-mini-btn.danger { background: #f56c6c; border-color: #f56c6c; color: #fff; }
.vs-mini-btn.danger:hover { background: #e05555; color: #fff; }

/* 管理员排除 */
.self-exclude-container { font-size: 13px; color: var(--color-text-secondary); }
.vs-exclude-row { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
.vs-exclude-tip { font-weight: 600; }
.vs-exclude-status { margin: 6px 0 0; font-size: 12px; color: var(--color-text-muted); }

/* 标签页 */
.stats-tabs {
    display: flex;
    gap: 4px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--color-border);
}
.tab-btn {
    background: none;
    border: none;
    color: var(--color-text-secondary);
    padding: 9px 16px;
    font-size: 14px;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    transition: color .2s;
}
.tab-btn:hover { color: var(--color-primary); }
.tab-btn.active { color: var(--color-primary); border-bottom-color: var(--color-primary); font-weight: 600; }
.stats-tab-content { display: none; }
.stats-tab-content.active { display: block; }

/* 统计卡片 */
.stats-card {
    background: var(--color-card);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    margin-bottom: 16px;
}
.stats-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    border-bottom: 1px solid var(--color-border-light);
}
.stats-card-header h3 { margin: 0; font-size: 15px; color: var(--color-text); }
.view-toggle {
    display: flex;
    background: var(--color-bg);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-full);
    padding: 2px;
}
.view-toggle button {
    background: none;
    border: none;
    color: var(--color-text-secondary);
    padding: 4px 14px;
    font-size: 12px;
    border-radius: var(--radius-full);
    cursor: pointer;
    transition: all .2s;
}
.view-toggle button.active-view { background: var(--color-primary); color: #fff; }
.stats-card-content { padding: 10px 16px 16px; }
.chart-view { display: none; width: 100%; height: 420px; }
.chart-view.active { display: block; }
.list-view { display: none; }
.list-view.active { display: block; }

/* 数据表格 */
.stats-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.stats-table th {
    text-align: left;
    color: var(--color-text-muted);
    font-weight: 500;
    padding: 10px 12px;
    border-bottom: 1px solid var(--color-border);
}
.stats-table td {
    padding: 9px 12px;
    border-bottom: 1px solid var(--color-border-light);
    color: var(--color-text);
}
.stats-table tbody tr:last-child td { border-bottom: none; }
.stats-table tbody tr:hover { background: var(--color-card-hover); }
.text-center { text-align: center; }

/* 错误提示 */
.vs-error {
    color: #f56c6c;
    padding: 12px 14px;
    margin-bottom: 16px;
    background: var(--color-card);
    border: 1px solid #f56c6c55;
    border-radius: var(--radius-md);
    text-align: center;
}

/* 隐私声明 */
.vs-privacy {
    padding: 12px 14px;
    background: var(--color-card);
    border: 1px solid var(--color-border-light);
    border-radius: var(--radius-md);
    font-size: 12px;
    color: var(--color-text-muted);
}
.vs-privacy p { margin: 0; }

@media (max-width: 768px) {
    .stats-card-header { flex-direction: column; align-items: flex-start; }
    .chart-view { height: 340px; }
    .date-filter-container { gap: 8px; }
}
</style>

<script>
    // 全局变量定义
    var globalStatsData = null;
    var countryChart = null;
    var provinceChart = null;
    var dataLoadAttempts = 0;
    var maxLoadAttempts = 2;

    var serverFilteredIPs = <?php echo json_encode($serverFilteredIPs); ?>;

    // 主题暗色判断（跟随站点 data-theme）
    function isDarkMode() {
        return document.documentElement.getAttribute('data-theme') === 'dark';
    }

    // 跟随主题的加载动画配置
    function vlpLoadingOption() {
        return {
            text: '正在加载数据...',
            color: '#3685fe',
            textColor: isDarkMode() ? '#ddd' : '#333',
            maskColor: isDarkMode() ? 'rgba(0, 0, 0, 0.45)' : 'rgba(255, 255, 255, 0.8)',
            fontSize: 14
        };
    }

    // 图表样式配置
    var chartStyles = {
        ring: {
            radius: ['30%', '60%'],
            roseType: false,
            itemStyle: {
                borderRadius: 4
            }
        }
    };

    // 页面加载完成后立即执行
    window.addEventListener('load', function() {
        initDebugPanel();

        if (typeof echarts === 'undefined') {
            if (window.echartsReady === false) {
                console.error("ECharts加载失败，无法初始化图表");
            } else {
                var checkInterval = setInterval(function() {
                    if (typeof echarts !== 'undefined') {
                        clearInterval(checkInterval);
                        setTimeout(function() {
                            initializeEverything();
                        }, 200);
                    } else if (window.echartsReady === false) {
                        clearInterval(checkInterval);
                        console.error("ECharts最终加载失败");
                    }
                }, 100);
            }
        } else {
            initializeEverything();
        }

        // 添加窗口大小变化监听
        window.addEventListener('resize', handleResize);
        window.addEventListener('orientationchange', handleOrientationChange);

        // 监听站点明暗主题切换，实时重绘图表
        var themeObserver = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'data-theme' && globalStatsData) {
                    updateChartStyle('ring');
                    if (globalStatsData.provinces && globalStatsData.provinces.length > 0) {
                        updateProvinceChart('ring');
                    }
                }
            });
        });
        themeObserver.observe(document.documentElement, { attributes: true });
    });

    // 初始化调试面板
    function initDebugPanel() {
        const debugPanel = document.getElementById('debugInfo');
        const toggleBtn = document.getElementById('toggleDebug');
        const forceReloadBtn = document.getElementById('forceReload');
        if (!debugPanel || !toggleBtn || !forceReloadBtn) return;

        const showDebug = localStorage.getItem('visitorStats_showDebug') === 'true';
        debugPanel.style.display = showDebug ? 'block' : 'none';
        toggleBtn.textContent = showDebug ? '隐藏调试信息' : '显示调试信息';

        toggleBtn.addEventListener('click', function() {
            const isVisible = debugPanel.style.display === 'block';
            debugPanel.style.display = isVisible ? 'none' : 'block';
            toggleBtn.textContent = isVisible ? '显示调试信息' : '隐藏调试信息';
            localStorage.setItem('visitorStats_showDebug', !isVisible);
        });

        forceReloadBtn.addEventListener('click', function() {
            updateDebugInfo('数据加载状态', '强制重新加载中...');
            dataLoadAttempts = 0;

            const today = new Date();
            const last7 = new Date();
            last7.setDate(today.getDate() - 6);

            loadDataWithRetry(formatDate(last7) + " 00:00:00", formatDate(today) + " 23:59:59");
        });

        // 按下Ctrl+Shift+D显示调试面板
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.shiftKey && e.key === 'D') {
                debugPanel.style.display = 'block';
                toggleBtn.textContent = '隐藏调试信息';
                localStorage.setItem('visitorStats_showDebug', true);
            }
        });
    }

    // 更新调试信息
    function updateDebugInfo(field, value) {
        switch (field) {
            case '图表加载状态':
                document.getElementById('chartLoadStatus').textContent = value;
                break;
            case '数据加载状态':
                document.getElementById('dataLoadStatus').textContent = value;
                break;
            case '加载尝试次数':
                document.getElementById('loadAttempts').textContent = value;
                break;
        }
    }

    // 集中初始化所有内容
    function initializeEverything() {
        try {
            updateDebugInfo('图表加载状态', '初始化中...');

            if (countryChart) {
                countryChart.dispose();
                countryChart = null;
            }
            if (provinceChart) {
                provinceChart.dispose();
                provinceChart = null;
            }

            removeEventListeners();

            initChart();
            initDateFilter();
            initChartStyleToggle();
            initViewToggle();
            initTabToggle();
            initSelfExclude();

            // 首次加载默认选择最近7天的数据
            const today = new Date();
            const last7 = new Date();
            last7.setDate(today.getDate() - 6);

            document.getElementById('startDate').value = formatDate(last7);
            document.getElementById('endDate').value = formatDate(today);

            document.querySelectorAll('.date-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('last7DaysBtn').classList.add('active');

            updateDebugInfo('图表加载状态', '已初始化');
            updateDebugInfo('数据加载状态', '开始加载数据...');
            loadDataWithRetry(formatDate(last7) + " 00:00:00", formatDate(today) + " 23:59:59");
        } catch (e) {
            console.error('初始化过程出错:', e);
            updateDebugInfo('图表加载状态', '初始化失败: ' + e.message);
        }
    }

    // 移除事件监听器，防止重复绑定
    function removeEventListeners() {
        window.removeEventListener('resize', handleResize);
        window.removeEventListener('orientationchange', handleOrientationChange);

        ['filterBtn', 'resetBtn', 'last7DaysBtn', 'last30DaysBtn', 'allTimeBtn',
         'excludeSelfBtn', 'includeSelfBtn', 'deleteDataBtn', 'toggleDebug', 'forceReload'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.replaceWith(el.cloneNode(true));
        });

        document.querySelectorAll('.view-toggle button, .chart-style-toggle button, .tab-btn').forEach(function(button) {
            button.replaceWith(button.cloneNode(true));
        });
    }

    // 处理窗口大小变化
    function handleResize() {
        if (countryChart) countryChart.resize();
        if (provinceChart) provinceChart.resize();
    }

    // 处理屏幕旋转事件（移动设备）
    function handleOrientationChange() {
        setTimeout(function() {
            if (countryChart) countryChart.resize();
            if (provinceChart) provinceChart.resize();
        }, 300);
    }

    // 带重试的数据加载函数
    function loadDataWithRetry(startDate, endDate) {
        dataLoadAttempts++;
        updateDebugInfo('加载尝试次数', dataLoadAttempts);
        updateDebugInfo('数据加载状态', '正在尝试第' + dataLoadAttempts + '次加载...');

        fetchStatsData(startDate, endDate)
            .then(data => {
                updateDebugInfo('数据加载状态', data ? '加载成功' : '数据为空');

                if ((!data || !data.countries || data.countries.length === 0) && dataLoadAttempts < maxLoadAttempts) {
                    setTimeout(() => {
                        loadDataWithRetry(startDate, endDate);
                    }, 1000);
                } else {
                    dataLoadAttempts = 0;

                    if (!data || !data.countries || data.countries.length === 0) {
                        showRetryError('无法加载统计数据，请检查网络连接或刷新页面重试。');
                    }
                }
            })
            .catch(error => {
                console.error("数据加载失败:", error);
                updateDebugInfo('数据加载状态', '加载失败: ' + error.message);

                if (dataLoadAttempts < maxLoadAttempts) {
                    setTimeout(() => {
                        loadDataWithRetry(startDate, endDate);
                    }, 1500 * dataLoadAttempts);
                } else {
                    dataLoadAttempts = 0;
                    showRetryError('加载数据时出现问题，请检查网络连接或点击重试。');
                }
            });
    }

    // 显示带重试按钮的错误
    function showRetryError(msg) {
        const errorStatus = document.getElementById('errorStatus');
        if (!errorStatus) return;
        errorStatus.style.display = 'block';
        errorStatus.innerHTML = '<p>' + msg + '<button id="manualRetry" class="vs-mini-btn primary" style="margin-left:10px;">重试</button></p>';

        const manualRetryBtn = document.getElementById('manualRetry');
        if (manualRetryBtn) {
            manualRetryBtn.addEventListener('click', function() {
                errorStatus.style.display = 'none';
                const today = new Date();
                const last7 = new Date();
                last7.setDate(today.getDate() - 6);
                loadDataWithRetry(formatDate(last7) + " 00:00:00", formatDate(today) + " 23:59:59");
            });
        }
    }

    // 初始化图表
    function initChart() {
        const countryChartElem = document.getElementById('countryChart');
        const provinceChartElem = document.getElementById('provinceChart');

        if (!countryChartElem || !provinceChartElem) {
            updateDebugInfo('图表加载状态', '找不到图表容器元素');
            return;
        }

        try {
            const initOptions = {
                renderer: 'canvas',
                devicePixelRatio: window.devicePixelRatio
            };

            countryChart = echarts.init(countryChartElem, null, initOptions);
            provinceChart = echarts.init(provinceChartElem, null, initOptions);
            updateDebugInfo('图表加载状态', '图表实例创建成功');

            countryChart.showLoading(vlpLoadingOption());
            provinceChart.showLoading(vlpLoadingOption());
        } catch (e) {
            console.error('图表初始化错误:', e);
            updateDebugInfo('图表加载状态', '初始化错误: ' + e.message);

            const errorStatus = document.getElementById('errorStatus');
            if (errorStatus) {
                errorStatus.style.display = 'block';
                errorStatus.innerHTML = '<p>图表初始化失败，请刷新页面重试。</p>';
            }
        }
    }

    // 初始化图表样式切换
    function initChartStyleToggle() {
        document.querySelectorAll('.chart-style-toggle button').forEach(button => {
            button.addEventListener('click', function() {
                const style = this.dataset.style;

                const container = this.closest('.stats-card');
                const styleButtons = container.querySelectorAll('.chart-style-toggle button');
                styleButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const chartView = container.querySelector('.chart-view');
                const listView = container.querySelector('.list-view');

                listView.classList.remove('active');
                chartView.classList.add('active');

                if (countryChart && globalStatsData) {
                    updateChartStyle(style);
                    setTimeout(() => {
                        countryChart.resize();
                    }, 100);
                }
            });
        });
    }

    // 初始化视图切换器
    function initViewToggle() {
        document.querySelectorAll('.view-toggle button').forEach(button => {
            button.addEventListener('click', function() {
                const target = this.dataset.target;
                const view = this.dataset.view;

                const container = this.closest('.stats-card');
                const chartView = container.querySelector('.chart-view');
                const listView = container.querySelector('.list-view');

                container.querySelectorAll('.view-toggle button').forEach(btn => btn.classList.remove('active-view'));
                this.classList.add('active-view');

                if (view === 'list') {
                    chartView.classList.remove('active');
                    listView.classList.add('active');

                    if (target === 'country' && globalStatsData && globalStatsData.countries) {
                        updateList('countryList', globalStatsData.countries);
                    } else if (target === 'province' && globalStatsData && globalStatsData.provinces) {
                        updateList('provinceList', globalStatsData.provinces);
                    }
                } else {
                    listView.classList.remove('active');
                    chartView.classList.add('active');

                    if (target === 'country' && countryChart) {
                        countryChart.resize();
                    } else if (target === 'province' && provinceChart) {
                        provinceChart.resize();
                    }
                }
            });
        });
    }

    // 初始化日期筛选功能
    function initDateFilter() {
        const dateButtons = document.querySelectorAll('.date-btn');
        const filterBtn = document.getElementById('filterBtn');
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');

        const setActiveButton = (activeBtn) => {
            dateButtons.forEach(btn => btn.classList.remove('active'));
            if (activeBtn) {
                activeBtn.classList.add('active');
            }
        };

        if (filterBtn) {
            filterBtn.addEventListener('click', function() {
                const startDate = startDateInput.value ? startDateInput.value + " 00:00:00" : null;
                const endDate = endDateInput.value ? endDateInput.value + " 23:59:59" : null;
                if (startDate && endDate) {
                    setActiveButton(null);
                    fetchStatsData(startDate, endDate);
                }
            });
        }

        const resetBtn = document.getElementById('resetBtn');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                const today = new Date();
                startDateInput.value = formatDate(today);
                endDateInput.value = formatDate(today);
                setActiveButton(this);
                fetchStatsData(formatDate(today) + " 00:00:00", formatDate(today) + " 23:59:59");
            });
        }

        const last7DaysBtn = document.getElementById('last7DaysBtn');
        if (last7DaysBtn) {
            last7DaysBtn.addEventListener('click', function() {
                const today = new Date();
                const last7 = new Date();
                last7.setDate(today.getDate() - 6);
                startDateInput.value = formatDate(last7);
                endDateInput.value = formatDate(today);
                setActiveButton(this);
                fetchStatsData(formatDate(last7) + " 00:00:00", formatDate(today) + " 23:59:59");
            });
        }

        const last30DaysBtn = document.getElementById('last30DaysBtn');
        if (last30DaysBtn) {
            last30DaysBtn.addEventListener('click', function() {
                const today = new Date();
                const last30 = new Date();
                last30.setDate(today.getDate() - 29);
                startDateInput.value = formatDate(last30);
                endDateInput.value = formatDate(today);
                setActiveButton(this);
                fetchStatsData(formatDate(last30) + " 00:00:00", formatDate(today) + " 23:59:59");
            });
        }

        const allTimeBtn = document.getElementById('allTimeBtn');
        if (allTimeBtn) {
            allTimeBtn.addEventListener('click', function() {
                const today = new Date();
                const allTimeStart = new Date('2020-01-01');
                startDateInput.value = formatDate(allTimeStart);
                endDateInput.value = formatDate(today);
                setActiveButton(this);
                fetchStatsData(formatDate(allTimeStart) + " 00:00:00", formatDate(today) + " 23:59:59");
            });
        }
    }

    // 格式化日期为YYYY-MM-DD
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // 更新筛选状态显示
    function updateFilterStatus(totalVisits, countriesCount) {
        const loadingStatus = document.getElementById('loadingStatus');
        if (loadingStatus) {
            document.getElementById('totalVisits').textContent = totalVisits || 0;
            document.getElementById('totalCountries').textContent = countriesCount || 0;
            loadingStatus.style.display = 'block';
        }
    }

    // 获取统计数据
    function fetchStatsData(startDate, endDate) {
        if (!startDate || !endDate) {
            const today = new Date();
            const defaultStartDate = new Date();
            defaultStartDate.setDate(today.getDate() - 6);
            startDate = formatDate(defaultStartDate) + " 00:00:00";
            endDate = formatDate(today) + " 23:59:59";
        }

        try {
            if (countryChart) countryChart.showLoading(vlpLoadingOption());
            if (provinceChart) provinceChart.showLoading(vlpLoadingOption());

            let baseUrl = window.location.protocol + '//' + window.location.host;
            let apiUrl = '<?php echo $this->options->pluginUrl; ?>/VisitorLoggerPro/getVisitStatistic.php';

            if (apiUrl.indexOf('http') !== 0) {
                apiUrl = baseUrl + apiUrl;
            }

            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.timeout = 30000;
                xhr.open('POST', apiUrl, true);
                xhr.setRequestHeader('Content-Type', 'application/json');
                xhr.setRequestHeader('Cache-Control', 'no-cache');
                xhr.setRequestHeader('Pragma', 'no-cache');

                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            resolve(JSON.parse(xhr.responseText));
                        } catch (e) {
                            reject(new Error("解析数据失败: " + e.message));
                        }
                    } else {
                        reject(new Error("服务器错误: " + xhr.status));
                    }
                };
                xhr.onerror = function() {
                    reject(new Error("网络请求失败"));
                };
                xhr.ontimeout = function() {
                    reject(new Error("请求超时，请检查网络连接"));
                };

                xhr.send(JSON.stringify({ startDate, endDate }));
            })
            .then(data => {
                if (data && data.error) {
                    throw new Error(data.error);
                }

                const transformedData = {
                    countries: Object.entries(data.countryData || {}).map(([name, value]) => ({
                        country: name,
                        count: value,
                        ips: []
                    })),
                    provinces: Object.entries(data.provinceData || {}).map(([name, value]) => ({
                        province: name,
                        count: value
                    })),
                    totalVisits: data.totalVisits || 0,
                    totalCountries: data.totalCountries || 0
                };

                globalStatsData = {
                    countries: transformedData.countries,
                    provinces: transformedData.provinces,
                    totalVisits: transformedData.totalVisits,
                    totalCountries: transformedData.totalCountries
                };

                updateStatsDisplay();
                updateFilterStatus(globalStatsData.totalVisits, globalStatsData.totalCountries);

                return globalStatsData;
            })
            .catch(error => {
                console.error('获取数据错误:', error);
                const errorStatus = document.getElementById('errorStatus');
                if (errorStatus) {
                    errorStatus.style.display = 'block';
                    errorStatus.innerHTML = '<p>获取数据失败，请检查网络连接或刷新页面重试。</p>';
                }
                if (countryChart) countryChart.hideLoading();
                if (provinceChart) provinceChart.hideLoading();
                throw error;
            });
        } catch (e) {
            console.error('获取数据函数执行出错:', e);
            if (countryChart) countryChart.hideLoading();
            if (provinceChart) provinceChart.hideLoading();
            return Promise.reject(e);
        }
    }

    // 更新统计显示
    function updateStatsDisplay() {
        if (!countryChart || !globalStatsData) return;

        const errorStatus = document.getElementById('errorStatus');
        if (errorStatus) errorStatus.style.display = 'none';

        countryChart.hideLoading();
        if (provinceChart) provinceChart.hideLoading();

        try {
            const activeStyleElem = document.querySelector('.chart-style-toggle button.active');
            const activeStyle = activeStyleElem ? activeStyleElem.dataset.style : 'ring';
            updateChartStyle(activeStyle);
        } catch (e) {
            updateChartStyle('ring');
        }

        updateList('countryList', globalStatsData.countries);

        if (globalStatsData.provinces && globalStatsData.provinces.length > 0) {
            updateList('provinceList', globalStatsData.provinces);
            if (provinceChart) {
                updateProvinceChart('ring');
            }
        }
    }

    // 高级配色方案
    var premiumColors = [
        '#50c48f', '#26ccd8', '#3685fe', '#9977ef', '#f5616f',
        '#f7b13f', '#f9e264', '#f47a75', '#009db2', '#024b51',
        '#0780cf', '#765005', '#a5673f', '#6435c9', '#e03997',
        '#00b5ad', '#2185d0', '#21ba45', '#db2828', '#fbbd08',
        '#f2711c', '#b5cc18', '#a333c8', '#767676', '#1b1c1d'
    ];

    // 构建环形图配置
    function buildPieOption(seriesName, data, colors) {
        const isDark = isDarkMode();
        const textColor = isDark ? '#ccc' : '#58666e';
        const labelColor = isDark ? '#ddd' : '#333';
        const isMobile = window.innerWidth <= 768;

        return {
            backgroundColor: 'transparent',
            tooltip: {
                trigger: 'item',
                formatter: '{a} <br/>{b}: {c} ({d}%)',
                confine: true
            },
            legend: {
                type: 'scroll',
                orient: isMobile ? 'horizontal' : 'vertical',
                right: isMobile ? 'auto' : 10,
                top: isMobile ? 0 : 'middle',
                left: isMobile ? 0 : 'auto',
                textStyle: { color: textColor },
                formatter: function(name) {
                    return name.length > 12 ? name.substring(0, 12) + '...' : name;
                },
                pageButtonItemGap: 5,
                pageButtonGap: 5,
                pageButtonPosition: 'end',
                pageFormatter: '{current}/{total}',
                pageIconColor: textColor,
                pageIconInactiveColor: isDark ? '#555' : '#ccc',
                pageIconSize: 12,
                pageTextStyle: { color: textColor },
                show: !isMobile
            },
            series: [{
                name: seriesName,
                type: 'pie',
                radius: isMobile ? ['22%', '42%'] : ['30%', '62%'],
                center: isMobile ? ['50%', '46%'] : ['38%', '50%'],
                roseType: false,
                avoidLabelOverlap: true,
                itemStyle: {
                    borderRadius: 4,
                    borderColor: isDark ? '#2a2a2a' : '#fff'
                },
                label: {
                    show: true,
                    position: 'outside',
                    formatter: '{b}: {c}',
                    color: labelColor,
                    fontSize: isMobile ? 10 : 12,
                    lineHeight: isMobile ? 12 : 14
                },
                labelLine: {
                    length: 10,
                    length2: 10,
                    smooth: true
                },
                emphasis: {
                    focus: 'series',
                    scale: true,
                    scaleSize: 10,
                    label: {
                        show: true,
                        fontSize: isMobile ? 12 : 14,
                        fontWeight: 'bold',
                        color: '#fff',
                        backgroundColor: 'rgba(28,101,215,0.7)',
                        padding: [4, 8],
                        borderRadius: 4
                    },
                    itemStyle: {
                        shadowBlur: 20,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                },
                data: data,
                color: colors
            }]
        };
    }

    // 更新国家图表
    function updateChartStyle(style) {
        if (!countryChart || !globalStatsData) return;

        const countryData = (globalStatsData.countries || []).map(item => ({
            name: item.country || '未知',
            value: parseInt(item.count) || 0
        }));

        const seriesData = countryData.length > 0 ? countryData : [{ name: '暂无数据', value: 1 }];

        countryChart.setOption(buildPieOption('访问次数', seriesData, premiumColors));

        setTimeout(() => {
            countryChart.resize();
        }, 50);
    }

    // 更新省份图表
    function updateProvinceChart(style) {
        if (!provinceChart || !globalStatsData || !globalStatsData.provinces) return;

        const provinceData = (globalStatsData.provinces || []).map(item => ({
            name: item.province || '未知',
            value: parseInt(item.count) || 0
        }));

        const seriesData = provinceData.length > 0 ? provinceData : [{ name: '暂无数据', value: 1 }];

        const provinceColors = premiumColors.slice(1).concat(premiumColors[0]);
        provinceChart.setOption(buildPieOption('省份访问次数', seriesData, provinceColors));

        setTimeout(() => {
            provinceChart.resize();
        }, 50);
    }

    // 更新列表视图
    function updateList(elementId, data) {
        const tbody = document.querySelector('#' + elementId + ' tbody');
        if (!tbody) return;

        if (!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center">暂无数据</td></tr>';
            return;
        }

        const total = data.reduce((sum, item) => sum + parseInt(item.count || 0), 0);

        data.sort((a, b) => parseInt(b.count || 0) - parseInt(a.count || 0));

        tbody.innerHTML = data.map((item, index) => {
            const country = item.country || item.province || '未知';
            const count = item.count || 0;
            const percentage = total > 0 ? ((parseInt(count) / total) * 100).toFixed(2) : '0.00';

            return `
            <tr>
                <td>${country}</td>
                <td>${count}</td>
                <td>${percentage}%</td>
            </tr>
            `;
        }).join('');
    }

    // 初始化设备排除功能
    function initSelfExclude() {
        const excludeSelfBtn = document.getElementById('excludeSelfBtn');
        const includeSelfBtn = document.getElementById('includeSelfBtn');
        const deleteDataBtn = document.getElementById('deleteDataBtn');
        const statusElem = document.getElementById('selfExcludeStatus');

        if (!excludeSelfBtn || !includeSelfBtn || !statusElem) {
            return;
        }

        const currentIP = '<?php echo isset($_SERVER["HTTP_X_FORWARDED_FOR"]) ?
            explode(",", $_SERVER["HTTP_X_FORWARDED_FOR"])[0] :
            (isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : ""); ?>';

        const isExcluded = localStorage.getItem('visitorStats_selfExcluded') === 'true' ||
            (serverFilteredIPs && serverFilteredIPs.indexOf(currentIP) !== -1);

        if (serverFilteredIPs && serverFilteredIPs.indexOf(currentIP) !== -1) {
            localStorage.setItem('visitorStats_selfExcluded', 'true');
            document.cookie = "visitorStats_selfExcluded=true; path=/; max-age=31536000; SameSite=Lax";
        }

        if (isExcluded) {
            excludeSelfBtn.style.display = 'none';
            includeSelfBtn.style.display = 'inline-block';
            statusElem.textContent = '当前设备已从统计中排除。您的访问记录不会影响统计结果。';
        } else {
            excludeSelfBtn.style.display = 'inline-block';
            includeSelfBtn.style.display = 'none';
            statusElem.textContent = '当前设备的访问记录会被计入统计。';
        }

        excludeSelfBtn.addEventListener('click', function() {
            localStorage.setItem('visitorStats_selfExcluded', 'true');
            document.cookie = "visitorStats_selfExcluded=true; path=/; max-age=31536000; SameSite=Lax";

            excludeSelfBtn.style.display = 'none';
            includeSelfBtn.style.display = 'inline-block';
            statusElem.textContent = '当前设备已从统计中排除。您的访问记录不会影响统计结果。';

            document.getElementById('filterAction').value = 'exclude';

            const formData = new FormData(document.getElementById('ipFilterForm'));
            const xhr = new XMLHttpRequest();
            xhr.open('POST', window.location.href, true);
            xhr.onload = function() {
                setTimeout(() => { fetchStatsData(); }, 500);
            };
            xhr.onerror = function() {
                alert('设置保存失败，请重试');
            };
            xhr.send(formData);

            return false;
        });

        includeSelfBtn.addEventListener('click', function() {
            localStorage.removeItem('visitorStats_selfExcluded');
            document.cookie = "visitorStats_selfExcluded=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT; SameSite=Lax";

            excludeSelfBtn.style.display = 'inline-block';
            includeSelfBtn.style.display = 'none';
            statusElem.textContent = '当前设备的访问记录会被计入统计。';

            document.getElementById('filterAction').value = 'include';

            const formData = new FormData(document.getElementById('ipFilterForm'));
            const xhr = new XMLHttpRequest();
            xhr.open('POST', window.location.href, true);
            xhr.onload = function() {
                setTimeout(() => { fetchStatsData(); }, 500);
            };
            xhr.onerror = function() {
                alert('设置保存失败，请重试');
            };
            xhr.send(formData);

            return false;
        });

        if (deleteDataBtn) {
            deleteDataBtn.addEventListener('click', function(e) {
                e.preventDefault();

                if (confirm('确定要删除当前IP的所有访问记录吗？此操作不可撤销！')) {
                    const form = document.getElementById('deleteIpForm');
                    const formData = new FormData(form);

                    fetch(window.location.href, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);
                                document.getElementById('resetBtn').click();
                            } else {
                                alert('删除失败: ' + data.message);
                            }
                        })
                        .catch(error => {
                            alert('删除请求失败，请检查网络或联系管理员。');
                            console.error('删除数据失败:', error);
                        });
                }
            });
        }
    }

    // 初始化标签页切换
    function initTabToggle() {
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                const tabId = this.dataset.tab;

                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                document.querySelectorAll('.stats-tab-content').forEach(content => content.classList.remove('active'));
                document.getElementById(tabId + 'Tab').classList.add('active');

                setTimeout(() => {
                    if (tabId === 'country' && countryChart) {
                        countryChart.resize();
                    } else if (tabId === 'province' && provinceChart) {
                        provinceChart.resize();
                    }
                }, 10);
            });
        });
    }
</script>

<?php $this->need('footer.php'); ?>
