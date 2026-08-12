<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
/* 首页/通用侧边栏：模块顺序由主题设置 sidebar_modules 决定，渲染逻辑在 sidebar-modules.php
   注意：$this->need() 内部 require 的作用域是 need() 方法局部，普通局部变量传不进去，必须用 $GLOBALS 传递 */
$GLOBALS['cosolar_sidebar_modules'] = cosolar_module_list(cosolar_opt('sidebar_modules', "author\nannouncement\nhot\nbloginfo\nserverinfo\ntag3d\ncategories\nrecent_comments\nrecent\nlinks"));
$GLOBALS['cosolar_has_toc'] = false;
?>
<aside class="sidebar">
<?php $this->need('sidebar-modules.php'); ?>
</aside>
