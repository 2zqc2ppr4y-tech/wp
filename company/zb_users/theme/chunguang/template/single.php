{*Template Name:文章/页面*}
{php}
/* ===== 联系我们 / 招商合作 留言表单处理 ===== */
$cg_form_ok  = false;
$cg_form_err = '';
if (isset($_POST['cg_contact_submit']) && $_POST['cg_contact_submit'] === '1') {
    $v_name    = trim(strip_tags($_POST['visitor_name'] ?? ''));
    $v_phone   = trim(strip_tags($_POST['phone']        ?? ''));
    $v_content = trim(strip_tags($_POST['content']      ?? ''));
    $v_ip      = $_SERVER['REMOTE_ADDR'] ?? '';
    if (strlen($v_name) < 1 || strlen($v_content) < 1) {
        $cg_form_err = '请填写您的姓名和留言内容';
    } elseif (mb_strlen($v_content) > 500) {
        $cg_form_err = '留言内容不超过500字';
    } else {
        $vn = $zbp->db->EscapeString($v_name);
        $vp = $zbp->db->EscapeString($v_phone);
        $vc = $zbp->db->EscapeString($v_content);
        $vi = $zbp->db->EscapeString($v_ip);
        $zbp->db->Query("INSERT INTO `cg_message` (visitor_name,phone,content,submit_time,is_read,ip_addr) VALUES ('{$vn}','{$vp}','{$vc}',NOW(),0,'{$vi}')");
        $cg_form_ok = true;
    }
}
{/php}
{template:header}

{if $article.Type==1}
<!-- ===============================
     静态页面（关于/联系/招商等）
================================ -->

{if $article.Alias=='about'}
<!-- ===== 走进春光（关于我们） ===== -->
<div class="cg-page-banner cg-about-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/banner04.jpg');background-size:cover;background-position:center;background-repeat:no-repeat;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">ABOUT CHUNGUANG</div>
        <h1>走进春光</h1>
        <p>中国椰味休闲食品知名品牌，成立于1996年</p>
    </div>
</div>

