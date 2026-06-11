{*Template Name:首页*}
{php}
$__idx_cid  = isset($_GET['cate']) ? (int)$_GET['cate'] : 0;
$__idx_prod = in_array($__idx_cid, [2,3,4,5,6]);
$__idx_news = in_array($__idx_cid, [7,8,9,10]);
if ($__idx_cid > 0 && isset($__isHome)) {
    $__isHome = false;
}
if (isset($category) && is_object($category) && $category->ID > 0) {
    $__listName  = $category->Name;
    $__listIntro = $category->Intro;
} else {
    $__listName  = $__idx_prod ? '产品中心' : ($__idx_news ? '新闻中心' : '列表');
    $__listIntro = '';
}
{/php}
{template:header}

{if $__isHome}
<!-- ======================================
     一、首页完整布局
======================================= -->

<!-- ======== Banner 轮播 ======== -->
<section class="cg-banner">
    <div class="banner-track" id="bannerTrack">
        <div class="banner-slide">
            <img src="{$host}zb_users/theme/{$theme}/images/official/banner01.jpg" alt="春光食品 - 海南椰味特产">
        </div>
        <div class="banner-slide">
            <img src="{$host}zb_users/theme/{$theme}/images/official/banner02.jpg" alt="椰汁换点新鲜的 - 春光椰汁">
        </div>
        <div class="banner-slide">
            <img src="{$host}zb_users/theme/{$theme}/images/official/banner03.jpg" alt="每一颗椰果，用心专注 - 春光食品">
        </div>
    </div>
    <button class="banner-btn banner-prev" onclick="bannerPrev()" aria-label="上一张">&#8249;</button>
    <button class="banner-btn banner-next" onclick="bannerNext()" aria-label="下一张">&#8250;</button>
    <div class="banner-dots">
        <span class="banner-dot active" onclick="goToBannerDot(0)"></span>
        <span class="banner-dot" onclick="goToBannerDot(1)"></span>
        <span class="banner-dot" onclick="goToBannerDot(2)"></span>
    </div>
</section>


