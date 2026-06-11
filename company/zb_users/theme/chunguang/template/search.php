{*Template Name:搜索结果页*}
{template:header}

{php}$__searchkey = isset($searchkey) ? $searchkey : (isset($_REQUEST['q']) ? htmlspecialchars(trim($_REQUEST['q'])) : '');{/php}
<!-- 搜索页 Banner -->
<div class="cg-page-banner cg-search-banner">
    <div class="cg-page-banner-inner">
        <div class="en-label">SEARCH RESULTS</div>
        <h1>搜索结果</h1>
        {if $__searchkey}<p>关键词：<strong>"{$__searchkey}"</strong></p>{/if}
    </div>
</div>

<section class="cg-search-section cg-section">
    <div class="container">
        <!-- 搜索框 -->
        <div class="search-bar-wrap">
            <form method="POST" action="{$blogurl}zb_system/cmd.php?act=search" class="search-bar-form">
                <input type="text" name="q" value="{$__searchkey}" placeholder="输入关键词搜索..." class="search-bar-input">
                <button type="submit" class="search-bar-btn">搜 索</button>
            </form>
        </div>

        <!-- 搜索结果 -->
        <div class="search-results">
            {foreach $articles as $article}
            <a class="search-result-item" href="{$article.Url}">
                <div class="sri-body">
                    <h3>{$article.Title}</h3>
                    <div class="sri-meta">
                        <span>{php}echo date('Y-m-d', $article->PostTime);{/php}</span>
                        <span class="meta-sep">|</span>
                        <span>{$article.Category.Name}</span>
                    </div>
                    <p>{$article.Intro}</p>
                </div>
                {if $article.Thumbnail}
                <div class="sri-img">
                    <img src="{$article.Thumbnail}" alt="{$article.Title}">
                </div>
                {/if}
            </a>
            {foreachelse}
            <div class="search-empty">
                {if $__searchkey}<p>未找到与 <strong>"{$__searchkey}"</strong> 相关的内容，请尝试其他关键词。</p>{else}<p>请输入搜索关键词。</p>{/if}
                <div class="search-suggest">
                    <p>您可以浏览：</p>
                    <a href="{$blogurl}?cate=2">产品中心</a>
                    <a href="{$blogurl}?cate=7">新闻中心</a>
                    <a href="{$blogurl}?id=4">联系我们</a>
                </div>
            </div>
            {/foreach}
        </div>

        <!-- 分页 -->
        {if $pagebar && $pagebar.PageAll > 1}
        <div class="cg-pagebar">
            {foreach $pagebar.buttons as $k => $v}
            {if $pagebar.PageNow==$k}
            <span class="page-now">{$k}</span>
            {else}
            <a href="{$v}" class="page-btn">{$k}</a>
            {/if}
            {/foreach}
        </div>
        {/if}
    </div>
</section>

{template:footer}