<!-- 页内锚点子导航 -->
<div class="about-subnav">
    <div class="container">
        <a href="#intro" class="about-subnav-item">公司简介</a>
        <a href="#culture" class="about-subnav-item">企业文化</a>
        <a href="#honors" class="about-subnav-item">荣誉资质</a>
        <a href="#history" class="about-subnav-item">发展历程</a>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">

        <!-- 一、公司简介 -->
        <div id="intro" class="about-anchor-section">
            <div class="about-full-wrap">
                <div class="about-full-badge">
                    <img src="{$host}zb_users/theme/{$theme}/images/18060701.png" alt="春光椰子王国">
                </div>
                <div class="about-full-content">
                    <div class="section-header" style="text-align:left;margin-bottom:30px;">
                        <div class="en-title">ENTERPRISE INTRODUCTION</div>
                        <h2 style="display:inline-block;">企业简介</h2>
                    </div>
                    <div class="page-article-content">
                        {$article.Content}
                    </div>
                </div>
            </div>

            <!-- 企业数据 -->
            <div class="about-stats">
                <div class="stat-item">
                    <div class="stat-num">1996</div>
                    <div class="stat-label">成立年份</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">2000<span>+</span></div>
                    <div class="stat-label">员工人数</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">200<span>+</span></div>
                    <div class="stat-label">产品款式</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">50<span>+</span></div>
                    <div class="stat-label">出口国家</div>
                </div>
            </div>

            <!-- 两大生产基地 -->
            <div class="about-factories">
                <div class="section-header">
                    <div class="en-title">PRODUCTION BASE</div>
                    <h2>两大生产基地</h2>
                </div>
                <div class="factory-grid">
                    <div class="factory-card">
                        <div class="factory-no">01</div>
                        <h3>东郊厂区</h3>
                        <p class="factory-addr">海南省文昌市码头路24号</p>
                        <p class="factory-desc">毗邻东郊椰林景区，椰子原料供应充足，厂区占地80余亩，是春光食品的核心生产基地，主要生产椰子糖、椰子脆片等传统特产系列。</p>
                    </div>
                    <div class="factory-card">
                        <div class="factory-no">02</div>
                        <h3>龙楼厂区</h3>
                        <p class="factory-addr">海南省文昌市316省道</p>
                        <p class="factory-desc">自贸港政策赋能的智能制造示范基地，引进全套德国智能化设备，产能较传统产线提升60%，主攻椰汁饮料及新品研发生产。</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 二、企业文化 -->
        <div id="culture" class="about-anchor-section about-culture-section">
            <div class="section-header">
                <div class="en-title">CORPORATE CULTURE</div>
                <h2>企业文化</h2>
                <p class="sub-text">以椰子精神铸品牌，以匠心工艺铸品质</p>
            </div>
            <div class="culture-grid">
                <div class="culture-card">
                    <div class="culture-icon culture-icon-mission"></div>
                    <h3>企业使命</h3>
                    <p>让更多人品尝到海南的味道，将椰子的天然醇香带给每一位消费者</p>
                </div>
                <div class="culture-card">
                    <div class="culture-icon culture-icon-vision"></div>
                    <h3>企业愿景</h3>
                    <p>成为全球知名的椰味休闲食品领导品牌，打造百年春光</p>
                </div>
                <div class="culture-card">
                    <div class="culture-icon culture-icon-value"></div>
                    <h3>核心价值观</h3>
                    <p>诚信经营 · 创新进取 · 品质优先 · 共创共享</p>
                </div>
                <div class="culture-card">
                    <div class="culture-icon culture-icon-spirit"></div>
                    <h3>企业精神</h3>
                    <p>椰树精神：扎根沃土、迎风生长、不畏风浪、结出硕果</p>
                </div>
            </div>
            <div class="culture-quote">
                <blockquote>
                    <span class="cq-mark">"</span>
                    <p>椰子树下痴情汉，一生追筑百年梦</p>
                    <cite>—— 春光食品创始人 黄春光</cite>
                </blockquote>
            </div>
        </div>

        <!-- 三、荣誉资质 -->
        <div id="honors" class="about-anchor-section about-honors-section">
            <div class="section-header">
                <div class="en-title">HONORS & CERTIFICATIONS</div>
                <h2>荣誉资质</h2>
                <p class="sub-text">品质铸就口碑，荣誉见证实力</p>
            </div>
            <div class="honors-cert-grid">
                <div class="honor-cert-item">
                    <div class="hci-badge">
                        <img src="{$host}zb_users/theme/{$theme}/images/471.png" alt="中国驰名商标">
                    </div>
                    <h4>中国驰名商标</h4>
                    <p>国家工商行政总局颁发（2010年）</p>
                </div>
                <div class="honor-cert-item">
                    <div class="hci-badge">
                        <img src="{$host}zb_users/theme/{$theme}/images/472.png" alt="国家级龙头企业">
                    </div>
                    <h4>国家级农业龙头企业</h4>
                    <p>农业产业化国家重点龙头企业</p>
                </div>
                <div class="honor-cert-item hci-text-only">
                    <div class="hci-year">2010</div>
                    <h4>BRC国际认证</h4>
                    <p>英国零售商协会（BRC）全球食品安全标准认证</p>
                </div>
                <div class="honor-cert-item hci-text-only">
                    <div class="hci-year">2011</div>
                    <h4>海南省纳税信用A级</h4>
                    <p>2009-2010年度海南省纳税信用等级A级企业</p>
                </div>
                <div class="honor-cert-item hci-text-only">
                    <div class="hci-year">2018</div>
                    <h4>国家3A级旅游景区</h4>
                    <p>椰子王国旅游产业园荣获国家3A级旅游景区称号</p>
                </div>
                <div class="honor-cert-item hci-text-only">
                    <div class="hci-year">ISO</div>
                    <h4>ISO 9001质量管理体系</h4>
                    <p>通过ISO9001国际质量管理体系认证</p>
                </div>
            </div>
        </div>

        <!-- 四、发展历程 -->
        <div id="history" class="about-anchor-section about-history-section">
            <div class="section-header">
                <div class="en-title">OUR HISTORY</div>
                <h2>发展历程</h2>
                <p class="sub-text">从小作坊到行业龙头，三十年椰香路</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="tl-year">1996</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>春光食品创立</h4>
                        <p>黄春光在海南文昌东郊椰林创立春光食品，以椰子糖为主打产品，开始了创业之旅。</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="tl-year">2003</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>产品多元化拓展</h4>
                        <p>产品线由椰子糖扩展至椰子脆片、椰子饼干等多个系列，销售网络覆盖全国各大超市。</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="tl-year">2010</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>荣获"中国驰名商标"</h4>
                        <p>国家工商行政总局认定"春光"为中国驰名商标，同年通过BRC国际食品安全认证，开启国际化进程。</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="tl-year">2015</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>成为国家级农业龙头企业</h4>
                        <p>被认定为农业产业化国家重点龙头企业，产品出口美国、加拿大、欧洲等50余个国家和地区。</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="tl-year">2018</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>椰子王国旅游产业园开业</h4>
                        <p>集工厂参观、文化体验、特产购物于一体的椰子王国旅游产业园正式开业，成为海南网红打卡地。</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="tl-year">2022</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>龙楼智能工厂投产</h4>
                        <p>依托海南自贸港政策红利，投资1.2亿元建设龙楼智能制造基地，引进德国智能生产线，产能提升60%。</p>
                    </div>
                </div>
                <div class="timeline-item tl-now">
                    <div class="tl-year">今天</div>
                    <div class="tl-dot"></div>
                    <div class="tl-content">
                        <h4>迈向百年品牌</h4>
                        <p>员工近2000人，8大产品系列200余款产品，产品销售网点覆盖全国3000余家超市及专卖店，始终以"匠心筑百年春光"为目标奋进。</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{elseif $article.Alias=='contact'}