<!-- ======== 产品中心 ======== -->
<section class="cg-products cg-section">
    <div class="container">
        <div class="section-header">
            <div class="en-title">PRODUCT CENTER</div>
            <h2>产品中心</h2>
            <p class="sub-text">精选热带椰子原料，传承经典工艺，打造每一款让您满意的春光味道</p>
        </div>

        <div class="product-cate-grid">
            <a href="{$blogurl}?cate=3" class="product-cate-block">
                <div class="pcb-img-wrap">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/product01.jpg" alt="椰子糖类">
                </div>
                <div class="pcb-info">
                    <div class="pcb-en">COCONUT CANDY</div>
                    <h3>椰子糖类</h3>
                    <p>特制椰子糖 · 椰子奶糖</p>
                    <span class="pcb-more">查看详情 →</span>
                </div>
            </a>
            <a href="{$blogurl}?cate=4" class="product-cate-block">
                <div class="pcb-img-wrap">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/product03.jpg" alt="椰子脆片">
                </div>
                <div class="pcb-info">
                    <div class="pcb-en">COCONUT CHIPS</div>
                    <h3>椰子脆片</h3>
                    <p>美味酥脆 · 各有滋味</p>
                    <span class="pcb-more">查看详情 →</span>
                </div>
            </a>
            <a href="{$blogurl}?cate=5" class="product-cate-block">
                <div class="pcb-img-wrap">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/product05.jpg" alt="椰汁饮料">
                </div>
                <div class="pcb-info">
                    <div class="pcb-en">COCONUT JUICE</div>
                    <h3>椰汁饮料</h3>
                    <p>鲜榨椰汁 · 换点新鲜的</p>
                    <span class="pcb-more">查看详情 →</span>
                </div>
            </a>
            <a href="{$blogurl}?cate=6" class="product-cate-block">
                <div class="pcb-img-wrap">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/product04.jpg" alt="饼干糕点">
                </div>
                <div class="pcb-info">
                    <div class="pcb-en">BISCUITS &amp; CAKES</div>
                    <h3>饼干糕点</h3>
                    <p>可丽思 Kelye · 椰香饼干</p>
                    <span class="pcb-more">查看详情 →</span>
                </div>
            </a>
        </div>

        <!-- 精选产品（数据库） -->
        <div class="featured-products-grid">
            {php}
            $__prod_shown = 0;
            $__prod_imgs = [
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
            {php}$__in_prod = in_array($article->CateID, [2,3,4,5,6]);{/php}
            {if $__in_prod && $__prod_shown < 8}
            {php}$__prod_shown++;{/php}
            <a class="featured-product-card" href="{$article.Url}">
                <div class="fpc-img">
                    {php}
                    $__thumb = $article->Metas->thumbnail ?: $__prod_imgs[($__prod_shown-1) % count($__prod_imgs)];
                    echo '<img src="'.htmlspecialchars($__thumb).'" alt="'.htmlspecialchars($article->Title).'">';
                    {/php}
                    <div class="fpc-overlay"><span>查看详情</span></div>
                </div>
                <div class="fpc-body">
                    <h3>{$article.Title}</h3>
                    <p class="fpc-cate">{$article.Category.Name}</p>
                    <p class="fpc-intro">{$article.Intro}</p>
                </div>
            </a>
            {/if}
            {/foreach}
        </div>

        <div class="text-center mt-40">
            <a href="{$blogurl}?cate=2" class="btn-outline">查看更多产品</a>
        </div>
    </div>
</section>


<!-- ======== 走进春光 ======== -->
<section class="cg-about">
    <div class="cg-about-img-half">
        <img src="{$host}zb_users/theme/{$theme}/images/official/product06.jpg" alt="春光食品工厂">
    </div>
    <div class="cg-about-text-half">
        <div class="about-content">
            <div class="en-label">ABOUT CHUNGUANG</div>
            <h2>走进春光</h2>
            <div class="about-redline"></div>
            <p>海南春光食品有限公司成立于1996年，坐落于四季如春的椰乡海南文昌市，是一家以椰子和热带水果为主要原料的大型综合性食品生产企业。</p>
            <p>公司拥有员工近2000人，现代化花园式厂区80余亩，原料基地1万余亩，已发展成为8大产品系列、200余个品项，产品销售网点覆盖全国3000余家大中型连锁超市及专卖店。</p>
            <p>春光食品始终致力于"让更多人品尝到海南的味道"，以匠心工艺和严格品控，将椰子的天然醇香带给每一位消费者。</p>
            <div class="about-stats-inline">
                <div class="asi-item"><span class="asi-num">1996</span><span class="asi-label">创立年份</span></div>
                <div class="asi-item"><span class="asi-num">2000<small>+</small></span><span class="asi-label">员工人数</span></div>
                <div class="asi-item"><span class="asi-num">200<small>+</small></span><span class="asi-label">产品款式</span></div>
                <div class="asi-item"><span class="asi-num">50<small>+</small></span><span class="asi-label">出口国家</span></div>
            </div>
            <a href="{$blogurl}?id=1" class="more-link-btn">了解更多</a>
        </div>
    </div>
</section>


<!-- ======== 品牌视频 ======== -->
<section class="cg-video-section">
    <div class="video-poster-wrap" onclick="openVideo()">
        <img src="{$host}zb_users/theme/{$theme}/images/official/about-hero.jpg"
             alt="春光食品品牌故事视频" class="poster-img">
        <div class="video-overlay-text">
            <div class="vot-en">BRAND STORY</div>
            <div class="vot-zh">品牌故事</div>
        </div>
        <button class="video-play-btn" aria-label="播放视频">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none"><polygon points="5,3 19,12 5,21" fill="#c8190a"/></svg>
        </button>
    </div>
</section>

<div class="video-modal" id="videoModal">
    <div class="video-modal-inner">
        <button class="video-close-btn" onclick="closeVideo()" aria-label="关闭视频">✕</button>
        <video id="cgVideo" controls preload="none"
               poster="{$host}zb_users/theme/{$theme}/images/official/about-hero.jpg">
            <source src="#" type="video/mp4">
            您的浏览器不支持 HTML5 视频。
        </video>
    </div>
</div>


<!-- ======== 新闻资讯 ======== -->
<section class="cg-news cg-section">
    <div class="container">
        <div class="section-header">
            <div class="en-title">NEWS &amp; EVENTS</div>
            <h2>新闻资讯</h2>
            <p class="sub-text">了解春光食品的最新动态与行业资讯</p>
        </div>

        <div class="news-grid">
            {php}$__news_shown = 0;
            $__news_imgs = [
                $blogurl . 'zb_users/theme/chunguang/images/official/news01.jpg',
                $blogurl . 'zb_users/theme/chunguang/images/official/news02.jpg',
                $blogurl . 'zb_users/theme/chunguang/images/official/news03.jpg',
                $blogurl . 'zb_users/theme/chunguang/images/official/news04.jpg',
                $blogurl . 'zb_users/theme/chunguang/images/official/news05.jpg',
            ];
            {/php}
            {foreach $articles as $article}
            {php}$__in_news = in_array($article->CateID, [7,8,9,10]);{/php}
            {if $__in_news && $__news_shown < 3}
            {php}$__news_shown++;{/php}
            <a class="news-card" href="{$article.Url}">
                <div class="news-card-img">
                    {php}
                    $__nthumb = $article->Metas->thumbnail ?: $__news_imgs[($__news_shown-1) % count($__news_imgs)];
                    echo '<img src="'.htmlspecialchars($__nthumb).'" alt="'.htmlspecialchars($article->Title).'">';
                    {/php}
                </div>
                <div class="news-card-body">
                    <div class="news-meta-row">
                        <span class="news-cate-tag">{$article.Category.Name}</span>
                        <span class="news-date">{php}echo date('Y-m-d', $article->PostTime);{/php}</span>
                    </div>
                    <h3>{$article.Title}</h3>
                    <p>{$article.Intro}</p>
                    <span class="news-read-more">阅读全文 →</span>
                </div>
            </a>
            {/if}
            {/foreach}
            {php}if($__news_shown == 0):/* 无新闻时显示占位 */{/php}
            <a class="news-card" href="#">
                <div class="news-card-img">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/news01.jpg" alt="省长莅临调研">
                </div>
                <div class="news-card-body">
                    <div class="news-meta-row">
                        <span class="news-cate-tag">企业动态</span>
                        <span class="news-date">2026-06-05</span>
                    </div>
                    <h3>省长莅临春光椰子王国产业园调研指导</h3>
                    <p>省长一行莅临春光食品椰子王国产业园，对园区建设成效给予高度评价，并现场品尝春光特色产品...</p>
                    <span class="news-read-more">阅读全文 →</span>
                </div>
            </a>
            <a class="news-card" href="#">
                <div class="news-card-img">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/news02.jpg" alt="广交会参展">
                </div>
                <div class="news-card-body">
                    <div class="news-meta-row">
                        <span class="news-cate-tag">参展资讯</span>
                        <span class="news-date">2026-05-25</span>
                    </div>
                    <h3>春光食品亮相第136届广交会 海南特产受国际买家热捧</h3>
                    <p>春光食品携全系列产品参展广交会，吸引众多欧美及东南亚采购商洽谈，椰子脆片、Kelye饼干备受关注...</p>
                    <span class="news-read-more">阅读全文 →</span>
                </div>
            </a>
            <a class="news-card" href="#">
                <div class="news-card-img">
                    <img src="{$host}zb_users/theme/{$theme}/images/official/news03.jpg" alt="智能生产线投产">
                </div>
                <div class="news-card-body">
                    <div class="news-meta-row">
                        <span class="news-cate-tag">政策新闻</span>
                        <span class="news-date">2026-05-15</span>
                    </div>
                    <h3>海南自贸港政策赋能 春光食品龙楼智能生产线正式投产</h3>
                    <p>依托海南自贸港政策，春光食品投资1.2亿元新建智能生产线，产能提升60%，新品即将全面上市...</p>
                    <span class="news-read-more">阅读全文 →</span>
                </div>
            </a>
            {php}endif;{/php}
        </div>

        <div class="news-more mt-40">
            <a href="{$blogurl}?cate=7" class="btn-outline">查看更多新闻</a>
        </div>
    </div>
</section>


<!-- ======== 荣誉资质 ======== -->
<section class="cg-honors">
    <div class="container">
        <div class="section-header">
            <div class="en-title">HONORS &amp; PARTNERS</div>
            <h2>荣誉资质</h2>
            <p class="sub-text">多年深耕，品质铸就品牌实力</p>
        </div>
        <div class="honors-list">
            <div class="honor-item">
                <img src="{$host}zb_users/theme/{$theme}/images/471.png" alt="中国驰名商标">
            </div>
            <div class="honor-item">
                <img src="{$host}zb_users/theme/{$theme}/images/472.png" alt="国家级农业产业化重点龙头企业">
            </div>
            <div class="honor-item"><div class="honor-text">中国驰名商标</div></div>
            <div class="honor-item"><div class="honor-text">国家级农业龙头企业</div></div>
            <div class="honor-item"><div class="honor-text">ISO 9001 认证</div></div>
            <div class="honor-item"><div class="honor-text">海南著名商标</div></div>
        </div>
    </div>
</section>


{elseif $__idx_prod}
<!-- ======================================
     二、产品分类列表页
======================================= -->

<div class="cg-page-banner cg-product-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/banner01.jpg');background-size:cover;background-position:center;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">PRODUCT CENTER</div>
        <h1>{$__listName}</h1>
        {if $__listIntro}<p>{$__listIntro}</p>{/if}
    </div>
</div>

<div class="cg-breadcrumb">
    <div class="container">
        <a href="{$blogurl}">首页</a>
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <a href="{$blogurl}?cate=2">产品中心</a>
        {if $__idx_cid != 2}
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <span>{$__listName}</span>
        {/if}
    </div>
</div>

<section class="cg-catalog-section">
    <div class="container">
        <div class="catalog-layout">

            <!-- 左侧菜单 -->
            <div class="catalog-sidebar">
                <div class="sidebar-title">产品中心</div>
                <ul class="sidebar-menu">
                    <li><a href="{$blogurl}?cate=2" {if $__idx_cid==2}class="active"{/if}>全部产品</a></li>
                    <li><a href="{$blogurl}?cate=3" {if $__idx_cid==3}class="active"{/if}>椰子糖类</a></li>
                    <li><a href="{$blogurl}?cate=4" {if $__idx_cid==4}class="active"{/if}>椰子脆片</a></li>
                    <li><a href="{$blogurl}?cate=5" {if $__idx_cid==5}class="active"{/if}>椰汁饮料</a></li>
                    <li><a href="{$blogurl}?cate=6" {if $__idx_cid==6}class="active"{/if}>饼干糕点</a></li>
                </ul>
                <div class="sidebar-contact-box">
                    <p>产品咨询热线</p>
                    <a class="sidebar-phone" href="tel:4008899981">400-889-9981</a>
                    <p class="sidebar-time">周一至周五 08:30-17:30</p>
                </div>
            </div>

            <!-- 右侧内容 -->
            <div class="catalog-main">
                <div class="catalog-main-header">
                    <h2 class="catalog-title">{$__listName}</h2>
                    {if $__listIntro}<p class="catalog-desc">{$__listIntro}</p>{/if}
                </div>

                <div class="product-catalog-grid">
                    {php}$__pcc_idx = 0;
                    $__pcc_imgs = [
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
                    {php}$__pcc_idx++;{/php}
                    <a class="product-catalog-card" href="{$article.Url}">
                        <div class="pcc-img">
                            {php}
                            $__pcthumb = $article->Metas->thumbnail ?: $__pcc_imgs[($__pcc_idx-1) % count($__pcc_imgs)];
                            echo '<img src="'.htmlspecialchars($__pcthumb).'" alt="'.htmlspecialchars($article->Title).'">';
                            {/php}
                            <div class="pcc-overlay"><span>查看详情</span></div>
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


{elseif $__idx_news}
<!-- ======================================
     三、新闻分类列表页
======================================= -->

<div class="cg-page-banner cg-news-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/banner02.jpg');background-size:cover;background-position:center;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">NEWS &amp; EVENTS</div>
        <h1>{$__listName}</h1>
        {if $__listIntro}<p>{$__listIntro}</p>{/if}
    </div>
</div>

<div class="cg-breadcrumb">
    <div class="container">
        <a href="{$blogurl}">首页</a>
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <a href="{$blogurl}?cate=7">新闻中心</a>
        {if $__idx_cid != 7}
        <span class="bc-arrow"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
        <span>{$__listName}</span>
        {/if}
    </div>
</div>

<section class="cg-catalog-section">
    <div class="container">
        <div class="catalog-layout">

            <!-- 左侧菜单 -->
            <div class="catalog-sidebar">
                <div class="sidebar-title">新闻中心</div>
                <ul class="sidebar-menu">
                    <li><a href="{$blogurl}?cate=7"  {if $__idx_cid==7}class="active"{/if}>全部新闻</a></li>
                    <li><a href="{$blogurl}?cate=8"  {if $__idx_cid==8}class="active"{/if}>企业动态</a></li>
                    <li><a href="{$blogurl}?cate=9"  {if $__idx_cid==9}class="active"{/if}>参展资讯</a></li>
                    <li><a href="{$blogurl}?cate=10" {if $__idx_cid==10}class="active"{/if}>政策新闻</a></li>
                </ul>
                <div class="sidebar-contact-box">
                    <p>联系我们</p>
                    <a class="sidebar-phone" href="tel:4008899981">400-889-9981</a>
                    <p class="sidebar-time">工作日 08:30-17:30</p>
                </div>
            </div>

            <!-- 右侧内容 -->
            <div class="catalog-main">
                <div class="catalog-main-header">
                    <h2 class="catalog-title">{$__listName}</h2>
                </div>

                <div class="news-catalog-list">
                    {php}$__nlc_idx = 0;
                    $__nlc_imgs = [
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
                    {php}$__nlc_idx++;{/php}
                    <a class="news-list-card" href="{$article.Url}">
                        <div class="nlc-img">
                            {php}
                            $__nlcthumb = $article->Metas->thumbnail ?: $__nlc_imgs[($__nlc_idx-1) % count($__nlc_imgs)];
                            echo '<img src="'.htmlspecialchars($__nlcthumb).'" alt="'.htmlspecialchars($article->Title).'">';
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
                        <p>暂无新闻内容，敬请期待...</p>
                    </div>
                    {/foreach}
                </div>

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
<!-- ======================================
     四、通用列表页（其他分类）
======================================= -->

<div class="cg-page-banner cg-generic-banner">
    <div class="cg-page-banner-inner">
        <h1>{$__listName}</h1>
    </div>
</div>

<section class="cg-catalog-section">
    <div class="container">
        <div class="news-catalog-list">
            {foreach $articles as $article}
            <a class="news-list-card" href="{$article.Url}">
                <div class="nlc-img">
                    {if $article.Thumbnail}
                    <img src="{$article.Thumbnail}" alt="{$article.Title}">
                    {else}
                    <img src="{$host}zb_users/theme/{$theme}/images/news-leader.jpg" alt="{$article.Title}">
                    {/if}
                </div>
                <div class="nlc-body">
                    <div class="nlc-meta">
                        <span class="nlc-cate">{$article.Category.Name}</span>
                        <span class="nlc-date">{php}echo date('Y-m-d', $article->PostTime);{/php}</span>
                    </div>
                    <h3>{$article.Title}</h3>
                    <p>{$article.Intro}</p>
                </div>
            </a>
            {foreachelse}
            <div class="catalog-empty"><p>暂无内容，敬请期待...</p></div>
            {/foreach}
        </div>
    </div>
</section>
{/if}


{template:footer}
