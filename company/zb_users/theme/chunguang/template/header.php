<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$name} - {$title}</title>
    <meta name="keywords" content="春光食品,椰子糖,海南特产,椰汁,休闲食品,椰子王国">
    <meta name="description" content="海南春光食品有限公司，中国椰味休闲食品知名品牌。创立于1996年，专业从事椰子系列、热带水果系列等健康食品的研发、生产与销售。">
    <link rel="shortcut icon" href="{$host}zb_users/theme/{$theme}/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/style/style.css">
</head>
<body>

{php}
$__cid         = isset($_GET['cate']) ? (int)$_GET['cate'] : 0;
$__isProduct   = in_array($__cid, [2,3,4,5,6]);
$__isNews      = in_array($__cid, [7,8,9,10]);
/* 首页判断：不依赖 $type，完全基于 URL 参数
   只有当 URL 中不含任何分类/文章/作者/日期/标签参数时才是首页 */
$__isHome      = !isset($_GET['cate']) && !isset($_GET['id'])
              && !isset($_GET['auth']) && !isset($_GET['date']) && !isset($_GET['tags']);
$__isAbout     = isset($article) && $article->Alias == 'about';
$__isInvest    = isset($article) && $article->Alias == 'invest';
$__isContact   = isset($article) && $article->Alias == 'contact';
$__isMarketing = isset($article) && $article->Alias == 'marketing';
$__isHr        = isset($article) && $article->Alias == 'hr';
$__isShop      = isset($article) && $article->Alias == 'shop';
$__isMarketSec = $__isMarketing || $__isInvest;
{/php}

<!-- ======== 固定顶部导航 ======== -->
<header class="cg-header" id="cgHeader">
    <div class="cg-header-inner">
        <!-- Logo -->
        <div class="cg-logo">
            <a href="/">
                <img src="{$host}zb_users/theme/{$theme}/images/logo.png" alt="春光食品">
            </a>
        </div>
        <!-- 导航菜单 -->
        <nav class="cg-nav">
            <ul class="nav-list">
                <li class="nav-item{if $__isHome} active{/if}">
                    <a href="/">首页</a>
                </li>
                <li class="nav-item has-sub{if $__isAbout} active{/if}">
                    <a href="{$blogurl}?id=1">关于春光 <img src="{$host}zb_users/theme/{$theme}/images/sjx7x8.png" class="nav-arrow" alt=""></a>
                    <ul class="nav-sub">
                        <li><a href="{$blogurl}?id=1#intro">公司简介</a></li>
                        <li><a href="{$blogurl}?id=1#culture">企业文化</a></li>
                        <li><a href="{$blogurl}?id=1#honors">荣誉资质</a></li>
                        <li><a href="{$blogurl}?id=1#history">发展历程</a></li>
                    </ul>
                </li>
                <li class="nav-item has-sub{if $__isProduct} active{/if}">
                    <a href="{$blogurl}?cate=2">精品展示 <img src="{$host}zb_users/theme/{$theme}/images/sjx7x8.png" class="nav-arrow" alt=""></a>
                    <ul class="nav-sub">
                        <li><a href="{$blogurl}?cate=2">全部产品</a></li>
                        <li><a href="{$blogurl}?cate=3">椰子糖类</a></li>
                        <li><a href="{$blogurl}?cate=4">椰子脆片</a></li>
                        <li><a href="{$blogurl}?cate=5">椰汁饮料</a></li>
                        <li><a href="{$blogurl}?cate=6">饼干糕点</a></li>
                    </ul>
                </li>
                <li class="nav-item has-sub{if $__isNews} active{/if}">
                    <a href="{$blogurl}?cate=7">新闻中心 <img src="{$host}zb_users/theme/{$theme}/images/sjx7x8.png" class="nav-arrow" alt=""></a>
                    <ul class="nav-sub">
                        <li><a href="{$blogurl}?cate=8">企业动态</a></li>
                        <li><a href="{$blogurl}?cate=9">参展资讯</a></li>
                        <li><a href="{$blogurl}?cate=10">政策新闻</a></li>
                    </ul>
                </li>
                <li class="nav-item has-sub{if $__isMarketSec} active{/if}">
                    <a href="{$blogurl}?id=12">营销服务 <img src="{$host}zb_users/theme/{$theme}/images/sjx7x8.png" class="nav-arrow" alt=""></a>
                    <ul class="nav-sub">
                        <li><a href="{$blogurl}?id=12#network">销售网络</a></li>
                        <li><a href="{$blogurl}?id=12#platform">线上平台</a></li>
                        <li><a href="{$blogurl}?id=3">加盟合作</a></li>
                    </ul>
                </li>
                <li class="nav-item{if $__isHr} active{/if}">
                    <a href="{$blogurl}?id=13">人力资源</a>
                </li>
                <li class="nav-item{if $__isContact} active{/if}">
                    <a href="{$blogurl}?id=4">联系我们</a>
                </li>
                <li class="nav-item nav-item-shop{if $__isShop} active{/if}">
                    <a href="{$blogurl}?id=14">官方商城</a>
                </li>
            </ul>
        </nav>
        <!-- 移动端菜单按钮 -->
        <button class="cg-mobile-menu-btn" id="mobileMenuBtn" aria-label="菜单">
            <span></span><span></span><span></span>
        </button>
        <!-- 搜索图标 -->
        <div class="cg-header-search" title="搜索"
             onclick="location.href='{$blogurl}zb_system/cmd.php?act=search'">&#9906;</div>
    </div>
</header>
<!-- 移动端导航抽屉 -->
<div class="cg-mobile-nav" id="mobileNav">
    <ul>
        <li><a href="/">首页</a></li>
        <li><a href="{$blogurl}?id=1">关于春光</a></li>
        <li><a href="{$blogurl}?cate=2">精品展示</a></li>
        <li><a href="{$blogurl}?cate=7">新闻中心</a></li>
        <li><a href="{$blogurl}?id=12">营销服务</a></li>
        <li><a href="{$blogurl}?id=13">人力资源</a></li>
        <li><a href="{$blogurl}?id=4">联系我们</a></li>
        <li><a href="{$blogurl}?id=14">官方商城</a></li>
    </ul>
</div>
<div class="cg-header-placeholder"></div>