<!-- ===== 联系我们 ===== -->
<div class="cg-page-banner cg-contact-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/banner05.jpg');background-size:cover;background-position:center;background-repeat:no-repeat;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">CONTACT US</div>
        <h1>联系我们</h1>
        <p>期待与您建立真诚的合作关系</p>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">
        <div class="contact-layout">
            <!-- 联系信息 -->
            <div class="contact-info-col">
                <div class="section-header" style="text-align:left;">
                    <div class="en-title">CONTACT INFORMATION</div>
                    <h2>联系方式</h2>
                </div>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="ci-icon">📞</div>
                        <div class="ci-text">
                            <div class="ci-label">服务热线</div>
                            <div class="ci-val">400-889-9981</div>
                            <div class="ci-val">0898-65805522</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon">✉️</div>
                        <div class="ci-text">
                            <div class="ci-label">电子邮箱</div>
                            <div class="ci-val">invest@chunguang.com（国内招商）</div>
                            <div class="ci-val">overseas@chunguang.com（外贸合作）</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon">📍</div>
                        <div class="ci-text">
                            <div class="ci-label">东郊厂区</div>
                            <div class="ci-val">海南省文昌市码头路24号</div>
                            <div class="ci-label" style="margin-top:8px;">龙楼厂区</div>
                            <div class="ci-val">海南省文昌市316省道</div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon">🕐</div>
                        <div class="ci-text">
                            <div class="ci-label">工作时间</div>
                            <div class="ci-val">周一至周五 08:30 - 17:30</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 在线留言表单 -->
            <div class="contact-form-col">
                <div class="section-header" style="text-align:left;">
                    <div class="en-title">ONLINE MESSAGE</div>
                    <h2>在线留言</h2>
                </div>
                {if $cg_form_ok}
                <div class="form-success-msg">
                    <p>✅ 您的留言已成功提交，我们将在1-3个工作日内联系您，感谢关注春光食品！</p>
                </div>
                {else}
                {if $cg_form_err}
                <div class="form-error-msg">{$cg_form_err}</div>
                {/if}
                <form class="cg-contact-form" method="POST">
                    <input type="hidden" name="cg_contact_submit" value="1">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>您的姓名 <em>*</em></label>
                            <input type="text" name="visitor_name" maxlength="50" required placeholder="请输入您的姓名">
                        </div>
                        <div class="form-group">
                            <label>联系电话</label>
                            <input type="tel" name="phone" maxlength="20" placeholder="请输入您的联系电话">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>留言内容 <em>*</em></label>
                        <textarea name="content" rows="6" maxlength="500" required placeholder="请输入您的留言内容（不超过500字）"></textarea>
                    </div>
                    <button type="submit" class="btn-primary-solid">提 交 留 言</button>
                </form>
                {/if}
            </div>
        </div>
    </div>
</section>

