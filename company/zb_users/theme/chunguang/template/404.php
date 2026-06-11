{*Template Name:404错误页*}
{template:header}

<section class="cg-404">
    <div class="container">
        <div class="err404-inner">
            <div class="err404-code">404</div>
            <h2>页面走丢了</h2>
            <p>您访问的页面可能已被删除、更名或暂时不可用。</p>
            <div class="err404-actions">
                <a href="{$blogurl}" class="btn-primary-solid">返回首页</a>
                <a href="javascript:history.back()" class="btn-outline-dark">返回上一页</a>
            </div>
            <div class="err404-links">
                <p>您也可以前往：</p>
                <a href="{$blogurl}?cate=2">产品中心</a>
                <a href="{$blogurl}?cate=7">新闻中心</a>
                <a href="{$blogurl}?id=4">联系我们</a>
            </div>
        </div>
    </div>
</section>

{template:footer}
