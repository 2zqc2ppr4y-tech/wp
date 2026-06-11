{*Template Name:分类列表页*}
{php}
$__cid = isset($category) && is_object($category) && $category->ID > 0
       ? (int)$category->ID
       : (isset($_GET['cate']) ? (int)$_GET['cate'] : 0);
/* 判断大分类 */
$__isProductPage = in_array($__cid, [2,3,4,5,6]);
$__isNewsPage    = in_array($__cid, [7,8,9,10]);
/* 获取当前分类信息 */
$__cateName  = '';
$__cateIntro = '';
if (isset($category) && is_object($category) && $category->ID > 0) {
    $__cateName  = $category->Name;
    $__cateIntro = $category->Intro;
}
if (empty($__cateName)) {
    $__cateName = $__isProductPage ? '产品中心' : ($__isNewsPage ? '新闻中心' : '文章列表');
}
{/php}
{template:header}


<!-- ======== 页面 Banner ======== -->
<div class="cg-page-banner {if $__isProductPage}cg-product-banner{else}cg-news-banner{/if}">
    <div class="cg-page-banner-inner">
        <div class="en-label">{if $__isProductPage}PRODUCT CENTER{else}NEWS & EVENTS{/if}</div>
        <h1>{$__cateName}</h1>
        {if $__cateIntro}<p>{$__cateIntro}</p>{/if}
    </div>
</div>


<!-- ======== 面包屑 ======== -->
<div class="cg-breadcrumb">
    <div class="container">
        <a href="{$blogurl}">首页</a>
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        {if $__isProductPage}
        <a href="{$blogurl}?cate=2">产品中心</a>
        {if $__cid!=2}
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <span>{$__cateName}</span>
        {/if}
        {elseif $__isNewsPage}
        <a href="{$blogurl}?cate=7">新闻中心</a>
        {if $__cid!=7}
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <span>{$__cateName}</span>
        {/if}
        {else}
        <span>{$__cateName}</span>
        {/if}
    </div>
</div>


{if $__isProductPage}
<!-- ======== 产品中心布局 ======== -->
<section class="cg-catalog-section">
    <div class="container">
        <div class="catalog-layout">
            <!-- 左侧分类导航 -->
            <div class="catalog-sidebar">
                <div class="sidebar-title">产品中心</div>
                <ul class="sidebar-menu">
                    <li><a href="{$blogurl}?cate=2"  class="{if $__cid==2}active{/if}">全部产品</a></li>
                    <li><a href="{$blogurl}?cate=3"  class="{if $__cid==3}active{/if}">椰子糖类</a></li>
                    <li><a href="{$blogurl}?cate=4"  class="{if $__cid==4}active{/if}">椰子脆片</a></li>
                    <li><a href="{$blogurl}?cate=5"  class="{if $__cid==5}active{/if}">椰汁饮料</a></li>
                    <li><a href="{$blogurl}?cate=6"  class="{if $__cid==6}active{/if}">饼干糕点</a></li>
                </ul>
                <div class="sidebar-contact-box">
                    <p>产品咨询热线</p>
                    <a class="sidebar-phone" href="tel:4008899981">400-889-9981</a>
                    <p class="sidebar-time">周一至周五 08:30-17:30</p>
                </div>
            </div>

            <!-- 右侧内容区 -->
            <div class="catalog-main">
                <!-- 当前位置标题 -->
                <div class="catalog-main-header">
                    <h2 class="catalog-title">{$__cateName}</h2>
                    {if $__cateIntro}<p class="catalog-desc">{$__cateIntro}</p>{/if}
                </div>

                <!-- 产品卡片网格 -->
                <div class="product-catalog-grid">
                    {php}
                    $__cat_pcc_idx = 0;
                    $__cat_pcc_imgs = [
                        $blogurl.'zb_users/theme/chunguang/images/official/product01.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product02.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product03.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product04.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product05.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product06.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/product07.png',
                    ];
                    {/php}
                    {foreach $articles as $article}
                    {php}$__cat_pcc_idx++;{/php}
                    <a class="product-catalog-card" href="{$article.Url}">
                        <div class="pcc-img">
                            {php}
                            $__cat_pthumb = $article->Metas->thumbnail ?: $__cat_pcc_imgs[($__cat_pcc_idx-1) % count($__cat_pcc_imgs)];
                            echo '<img src="'.htmlspecialchars($__cat_pthumb).'" alt="'.htmlspecialchars($article->Title).'">';
                            {/php}
                            <div class="pcc-overlay">
                                <span>查看详情</span>
                            </div>
                        </div>
                        <div class="pcc-body">
                            <h3>{$article.Title}</h3>
                            <p class="pcc-cate-tag">{$article.Category.Name}</p>
                            <p>{$article.Intro}</p>
                        </div>
                    </a>
                    {foreachelse}
                    <div class="catalog-empty">
                        <p>该分类暂无产品，请关注我们的新品发布。</p>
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
        </div>
    </div>