{elseif $article.Alias=='invest'}
<!-- ===== 招商合作 ===== -->
<div class="cg-page-banner cg-invest-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/banner04.jpg');background-size:cover;background-position:center;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">INVESTMENT & COOPERATION</div>
        <h1>招商合作</h1>
        <p>诚邀全国各地经销商与外贸合作伙伴</p>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">
        <!-- 招商政策内容 -->
        <div class="page-article-content invest-content">
            {$article.Content}
        </div>

        <!-- 合作优势 -->
        <div class="invest-advantages">
            <div class="section-header">
                <div class="en-title">OUR ADVANTAGES</div>
                <h2>合作优势</h2>
            </div>
            <div class="advantage-grid">
                <div class="advantage-card">
                    <div class="adv-icon">🌴</div>
                    <h3>优质原料</h3>
                    <p>自有原料基地1万余亩，海南本地新鲜椰子直供，品质稳定有保障</p>
                </div>
                <div class="advantage-card">
                    <div class="adv-icon">🏆</div>
                    <h3>品牌背书</h3>
                    <p>中国驰名商标，国家级农业产业化龙头企业，品牌价值强大</p>
                </div>
                <div class="advantage-card">
                    <div class="adv-icon">📦</div>
                    <h3>丰富品类</h3>
                    <p>8大系列200余款产品，满足不同渠道、不同消费场景的需求</p>
                </div>
                <div class="advantage-card">
                    <div class="adv-icon">🤝</div>
                    <h3>全程支持</h3>
                    <p>完善的经销商培训、市场支持和售后服务体系，助您快速成长</p>
                </div>
            </div>
        </div>

        <!-- 留言表单 -->
        <div class="invest-contact">
            <div class="section-header">
                <div class="en-title">GET IN TOUCH</div>
                <h2>合作意向留言</h2>
                <p class="sub-text">请留下您的联系方式，我们将尽快与您取得联系</p>
            </div>
            {if $cg_form_ok}
            <div class="form-success-msg text-center">
                <p>✅ 您的合作意向已提交，我们将在1-3个工作日内联系您！</p>
            </div>
            {else}
            {if $cg_form_err}
            <div class="form-error-msg text-center">{$cg_form_err}</div>
            {/if}
            <form class="cg-contact-form cg-contact-form-center" method="POST">
                <input type="hidden" name="cg_contact_submit" value="1">
                <div class="form-row-2">
                    <div class="form-group">
                        <label>您的姓名 <em>*</em></label>
                        <input type="text" name="visitor_name" maxlength="50" required placeholder="请输入您的姓名">
                    </div>
                    <div class="form-group">
                        <label>联系电话</label>
                        <input type="tel" name="phone" maxlength="20" placeholder="请输入您的联系电话">
                    </div>
                </div>
                <div class="form-group">
                    <label>合作意向/留言 <em>*</em></label>
                    <textarea name="content" rows="5" maxlength="500" required placeholder="请简要描述您的合作意向或业务需求（不超过500字）"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn-primary-solid">提 交 留 言</button>
                </div>
            </form>
            {/if}
        </div>
    </div>
</section>

{elseif $article.Alias=='marketing'}
<!-- ===== 营销服务 ===== -->
<div class="cg-page-banner cg-marketing-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/product06.jpg');background-size:cover;background-position:center;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">MARKETING SERVICES</div>
        <h1>营销服务</h1>
        <p>全国3000+终端覆盖，出口50余国，全渠道触达每一位消费者</p>
    </div>
</div>

<div class="about-subnav">
    <div class="container">
        <a href="#network"  class="about-subnav-item">销售网络</a>
        <a href="#platform" class="about-subnav-item">线上平台</a>
        <a href="#franchise" class="about-subnav-item">加盟合作</a>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">

        <!-- 一、销售网络 -->
        <div id="network" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">SALES NETWORK</div>
                <h2>销售网络</h2>
                <p class="sub-text">全国布局，深耕每一个市场角落</p>
            </div>
            <!-- 网络数据 -->
            <div class="network-stats">
                <div class="nstat-item">
                    <div class="nstat-num">3000<span>+</span></div>
                    <div class="nstat-label">全国合作终端</div>
                </div>
                <div class="nstat-item">
                    <div class="nstat-num">50<span>+</span></div>
                    <div class="nstat-label">出口国家和地区</div>
                </div>
                <div class="nstat-item">
                    <div class="nstat-num">31</div>
                    <div class="nstat-label">省市自治区覆盖</div>
                </div>
                <div class="nstat-item">
                    <div class="nstat-num">30<span>年</span></div>
                    <div class="nstat-label">深耕椰味食品</div>
                </div>
            </div>
            <!-- 渠道布局 -->
            <div class="channel-grid">
                <div class="channel-card">
                    <div class="channel-icon channel-icon-supermarket"></div>
                    <h3>商超渠道</h3>
                    <p>覆盖大润发、华润万家、永辉、家乐福等全国主流连锁商超，产品常年占据海南特产核心陈列位。</p>
                </div>
                <div class="channel-card">
                    <div class="channel-icon channel-icon-tourism"></div>
                    <h3>旅游渠道</h3>
                    <p>入驻海南各大机场免税店、三亚国际购物中心、主要旅游景区纪念品专区，年旅游渠道销售占比超25%。</p>
                </div>
                <div class="channel-card">
                    <div class="channel-icon channel-icon-ecom"></div>
                    <h3>电商渠道</h3>
                    <p>天猫、京东、拼多多、抖音、小红书等各大电商平台均设官方旗舰店，线上年销售额持续双位数增长。</p>
                </div>
                <div class="channel-card">
                    <div class="channel-icon channel-icon-export"></div>
                    <h3>出口渠道</h3>
                    <p>产品销往东南亚、欧洲、北美、中东等50余国，是海南热带食品最重要的国际化品牌之一。</p>
                </div>
                <div class="channel-card">
                    <div class="channel-icon channel-icon-convenience"></div>
                    <h3>便利店渠道</h3>
                    <p>与7-11、全家、美宜佳等便利店连锁战略合作，布局即食消费场景，触达年轻消费群体。</p>
                </div>
                <div class="channel-card">
                    <div class="channel-icon channel-icon-gift"></div>
                    <h3>礼品渠道</h3>
                    <p>定制海南特产礼盒广受政商客户青睐，已成为海南对外交流、企业采购首选礼品之一。</p>
                </div>
            </div>
        </div>

        <!-- 二、线上平台 -->
        <div id="platform" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">ONLINE PLATFORMS</div>
                <h2>线上旗舰店</h2>
                <p class="sub-text">请认准春光官方旗舰店，购买正品有保障</p>
            </div>
            <div class="platform-grid">
                <a class="platform-card platform-tmall" href="#" target="_blank">
                    <div class="platform-logo">天猫</div>
                    <div class="platform-name">天猫旗舰店</div>
                    <div class="platform-desc">春光食品官方旗舰店</div>
                    <div class="platform-action">立即前往 →</div>
                </a>
                <a class="platform-card platform-jd" href="#" target="_blank">
                    <div class="platform-logo">京东</div>
                    <div class="platform-name">京东官方旗舰店</div>
                    <div class="platform-desc">春光食品官方旗舰店</div>
                    <div class="platform-action">立即前往 →</div>
                </a>
                <a class="platform-card platform-wechat" href="#" target="_blank">
                    <div class="platform-logo">微信</div>
                    <div class="platform-name">微信小程序商城</div>
                    <div class="platform-desc">微信搜索"春光食品"</div>
                    <div class="platform-action">扫码购买 →</div>
                </a>
                <a class="platform-card platform-douyin" href="#" target="_blank">
                    <div class="platform-logo">抖音</div>
                    <div class="platform-name">抖音旗舰店</div>
                    <div class="platform-desc">春光食品抖音旗舰店</div>
                    <div class="platform-action">立即前往 →</div>
                </a>
                <a class="platform-card platform-xiaohongshu" href="#" target="_blank">
                    <div class="platform-logo">小红书</div>
                    <div class="platform-name">小红书官方号</div>
                    <div class="platform-desc">@春光食品官方账号</div>
                    <div class="platform-action">关注我们 →</div>
                </a>
                <a class="platform-card platform-pdd" href="#" target="_blank">
                    <div class="platform-logo">拼多多</div>
                    <div class="platform-name">拼多多旗舰店</div>
                    <div class="platform-desc">春光食品官方旗舰店</div>
                    <div class="platform-action">立即前往 →</div>
                </a>
            </div>
        </div>

        <!-- 三、加盟合作 -->
        <div id="franchise" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">FRANCHISE COOPERATION</div>
                <h2>加盟合作</h2>
                <p class="sub-text">诚邀全国各地经销商共享春光品牌红利</p>
            </div>
            <div class="franchise-intro">
                <div class="franchise-text">
                    <p>春光食品拥有30年品牌积累，中国驰名商标加持，国家级农业龙头企业背书，8大系列200余款产品矩阵。我们诚邀有志于健康食品领域的合作伙伴加入春光大家庭，共享海南热带特产的市场红利。</p>
                    <div class="franchise-types">
                        <div class="franchise-type-item">
                            <div class="ftype-num">01</div>
                            <div class="ftype-info">
                                <h4>省级总代理</h4>
                                <p>负责省内分销网络建设，享受最优供货折扣与市场支持政策</p>
                            </div>
                        </div>
                        <div class="franchise-type-item">
                            <div class="ftype-num">02</div>
                            <div class="ftype-info">
                                <h4>市级经销商</h4>
                                <p>负责当地零售与渠道拓展，提供专业培训、物料与售后体系</p>
                            </div>
                        </div>
                        <div class="franchise-type-item">
                            <div class="ftype-num">03</div>
                            <div class="ftype-info">
                                <h4>零售/专卖终端</h4>
                                <p>超市、便利店、旅游景点特产店优先合作，支持陈列与促销</p>
                            </div>
                        </div>
                        <div class="franchise-type-item">
                            <div class="ftype-num">04</div>
                            <div class="ftype-info">
                                <h4>外贸合作商</h4>
                                <p>欢迎境外经销商洽谈合作，已覆盖东南亚/欧洲/北美等50+国</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-center" style="margin-top:40px;">
                        <a href="{$blogurl}?id=3" class="btn-primary-solid">了解详细加盟政策</a>
                    </div>
                </div>
                <div class="franchise-contact-box">
                    <h3>招商热线</h3>
                    <div class="fcb-phone">0898-65805522</div>
                    <p>国内招商邮箱</p>
                    <div class="fcb-email">invest@chunguang.com</div>
                    <p>外贸合作邮箱</p>
                    <div class="fcb-email">overseas@chunguang.com</div>
                    <p class="fcb-time">工作日 08:30 - 17:30</p>
                </div>
            </div>
        </div>

    </div>