</section>

{else}
<!-- ======== 新闻中心 / 通用列表布局 ======== -->
<section class="cg-catalog-section">
    <div class="container">
        <div class="catalog-layout">
            <!-- 左侧分类导航 -->
            <div class="catalog-sidebar">
                {if $__isNewsPage}
                <div class="sidebar-title">新闻中心</div>
                <ul class="sidebar-menu">
                    <li><a href="{$blogurl}?cate=7"  class="{if $__cid==7}active{/if}">全部新闻</a></li>
                    <li><a href="{$blogurl}?cate=8"  class="{if $__cid==8}active{/if}">企业动态</a></li>
                    <li><a href="{$blogurl}?cate=9"  class="{if $__cid==9}active{/if}">参展资讯</a></li>
                    <li><a href="{$blogurl}?cate=10" class="{if $__cid==10}active{/if}">政策新闻</a></li>
                </ul>
                {else}
                <div class="sidebar-title">{$__cateName}</div>
                {/if}
                <div class="sidebar-contact-box">
                    <p>联系我们</p>
                    <a class="sidebar-phone" href="tel:4008899981">400-889-9981</a>
                    <p class="sidebar-time">工作日 08:30-17:30</p>
                </div>
            </div>

            <!-- 右侧内容区 -->
            <div class="catalog-main">
                <!-- 当前位置标题 -->
                <div class="catalog-main-header">
                    <h2 class="catalog-title">{$__cateName}</h2>
                </div>

                <!-- 新闻列表 -->
                <div class="news-catalog-list">
                    {php}
                    $__cat_nlc_idx = 0;
                    $__cat_nlc_imgs = [
                        $blogurl.'zb_users/theme/chunguang/images/official/news01.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news02.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news03.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news04.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news05.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news06.jpg',
                        $blogurl.'zb_users/theme/chunguang/images/official/news07.jpg',
                    ];
                    {/php}
                    {foreach $articles as $article}
                    {php}$__cat_nlc_idx++;{/php}
                    <a class="news-list-card" href="{$article.Url}">
                        <div class="nlc-img">
                            {php}
                            $__cat_nlcthumb = $article->Metas->thumbnail ?: $__cat_nlc_imgs[($__cat_nlc_idx-1) % count($__cat_nlc_imgs)];
                            echo '<img src="'.htmlspecialchars($__cat_nlcthumb).'" alt="'.htmlspecialchars($article->Title).'">';
                            {/php}
                        </div>
                        <div class="nlc-body">
                            <div class="nlc-meta">
                                <span class="nlc-cate">{$article.Category.Name}</span>
                                <span class="nlc-date">{php}echo date('Y-m-d', $article->PostTime);{/php}</span>
                            </div>
                            <h3>{$article.Title}</h3>
                            <p>{$article.Intro}</p>
                            <span class="nlc-more">阅读全文 →</span>
                        </div>
                    </a>
                    {foreachelse}
                    <div class="catalog-empty">
                        <p>暂无内容，敬请期待...</p>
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
        </div>
    </div>
</section>
{/if}


{template:footer}