</section>

{elseif $article.Alias=='hr'}
<!-- ===== 人力资源 ===== -->
<div class="cg-page-banner cg-hr-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/about-hero.jpg');background-size:cover;background-position:center 30%;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">HUMAN RESOURCES</div>
        <h1>人力资源</h1>
        <p>与春光同行，书写您的椰香事业故事</p>
    </div>
</div>

<div class="about-subnav">
    <div class="container">
        <a href="#join"    class="about-subnav-item">加入我们</a>
        <a href="#benefit" class="about-subnav-item">员工福利</a>
        <a href="#recruit" class="about-subnav-item">招聘职位</a>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">

        <!-- 一、加入我们 -->
        <div id="join" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">JOIN US</div>
                <h2>加入我们</h2>
                <p class="sub-text">在这里，每一份努力都将成为百年品牌的一部分</p>
            </div>
            <div class="join-values">
                <div class="join-val-item">
                    <div class="jv-icon jv-icon-grow"></div>
                    <h3>成长空间</h3>
                    <p>完善的晋升通道与职业规划体系，让每一位员工都能找到属于自己的发展方向，实现个人与企业的共同成长。</p>
                </div>
                <div class="join-val-item">
                    <div class="jv-icon jv-icon-team"></div>
                    <h3>团队文化</h3>
                    <p>开放包容、积极向上的团队氛围，定期组织团建活动与文化交流，让工作充满活力与温度。</p>
                </div>
                <div class="join-val-item">
                    <div class="jv-icon jv-icon-mission"></div>
                    <h3>事业使命</h3>
                    <p>用椰子传递海南味道，让中国特色食品走向世界。加入春光，您的工作将承载一份有意义的使命。</p>
                </div>
            </div>
        </div>

        <!-- 二、员工福利 -->
        <div id="benefit" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">EMPLOYEE BENEFITS</div>
                <h2>员工福利</h2>
                <p class="sub-text">我们关心每一位员工的生活与发展</p>
            </div>
            <div class="benefit-grid">
                <div class="benefit-item">
                    <div class="benefit-icon benefit-insurance"></div>
                    <h4>五险一金</h4>
                    <p>依法缴纳养老、医疗、失业、工伤、生育保险及住房公积金</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon benefit-vacation"></div>
                    <h4>带薪年假</h4>
                    <p>国家法定节假日全额休息，工龄越长年假天数越多</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon benefit-meal"></div>
                    <h4>员工餐厅</h4>
                    <p>免费员工餐厅提供早午晚三餐，每日供应新鲜营养的海南特色菜肴</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon benefit-housing"></div>
                    <h4>住宿补贴</h4>
                    <p>外地员工提供住宿或住宿补贴，解除后顾之忧</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon benefit-bonus"></div>
                    <h4>绩效奖金</h4>
                    <p>季度绩效奖金+年终奖金，优秀员工还可享受特别表彰与奖励</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon benefit-training"></div>
                    <h4>培训发展</h4>
                    <p>系统化在职培训、外部进修支持、管理人才培养计划，助力职业成长</p>
                </div>
            </div>
        </div>

        <!-- 三、招聘职位 -->
        <div id="recruit" class="about-anchor-section">
            <div class="section-header">
                <div class="en-title">OPEN POSITIONS</div>
                <h2>招聘职位</h2>
                <p class="sub-text">我们正在寻找优秀的您加入春光大家庭</p>
            </div>
            <div class="job-table-wrap">
                <table class="job-table">
                    <thead>
                        <tr>
                            <th>职位名称</th>
                            <th>所属部门</th>
                            <th>工作地点</th>
                            <th>薪资范围</th>
                            <th>招聘状态</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="job-title">区域销售代表</td>
                            <td>销售部</td>
                            <td>全国各省</td>
                            <td>8,000 - 15,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">食品研发工程师</td>
                            <td>研发中心</td>
                            <td>海南文昌</td>
                            <td>10,000 - 18,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">品质管理员</td>
                            <td>品控部</td>
                            <td>海南文昌</td>
                            <td>6,000 - 9,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">市场推广专员</td>
                            <td>市场部</td>
                            <td>海南海口</td>
                            <td>7,000 - 12,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">电商运营专员</td>
                            <td>电商部</td>
                            <td>海南海口</td>
                            <td>7,000 - 13,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">生产操作员</td>
                            <td>生产部</td>
                            <td>海南文昌</td>
                            <td>4,500 - 7,000元</td>
                            <td><span class="job-status-open">长期招聘</span></td>
                        </tr>
                        <tr>
                            <td class="job-title">财务会计</td>
                            <td>财务部</td>
                            <td>海南文昌</td>
                            <td>7,000 - 12,000元</td>
                            <td><span class="job-status-open">招聘中</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="job-apply-box">
                <h3>如何应聘</h3>
                <p>请将个人简历发送至以下邮箱，邮件主题注明<strong>「应聘-职位名称-姓名」</strong>，我们将在5个工作日内与您联系。</p>
                <div class="apply-email">hr@chunguang.com</div>
                <p class="apply-note">也可拨打人事招聘热线：<strong>0898-65805566</strong>（工作日 09:00-17:30）</p>
            </div>
        </div>

    </div>
</section>

{elseif $article.Alias=='shop'}
<!-- ===== 官方商城 ===== -->
<div class="cg-page-banner cg-shop-banner" style="background-image:url('{$host}zb_users/theme/{$theme}/images/official/product01.jpg');background-size:cover;background-position:center;">
    <div class="cg-page-banner-overlay"></div>
    <div class="cg-page-banner-inner">
        <div class="en-label">OFFICIAL STORE</div>
        <h1>官方商城</h1>
        <p>认准春光官方旗舰店，正品保障，放心购买</p>
    </div>
</div>

<section class="cg-page-section">
    <div class="container">
        <div class="shop-intro">
            <p>春光食品已在国内主流电商平台开设官方旗舰店，并设有微信小程序商城，方便广大消费者随时随地购买正品春光产品。请认准以下官方渠道，谨防假冒，保障您的消费权益。</p>
        </div>

        <!-- 平台卡片 -->
        <div class="shop-platform-grid">
            <a class="shop-platform-card sp-tmall" href="#" target="_blank">
                <div class="sp-badge">天猫</div>
                <div class="sp-icon sp-icon-tmall">T</div>
                <h3>天猫旗舰店</h3>
                <p>春光食品官方旗舰店</p>
                <div class="sp-btn">前往购买</div>
            </a>
            <a class="shop-platform-card sp-jd" href="#" target="_blank">
                <div class="sp-badge">京东</div>
                <div class="sp-icon sp-icon-jd">J</div>
                <h3>京东自营旗舰店</h3>
                <p>春光食品官方旗舰店</p>
                <div class="sp-btn">前往购买</div>
            </a>
            <a class="shop-platform-card sp-wechat" href="#" target="_blank">
                <div class="sp-badge">微信</div>
                <div class="sp-icon sp-icon-wechat">W</div>
                <h3>微信小程序商城</h3>
                <p>微信搜索"春光食品官方商城"</p>
                <div class="sp-btn">立即购买</div>
            </a>
            <a class="shop-platform-card sp-douyin" href="#" target="_blank">
                <div class="sp-badge">抖音</div>
                <div class="sp-icon sp-icon-douyin">D</div>
                <h3>抖音旗舰店</h3>
                <p>春光食品抖音官方旗舰店</p>
                <div class="sp-btn">直播购买</div>
            </a>
            <a class="shop-platform-card sp-xiaohongshu" href="#" target="_blank">
                <div class="sp-badge">小红书</div>
                <div class="sp-icon sp-icon-xhs">X</div>
                <h3>小红书官方账号</h3>
                <p>@春光食品官方账号</p>
                <div class="sp-btn">关注种草</div>
            </a>
            <a class="shop-platform-card sp-pdd" href="#" target="_blank">
                <div class="sp-badge">拼多多</div>
                <div class="sp-icon sp-icon-pdd">P</div>
                <h3>拼多多旗舰店</h3>
                <p>春光食品官方旗舰店</p>
                <div class="sp-btn">拼团购买</div>
            </a>
        </div>

        <!-- 防伪提示 -->
        <div class="shop-notice">
            <div class="shop-notice-icon">!</div>
            <div class="shop-notice-text">
                <h4>防伪提示</h4>
                <p>市面上存在假冒春光食品产品，请消费者务必通过以上官方旗舰店购买，并索取正规发票。如发现假冒产品，请拨打投诉热线 <strong>400-889-9981</strong> 举报。</p>
            </div>
        </div>

        <!-- 服务保障 -->
        <div class="shop-guarantee-grid">
            <div class="shop-guarantee-item">
                <div class="sg-icon sg-genuine"></div>
                <h4>正品保障</h4>
                <p>官方直营，假一赔十</p>
            </div>
            <div class="shop-guarantee-item">
                <div class="sg-icon sg-delivery"></div>
                <h4>极速发货</h4>
                <p>当日下单次日出库</p>
            </div>
            <div class="shop-guarantee-item">
                <div class="sg-icon sg-return"></div>
                <h4>无忧退换</h4>
                <p>7天无理由退换货</p>
            </div>
            <div class="shop-guarantee-item">
                <div class="sg-icon sg-service"></div>
                <h4>专属客服</h4>
                <p>在线客服全天候响应</p>
            </div>
        </div>
    </div>
</section>

{else}
<!-- ===== 通用静态页面 ===== -->
<div class="cg-page-banner cg-generic-banner">
    <div class="cg-page-banner-inner">
        <h1>{$article.Title}</h1>
    </div>
</div>
<section class="cg-page-section">
    <div class="container">
        <div class="page-article-content">
            {$article.Content}
        </div>
    </div>
</section>
{/if}

{else}
<!-- ===============================
     普通文章页
================================ -->
<div class="container" style="padding: 50px 30px; min-height: 500px;">
    <div class="article-single-wrap">
        <!-- 面包屑 -->
        <div class="article-breadcrumb">
            <a href="{$blogurl}">首页</a>
            <span class="bc-sep"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
            <a href="{$blogurl}?cate={$article.CateID}">{$article.Category.Name}</a>
            <span class="bc-sep"><img src="{$host}zb_users/theme/{$theme}/images/jt19x13.png" alt=""></span>
            <span>{$article.Title}</span>
        </div>
        <!-- 文章标题 -->
        <h1 class="article-title">{$article.Title}</h1>
        <!-- 文章元信息 -->
        <div class="article-meta">
            <span>发布时间：{php}echo date('Y-m-d', $article->PostTime);{/php}</span>
            <span class="meta-sep">|</span>
            <span>分类：<a href="{$blogurl}?cate={$article.CateID}">{$article.Category.Name}</a></span>
            <span class="meta-sep">|</span>
            <span>浏览：{$article.ViewNums} 次</span>
        </div>
        <!-- 文章内容 -->
        <div class="page-article-content">
            {$article.Content}
        </div>
        <!-- 返回 -->
        <div class="article-back">
            <a href="javascript:history.back()">
                <img src="{$host}zb_users/theme/{$theme}/images/jt27x12-1.png" alt="">
                返回列表
            </a>
        </div>
    </div>
</div>
{/if}

{template:footer}
