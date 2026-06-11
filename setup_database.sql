-- ============================================================
-- 春光食品企业网站 数据库初始化脚本
-- 数据库名：202309150130
-- MySQL账号：root   密码：123456
-- 生成时间：2026-06-09
-- 管理员账号：admin  密码：admin123
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `202309150130`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `202309150130`;

-- ============================================================
-- 一、Z-Blog CMS 数据表（表前缀：zbp_）
-- ============================================================

-- 1. 文章/页面表
DROP TABLE IF EXISTS `zbp_post`;
CREATE TABLE `zbp_post` (
  `log_ID`         int(11) NOT NULL AUTO_INCREMENT,
  `log_CateID`     int(11) NOT NULL DEFAULT '0',
  `log_AuthorID`   int(11) NOT NULL DEFAULT '0',
  `log_Tag`        varchar(250) NOT NULL DEFAULT '',
  `log_Status`     tinyint(4)  NOT NULL DEFAULT '0',
  `log_Type`       int(11)     NOT NULL DEFAULT '0',
  `log_Alias`      varchar(250) NOT NULL DEFAULT '',
  `log_IsTop`      tinyint(4)  NOT NULL DEFAULT '0',
  `log_IsLock`     tinyint(4)  NOT NULL DEFAULT '0',
  `log_Title`      varchar(250) NOT NULL DEFAULT '',
  `log_Intro`      text        NOT NULL,
  `log_Content`    longtext    NOT NULL,
  `log_CreateTime` int(11)     NOT NULL DEFAULT '0',
  `log_PostTime`   int(11)     NOT NULL DEFAULT '0',
  `log_UpdateTime` int(11)     NOT NULL DEFAULT '0',
  `log_CommNums`   int(11)     NOT NULL DEFAULT '0',
  `log_ViewNums`   int(11)     NOT NULL DEFAULT '0',
  `log_Template`   varchar(250) NOT NULL DEFAULT '',
  `log_Meta`       longtext    NOT NULL,
  PRIMARY KEY (`log_ID`),
  KEY `zbp_log_TPISC` (`log_Type`,`log_PostTime`,`log_IsTop`,`log_Status`,`log_CateID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 2. 分类表
DROP TABLE IF EXISTS `zbp_category`;
CREATE TABLE `zbp_category` (
  `cate_ID`          int(11) NOT NULL AUTO_INCREMENT,
  `cate_Name`        varchar(250) NOT NULL DEFAULT '',
  `cate_Order`       int(11) NOT NULL DEFAULT '0',
  `cate_Type`        int(11) NOT NULL DEFAULT '0',
  `cate_Count`       int(11) NOT NULL DEFAULT '0',
  `cate_Alias`       varchar(250) NOT NULL DEFAULT '',
  `cate_Group`       varchar(250) NOT NULL DEFAULT '',
  `cate_Intro`       text        NOT NULL,
  `cate_RootID`      int(11) NOT NULL DEFAULT '0',
  `cate_ParentID`    int(11) NOT NULL DEFAULT '0',
  `cate_Template`    varchar(250) NOT NULL DEFAULT '',
  `cate_LogTemplate` varchar(250) NOT NULL DEFAULT '',
  `cate_Meta`        longtext    NOT NULL,
  PRIMARY KEY (`cate_ID`),
  KEY `zbp_cate_Order` (`cate_Order`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 3. 评论表
DROP TABLE IF EXISTS `zbp_comment`;
CREATE TABLE `zbp_comment` (
  `comm_ID`         int(11) NOT NULL AUTO_INCREMENT,
  `comm_LogID`      int(11) NOT NULL DEFAULT '0',
  `comm_IsChecking` tinyint(4) NOT NULL DEFAULT '0',
  `comm_RootID`     int(11) NOT NULL DEFAULT '0',
  `comm_ParentID`   int(11) NOT NULL DEFAULT '0',
  `comm_AuthorID`   int(11) NOT NULL DEFAULT '0',
  `comm_Name`       varchar(250) NOT NULL DEFAULT '',
  `comm_Email`      varchar(250) NOT NULL DEFAULT '',
  `comm_HomePage`   varchar(250) NOT NULL DEFAULT '',
  `comm_Content`    text NOT NULL,
  `comm_PostTime`   int(11) NOT NULL DEFAULT '0',
  `comm_IP`         varchar(250) NOT NULL DEFAULT '',
  `comm_Agent`      text NOT NULL,
  `comm_Meta`       longtext NOT NULL,
  PRIMARY KEY (`comm_ID`),
  KEY `zbp_comm_LRI` (`comm_LogID`,`comm_RootID`,`comm_IsChecking`),
  KEY `zbp_comm_IsChecking` (`comm_IsChecking`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 4. 配置表
DROP TABLE IF EXISTS `zbp_config`;
CREATE TABLE `zbp_config` (
  `conf_ID`    int(11) NOT NULL AUTO_INCREMENT,
  `conf_Name`  varchar(250) NOT NULL DEFAULT '',
  `conf_Key`   varchar(250) NOT NULL DEFAULT '',
  `conf_Value` longtext NOT NULL,
  PRIMARY KEY (`conf_ID`),
  KEY `zbp_conf_Name` (`conf_Name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. 管理员/用户表
DROP TABLE IF EXISTS `zbp_member`;
CREATE TABLE `zbp_member` (
  `mem_ID`         int(11) NOT NULL AUTO_INCREMENT,
  `mem_Guid`       varchar(36)  NOT NULL DEFAULT '',
  `mem_Level`      tinyint(4)  NOT NULL DEFAULT '0',
  `mem_Status`     tinyint(4)  NOT NULL DEFAULT '0',
  `mem_Name`       varchar(250) NOT NULL DEFAULT '',
  `mem_Password`   varchar(250) NOT NULL DEFAULT '',
  `mem_Email`      varchar(250) NOT NULL DEFAULT '',
  `mem_HomePage`   varchar(250) NOT NULL DEFAULT '',
  `mem_IP`         varchar(250) NOT NULL DEFAULT '',
  `mem_CreateTime` int(11) NOT NULL DEFAULT '0',
  `mem_PostTime`   int(11) NOT NULL DEFAULT '0',
  `mem_UpdateTime` int(11) NOT NULL DEFAULT '0',
  `mem_Alias`      varchar(250) NOT NULL DEFAULT '',
  `mem_Intro`      text NOT NULL,
  `mem_Articles`   int(11) NOT NULL DEFAULT '0',
  `mem_Pages`      int(11) NOT NULL DEFAULT '0',
  `mem_Comments`   int(11) NOT NULL DEFAULT '0',
  `mem_Uploads`    int(11) NOT NULL DEFAULT '0',
  `mem_Template`   varchar(250) NOT NULL DEFAULT '',
  `mem_Meta`       longtext NOT NULL,
  PRIMARY KEY (`mem_ID`),
  KEY `zbp_mem_Name`  (`mem_Name`),
  KEY `zbp_mem_Alias` (`mem_Alias`),
  KEY `zbp_mem_Level` (`mem_Level`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 6. 侧边栏模块表
DROP TABLE IF EXISTS `zbp_module`;
CREATE TABLE `zbp_module` (
  `mod_ID`          int(11) NOT NULL AUTO_INCREMENT,
  `mod_Name`        varchar(250) NOT NULL DEFAULT '',
  `mod_FileName`    varchar(250) NOT NULL DEFAULT '',
  `mod_Content`     text NOT NULL,
  `mod_SidebarID`   int(11) NOT NULL DEFAULT '0',
  `mod_HtmlID`      varchar(250) NOT NULL DEFAULT '',
  `mod_Type`        varchar(5)   NOT NULL DEFAULT '',
  `mod_MaxLi`       int(11) NOT NULL DEFAULT '0',
  `mod_Source`      varchar(250) NOT NULL DEFAULT '',
  `mod_IsHideTitle` tinyint(4)  NOT NULL DEFAULT '0',
  `mod_Meta`        longtext NOT NULL,
  PRIMARY KEY (`mod_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 7. 标签表
DROP TABLE IF EXISTS `zbp_tag`;
CREATE TABLE `zbp_tag` (
  `tag_ID`       int(11) NOT NULL AUTO_INCREMENT,
  `tag_Name`     varchar(250) NOT NULL DEFAULT '',
  `tag_Order`    int(11) NOT NULL DEFAULT '0',
  `tag_Type`     int(11) NOT NULL DEFAULT '0',
  `tag_Count`    int(11) NOT NULL DEFAULT '0',
  `tag_Alias`    varchar(250) NOT NULL DEFAULT '',
  `tag_Group`    varchar(250) NOT NULL DEFAULT '',
  `tag_Intro`    text NOT NULL,
  `tag_Template` varchar(250) NOT NULL DEFAULT '',
  `tag_Meta`     longtext NOT NULL,
  PRIMARY KEY (`tag_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;

-- 8. 上传文件表
DROP TABLE IF EXISTS `zbp_upload`;
CREATE TABLE `zbp_upload` (
  `ul_ID`         int(11) NOT NULL AUTO_INCREMENT,
  `ul_AuthorID`   int(11) NOT NULL DEFAULT '0',
  `ul_Size`       int(11) NOT NULL DEFAULT '0',
  `ul_Name`       varchar(250) NOT NULL DEFAULT '',
  `ul_SourceName` varchar(250) NOT NULL DEFAULT '',
  `ul_MimeType`   varchar(250) NOT NULL DEFAULT '',
  `ul_PostTime`   int(11) NOT NULL DEFAULT '0',
  `ul_DownNums`   int(11) NOT NULL DEFAULT '0',
  `ul_LogID`      int(11) NOT NULL DEFAULT '0',
  `ul_Intro`      text NOT NULL,
  `ul_Meta`       longtext NOT NULL,
  PRIMARY KEY (`ul_ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=1;


-- ============================================================
-- 二、初始数据插入
-- ============================================================

-- 2.1 管理员账号（账号：admin  密码：admin123）
-- 密码哈希算法：md5(md5('admin123') + guid)
-- GUID: a1b2c3d4e5f60000a1b2c3d4e5f60001
-- md5('admin123') = 0192023a7bbd73250516f069df18b500
-- 最终哈希 = dd2ee7e40970f9598d4f404991ac9e23
INSERT INTO `zbp_member`
  (mem_ID, mem_Guid, mem_Level, mem_Status, mem_Name, mem_Password,
   mem_Email, mem_HomePage, mem_IP,
   mem_CreateTime, mem_PostTime, mem_UpdateTime,
   mem_Alias, mem_Intro, mem_Articles, mem_Pages, mem_Comments, mem_Uploads,
   mem_Template, mem_Meta)
VALUES
  (1, 'a1b2c3d4e5f60000a1b2c3d4e5f60001', 1, 0, 'admin',
   'dd2ee7e40970f9598d4f404991ac9e23',
   'admin@chunguang.com', '', '127.0.0.1',
   1780934400, 1780934400, 1780934400,
   'admin', '', 0, 4, 0, 0, '', 'a:0:{}');

-- 2.2 网站分类
INSERT INTO `zbp_category`
  (cate_ID, cate_Name, cate_Order, cate_Type, cate_Count, cate_Alias,
   cate_Group, cate_Intro, cate_RootID, cate_ParentID,
   cate_Template, cate_LogTemplate, cate_Meta)
VALUES
  -- 一级：未分类（默认）
  (1,  '未分类',   0, 0, 0, 'uncategorized', '', '', 0, 0, '', '', 'a:0:{}'),
  -- 一级：产品中心
  (2,  '产品中心', 1, 0, 4, 'product',       '', '', 0, 0, '', '', 'a:0:{}'),
  -- 产品子分类
  (3,  '椰子糖类', 1, 0, 1, 'candy',   '', '', 2, 2, '', '', 'a:0:{}'),
  (4,  '椰子脆片', 2, 0, 1, 'chips',   '', '', 2, 2, '', '', 'a:0:{}'),
  (5,  '椰汁饮料', 3, 0, 1, 'juice',   '', '', 2, 2, '', '', 'a:0:{}'),
  (6,  '饼干糕点', 4, 0, 1, 'biscuit', '', '', 2, 2, '', '', 'a:0:{}'),
  -- 一级：新闻中心
  (7,  '新闻中心', 2, 0, 3, 'news',       '', '', 0, 0, '', '', 'a:0:{}'),
  -- 新闻子分类
  (8,  '企业动态', 1, 0, 1, 'company',    '', '', 7, 7, '', '', 'a:0:{}'),
  (9,  '参展资讯', 2, 0, 1, 'exhibition', '', '', 7, 7, '', '', 'a:0:{}'),
  (10, '政策新闻', 3, 0, 1, 'policy',     '', '', 7, 7, '', '', 'a:0:{}'),
  -- 一级：招商合作
  (11, '招商合作', 3, 0, 0, 'invest',  '', '', 0, 0, '', '', 'a:0:{}'),
  -- 一级：联系我们
  (12, '联系我们', 4, 0, 0, 'contact', '', '', 0, 0, '', '', 'a:0:{}');

-- 2.3 页面（log_Type=1 代表独立页面）
INSERT INTO `zbp_post`
  (log_ID, log_CateID, log_AuthorID, log_Tag, log_Status, log_Type,
   log_Alias, log_IsTop, log_IsLock, log_Title,
   log_Intro, log_Content, log_CreateTime, log_PostTime, log_UpdateTime,
   log_CommNums, log_ViewNums, log_Template, log_Meta)
VALUES
-- 页面 1：关于春光
(1, 0, 1, '', 1, 1, 'about', 0, 0, '关于春光',
 '海南春光食品有限公司简介',
 '<h2>企业简介</h2>
<p>海南春光食品有限公司成立于1996年，坐落于素有"椰乡"之称的文昌市，是一家专注海南热带特产食品研发、生产、销售的综合性企业集团。公司主营椰子糖、椰汁饮料、椰子脆片、可丽思饼干等系列产品，员工近2000人，产品覆盖10大系列200余款。</p>
<h2>发展规模</h2>
<p>春光食品建有东郊、龙楼两大现代化生产厂区及椰子王国产业园，年产值超数亿元。产品远销全球50多个国家和地区，常年参加广交会，是海南乃至中国热带食品行业的知名品牌。</p>
<h2>两大厂区</h2>
<ul>
  <li><strong>东郊厂区：</strong>文昌市码头路24号，毗邻东郊椰林景区，椰子原料供应充足。</li>
  <li><strong>龙楼厂区：</strong>316省道，自贸港智能生产线落地基地，现代化程度高。</li>
</ul>
<h2>椰子王国产业园</h2>
<p>公司投资建设的椰子王国产业园集生产、观光、体验于一体，是海南重要的农业旅游融合项目，曾获省长莅临调研指导。</p>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}'),

-- 页面 2：留言板（Z-Blog默认页面）
(2, 0, 1, '', 1, 1, 'guestbook', 0, 0, '留言板',
 '欢迎留言',
 '<p>欢迎您留言，我们将尽快回复。</p>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}'),

-- 页面 3：招商合作
(3, 0, 1, '', 1, 1, 'invest', 0, 0, '招商合作',
 '春光食品招商合作信息',
 '<h2>招商政策</h2>
<p>春光食品诚邀全国各地经销商、代理商加盟合作，共享海南热带特产市场红利。</p>
<h2>国内经销商加盟</h2>
<ul>
  <li>省级总代理：负责省内分销网络建设，享受最优供货折扣</li>
  <li>市级代理：负责当地零售与分销，提供专业培训与支持</li>
  <li>零售终端：超市、便利店、旅游景点优先合作</li>
</ul>
<h2>外贸出口合作</h2>
<p>公司已与东南亚、欧洲、北美等50余个国家建立稳定的外贸合作关系，欢迎境外经销商洽谈合作。</p>
<h2>在线留言</h2>
<p>如有合作意向，请通过以下方式与我们联系，或填写下方留言表单，我们将在1-3个工作日内回复。</p>
<p>招商电话：0898-65805522<br>
外贸邮箱：overseas@chunguang.com<br>
国内招商邮箱：invest@chunguang.com</p>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}'),

-- 页面 4：联系我们
(4, 0, 1, '', 1, 1, 'contact', 0, 0, '联系我们',
 '春光食品联系方式',
 '<h2>联系方式</h2>
<table>
  <tr><td><strong>公司名称</strong></td><td>海南春光食品有限公司</td></tr>
  <tr><td><strong>联系电话</strong></td><td>0898-65805522</td></tr>
  <tr><td><strong>国内招商邮箱</strong></td><td>invest@chunguang.com</td></tr>
  <tr><td><strong>外贸邮箱</strong></td><td>overseas@chunguang.com</td></tr>
  <tr><td><strong>东郊厂区地址</strong></td><td>海南省文昌市码头路24号</td></tr>
  <tr><td><strong>龙楼厂区地址</strong></td><td>海南省文昌市316省道</td></tr>
</table>
<h2>工作时间</h2>
<p>周一至周五：08:30 - 17:30<br>周六、日及法定节假日休息</p>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}');

-- 2.3b 新增页面：营销服务、人力资源、官方商城
INSERT INTO `zbp_post`
  (log_ID, log_CateID, log_AuthorID, log_Tag, log_Status, log_Type,
   log_Alias, log_IsTop, log_IsLock, log_Title,
   log_Intro, log_Content, log_CreateTime, log_PostTime, log_UpdateTime,
   log_CommNums, log_ViewNums, log_Template, log_Meta)
VALUES
-- 页面 5：营销服务
(12, 0, 1, '', 1, 1, 'marketing', 0, 0, '营销服务',
 '春光食品销售网络与加盟合作',
 '<h2>销售网络</h2>
<p>春光食品产品遍布全国，在全国31个省市自治区均设有经销商网络，合作连锁超市及专卖店超过3000家，出口产品远销全球50余个国家和地区。</p>
<h2>渠道布局</h2>
<ul>
  <li><strong>商超渠道：</strong>覆盖大润发、华润万家、家乐福、永辉等主流连锁商超</li>
  <li><strong>旅游渠道：</strong>海南机场、三亚免税店、各大景区纪念品店</li>
  <li><strong>电商渠道：</strong>天猫、京东、拼多多、抖音、小红书等主流平台旗舰店</li>
  <li><strong>出口渠道：</strong>东南亚、欧洲、北美、中东等50余国</li>
</ul>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}'),

-- 页面 6：人力资源
(13, 0, 1, '', 1, 1, 'hr', 0, 0, '人力资源',
 '春光食品招聘信息与员工福利',
 '<h2>加入春光</h2>
<p>海南春光食品有限公司是一家充满活力与创造力的企业，我们始终视员工为最宝贵的财富。在这里，您将与一群志同道合的伙伴共同成长，书写属于您的精彩故事。</p>
<h2>员工福利</h2>
<ul>
  <li>完善的五险一金保障</li>
  <li>带薪年假及法定节假日</li>
  <li>免费员工餐厅及住宿补贴</li>
  <li>季度/年度绩效奖金</li>
  <li>节日福利礼包（春节/中秋/端午）</li>
  <li>系统化职业发展培训</li>
</ul>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}'),

-- 页面 7：官方商城
(14, 0, 1, '', 1, 1, 'shop', 0, 0, '官方商城',
 '春光食品官方网购平台',
 '<p>欢迎通过各大官方平台购买正品春光食品，谨防假冒。</p>',
 1780934400, 1780934400, 1780934400, 0, 0, '', 'a:0:{}');

-- 2.4 产品文章（log_Type=0，发布状态=1）
INSERT INTO `zbp_post`
  (log_ID, log_CateID, log_AuthorID, log_Tag, log_Status, log_Type,
   log_Alias, log_IsTop, log_IsLock, log_Title,
   log_Intro, log_Content, log_CreateTime, log_PostTime, log_UpdateTime,
   log_CommNums, log_ViewNums, log_Template, log_Meta)
VALUES
-- 产品1：椰子糖（椰子糖类 cate_ID=3）
(5, 3, 1, '椰子糖,海南特产', 1, 0, 'coconut-candy', 1, 0,
 '春光特制椰子糖',
 '春光椰子糖选用海南文昌优质椰肉，手工工艺与现代生产线完美结合，香甜嫩滑，是海南伴手礼首选。',
 '<h3>产品介绍</h3>
<p>春光特制椰子糖精选海南文昌沿海优质椰肉为原料，以传统工艺结合现代食品技术精制而成。糖体晶莹，椰香浓郁，入口即化，老少皆宜。</p>
<h3>产品卖点</h3>
<ul>
  <li>选用文昌本地鲜椰，品质有保障</li>
  <li>无人工色素，天然健康</li>
  <li>独立包装，方便携带，适合馈赠</li>
  <li>多种口味：原味、香草、抹茶</li>
</ul>
<h3>规格参数</h3>
<p>净重：180g / 袋，礼盒装：500g<br>保质期：12个月<br>储存方式：阴凉干燥处保存</p>',
 1780934400, 1780934400, 1780934400, 0, 120, '', 'a:0:{}'),

-- 产品2：椰子脆片（椰子脆片 cate_ID=4）
(6, 4, 1, '椰子脆片,椰子零食', 1, 0, 'coconut-chips', 0, 0,
 '春光椰子脆片',
 '春光椰子脆片以新鲜椰肉为原料，低温烘焙锁住椰香，酥脆爽口，是休闲零食的绝佳选择。',
 '<h3>产品介绍</h3>
<p>春光椰子脆片选用当天采摘的新鲜椰肉，经低温烘焙工艺精制，最大限度保留椰肉的天然营养成分与清新椰香。口感酥脆，回味无穷。</p>
<h3>产品卖点</h3>
<ul>
  <li>低温烘焙，保留天然营养</li>
  <li>非油炸，健康轻食</li>
  <li>富含膳食纤维与中链脂肪酸</li>
  <li>原味/奶香/咸焦糖三种口味</li>
</ul>
<h3>规格参数</h3>
<p>净重：80g / 袋<br>保质期：9个月<br>储存方式：密封、避光保存</p>',
 1780934400, 1780934400, 1780934400, 0, 98, '', 'a:0:{}'),

-- 产品3：春光椰汁（椰汁饮料 cate_ID=5）
(7, 5, 1, '椰汁,椰汁饮料', 1, 0, 'coconut-juice', 0, 0,
 '春光椰汁饮料',
 '春光椰汁以新鲜椰肉榨汁，保留椰肉果肉颗粒，口感清甜，富含多种维生素与矿物质。',
 '<h3>产品介绍</h3>
<p>春光椰汁选用海南本地当日新鲜椰子为原料，现榨现灌，不添加防腐剂。产品保留天然椰肉颗粒，口感纯正，清甜可口，是夏日消暑的绝佳饮品。</p>
<h3>产品卖点</h3>
<ul>
  <li>0防腐剂，健康纯净</li>
  <li>保留椰肉果粒，口感丰富</li>
  <li>富含维生素C、钾、镁等矿物质</li>
  <li>适合运动后补充电解质</li>
</ul>
<h3>规格参数</h3>
<p>规格：245ml / 罐、500ml / 瓶、1L / 瓶<br>保质期：12个月<br>储存方式：常温避光，开封后冷藏并尽快饮用</p>',
 1780934400, 1780934400, 1780934400, 0, 156, '', 'a:0:{}'),

-- 产品4：可丽思饼干（饼干糕点 cate_ID=6）
(8, 6, 1, '饼干,可丽思', 1, 0, 'biscuit', 0, 0,
 '可丽思饼干',
 '可丽思饼干系列融合海南热带风味，香酥可口，包含椰香、燕麦、蔓越莓等多种口味。',
 '<h3>产品介绍</h3>
<p>可丽思饼干系列是春光食品旗下高端饼干品牌，以优质面粉为基础，融入海南热带食材，采用欧式烘焙工艺精制而成。饼体酥松，层次丰富，是商务馈赠与日常休闲的优质选择。</p>
<h3>主要系列</h3>
<ul>
  <li><strong>椰香曲奇：</strong>奶香浓郁，椰味清新</li>
  <li><strong>燕麦脆饼：</strong>粗粮健康，嚼劲十足</li>
  <li><strong>蔓越莓饼干：</strong>酸甜交织，回味悠长</li>
  <li><strong>礼盒装：</strong>精美包装，适合节日馈赠</li>
</ul>
<h3>规格参数</h3>
<p>净重：200g / 盒，礼盒装：600g<br>保质期：9个月<br>储存方式：阴凉干燥处保存</p>',
 1780934400, 1780934400, 1780934400, 0, 87, '', 'a:0:{}');

-- 2.5 新闻文章（log_Type=0）
INSERT INTO `zbp_post`
  (log_ID, log_CateID, log_AuthorID, log_Tag, log_Status, log_Type,
   log_Alias, log_IsTop, log_IsLock, log_Title,
   log_Intro, log_Content, log_CreateTime, log_PostTime, log_UpdateTime,
   log_CommNums, log_ViewNums, log_Template, log_Meta)
VALUES
-- 新闻1：省长调研椰子王国（企业动态 cate_ID=8）
(9, 8, 1, '省长调研,椰子王国', 1, 0, 'governor-visit', 1, 0,
 '省长莅临春光椰子王国产业园调研指导',
 '近日，省长一行莅临春光食品椰子王国产业园，对园区建设成效给予高度评价，并就海南热带农业产业发展提出重要指示。',
 '<p>近日，海南省长一行莅临春光食品椰子王国产业园进行调研考察。省长实地参观了椰子产品加工生产线、产品展示中心以及椰农合作基地，对园区在推动海南热带农业产业化、带动农民增收方面所取得的成效给予高度评价。</p>
<p>省长指出，春光食品多年来深耕椰子产业，是海南自由贸易港建设的重要力量。希望企业进一步加大科技创新投入，延伸产业链，提升产品附加值，积极拓展国际市场，为海南"三棵树"（椰子树、槟榔树、橡胶树）产业做出更大贡献。</p>
<p>春光食品董事长表示，将以此次调研为契机，加大产业园建设力度，力争将椰子王国打造成集生产、观光、体验、电商于一体的海南热带食品产业综合体，为海南自贸港建设贡献更多力量。</p>',
 1780748400, 1780748400, 1780748400, 0, 320, '', 'a:0:{}'),

-- 新闻2：广交会参展（参展资讯 cate_ID=9）
(10, 9, 1, '广交会,参展', 1, 0, 'canton-fair', 0, 0,
 '春光食品亮相第136届广交会，海南特产受到国际买家热捧',
 '春光食品携旗下椰子糖、椰汁、椰子脆片、可丽思饼干等全系列产品亮相广州，吸引众多欧美及东南亚采购商驻足洽谈。',
 '<p>第136届中国进出口商品交易会（广交会）在广州隆重举行，春光食品再度盛装参展。展位面积较上届扩大30%，共展出椰子糖、春光椰汁、椰子脆片、可丽思饼干等4大系列20余款明星产品。</p>
<p>展会期间，春光食品展位人流不断，吸引了来自欧洲、北美、东南亚及中东地区的众多专业采购商前来洽谈。其中，椰子脆片系列因其健康低卡的产品定位获得欧美买家的高度认可，现场达成意向订单逾200万美元。</p>
<p>据春光食品外贸负责人介绍，本届广交会后公司将加快推进欧盟有机认证，进一步拓展高端国际市场，目标三年内将出口销售额提升至总销售额的40%。</p>',
 1780661000, 1780661000, 1780661000, 0, 215, '', 'a:0:{}'),

-- 新闻3：自贸港智能生产线（政策新闻 cate_ID=10）
(11, 10, 1, '自贸港,智能生产线', 1, 0, 'smart-production', 0, 0,
 '海南自贸港政策赋能，春光食品龙楼厂区智能生产线正式投产',
 '依托海南自由贸易港税收优惠政策，春光食品投资1.2亿元在龙楼厂区新建智能化食品生产线，产能提升60%，正式投产。',
 '<p>在海南自由贸易港建设政策的有力支撑下，春光食品龙楼智能生产基地一期工程近日正式竣工投产。本次新建生产线总投资1.2亿元，引进全套德国智能食品加工设备，实现从椰肉清洗、分选、加工到包装的全流程自动化。</p>
<p>据了解，新生产线可使龙楼基地年产能提升约60%，单班产出提高至原来的2.8倍，同时用工减少约30%，综合生产成本下降约18%。</p>
<p>春光食品总经理表示，此次智能化升级是公司在海南自贸港政策背景下加快转型升级的重要一步。未来将继续加大自动化、数字化投入，力争在2028年前完成全面智能化改造，打造海南食品行业智能工厂标杆。</p>
<p>海南自贸港相关税收优惠政策为本次智能化项目节省税负超1200万元，充分体现了自贸港政策对实体经济的强力赋能作用。</p>',
 1780574000, 1780574000, 1780574000, 0, 178, '', 'a:0:{}');

-- 2.6 侧边栏模块（导航菜单）
INSERT INTO `zbp_module`
  (mod_ID, mod_Name, mod_FileName, mod_Content, mod_SidebarID,
   mod_HtmlID, mod_Type, mod_MaxLi, mod_Source, mod_IsHideTitle, mod_Meta)
VALUES
-- 导航菜单
(1, '导航菜单', 'navbar',
 '<li><a href="{#ZC_BLOG_HOST#}">首页</a></li><li><a href="{#ZC_BLOG_HOST#}?id=1">关于春光</a></li><li><a href="{#ZC_BLOG_HOST#}?cate=2">精品展示</a></li><li><a href="{#ZC_BLOG_HOST#}?cate=7">新闻中心</a></li><li><a href="{#ZC_BLOG_HOST#}?id=12">营销服务</a></li><li><a href="{#ZC_BLOG_HOST#}?id=13">人力资源</a></li><li><a href="{#ZC_BLOG_HOST#}?id=4">联系我们</a></li><li><a href="{#ZC_BLOG_HOST#}?id=14">官方商城</a></li>',
 0, 'divNavBar', 'ul', 0, 'system', 0, 'a:0:{}'),
-- 日历
(2, '日历', 'calendar', '', 1, 'divCalendar', 'div', 0, 'system', 1, 'a:0:{}'),
-- 控制面板
(3, '控制面板', 'controlpanel',
 '<span class="cp-hello">欢迎访问</span><br/><span class="cp-login"><a href="{#ZC_BLOG_HOST#}zb_system/cmd.php?act=login">管理员登录</a></span>',
 1, 'divContorPanel', 'div', 0, 'system', 0, 'a:0:{}'),
-- 分类目录
(4, '分类目录', 'catalog', '', 1, 'divCatalog', 'ul', 0, 'system', 0, 'a:0:{}'),
-- 搜索
(5, '搜索', 'searchpanel',
 '<form name="search" method="post" action="{#ZC_BLOG_HOST#}zb_system/cmd.php?act=search"><input type="text" name="q" size="11" /> <input type="submit" value="搜索" /></form>',
 1, 'divSearchPanel', 'div', 0, 'system', 0, 'a:0:{}'),
-- 最新评论
(6, '最新评论', 'comments', '', 1, 'divComments', 'ul', 0, 'system', 0, 'a:0:{}');

-- 2.7 系统配置（zbp_config）
INSERT INTO `zbp_config` (conf_ID, conf_Name, conf_Key, conf_Value) VALUES
(1,  'system', 'ZC_BLOG_NAME',    's:24:"春光食品官方网站";'),
(2,  'system', 'ZC_BLOG_SUBNAME', 's:30:"海南春光食品有限公司";'),
(3,  'system', 'ZC_BLOG_THEME',   's:9:"chunguang";'),
(4,  'system', 'ZC_BLOG_LANGUAGE','s:5:"zh-CN";'),
(5,  'system', 'ZC_BLOG_CLSID',   's:32:"a1b2c3d4e5f60000a1b2c3d4e5f60000";'),
(6,  'AppCentre', 'enabledcheck',  'i:1;'),
(7,  'AppCentre', 'checkbeta',     'i:0;');

-- 清除主题模板缓存（确保 chunguang 主题立即生效）
DELETE FROM `202309150130`.`zbp_config` WHERE conf_Name='cache' AND conf_Key='templates_md5';


-- ============================================================
-- 三、作业要求的4张自定义数据表
-- ============================================================

-- 3.1 管理员表（cg_admin）
DROP TABLE IF EXISTS `cg_admin`;
CREATE TABLE `cg_admin` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT COMMENT '自增主键',
  `username`    varchar(50)  NOT NULL                COMMENT '管理员账号',
  `password`    varchar(100) NOT NULL                COMMENT 'MD5加密密码',
  `create_time` datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `permission`  tinyint(1)   NOT NULL DEFAULT '1'   COMMENT '权限等级：1=超级管理员 2=普通管理员',
  `last_login`  datetime              DEFAULT NULL   COMMENT '最后登录时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='管理员表';

INSERT INTO `cg_admin` (id, username, password, create_time, permission, last_login) VALUES
(1, 'admin',   '0192023a7bbd73250516f069df18b500', '2026-06-09 08:00:00', 1, '2026-06-09 08:00:00'),
(2, 'editor',  '5f4dcc3b5aa765d61d8327deb882cf99', '2026-06-09 09:00:00', 2, NULL);

-- 3.2 产品表（cg_product）
DROP TABLE IF EXISTS `cg_product`;
CREATE TABLE `cg_product` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT COMMENT '产品ID',
  `cate_id`     int(11)      NOT NULL DEFAULT '0'   COMMENT '分类编号',
  `name`        varchar(100) NOT NULL                COMMENT '产品名称',
  `image_path`  varchar(255) NOT NULL DEFAULT ''     COMMENT '图片路径',
  `intro`       text                                 COMMENT '产品简介',
  `selling_point` varchar(500) NOT NULL DEFAULT ''   COMMENT '产品卖点',
  `status`      tinyint(1)   NOT NULL DEFAULT '1'   COMMENT '上架状态：1=上架 0=下架',
  `create_time` datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `sort_order`  int(11)      NOT NULL DEFAULT '0'   COMMENT '排序',
  PRIMARY KEY (`id`),
  KEY `idx_cate` (`cate_id`),
  KEY `idx_status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='产品表';

INSERT INTO `cg_product` (id, cate_id, name, image_path, intro, selling_point, status, create_time, sort_order) VALUES
(1, 1, '春光特制椰子糖',   '/images/product/candy.jpg',   '精选文昌优质椰肉，传统工艺制作，香甜嫩滑，是海南伴手礼首选。', '天然无色素｜独立包装｜多种口味｜原料可溯源', 1, '2026-06-09 08:00:00', 1),
(2, 2, '春光椰子脆片',     '/images/product/chips.jpg',   '新鲜椰肉低温烘焙，酥脆爽口，健康轻食首选零食。',             '非油炸｜低温烘焙｜富含膳食纤维｜三种口味',   1, '2026-06-09 08:00:00', 2),
(3, 3, '春光椰汁饮料',     '/images/product/juice.jpg',   '现榨椰汁，保留天然果肉颗粒，清甜可口，0防腐剂。',            '0防腐剂｜保留果粒｜富含电解质｜多规格包装', 1, '2026-06-09 08:00:00', 3),
(4, 4, '可丽思椰香曲奇',   '/images/product/biscuit.jpg', '欧式烘焙工艺，融入海南椰香，酥松可口，适合馈赠。',            '欧式工艺｜椰香浓郁｜精美礼盒｜节日馈赠首选', 1, '2026-06-09 08:00:00', 4),
(5, 1, '春光软糖礼盒装',   '/images/product/candy-box.jpg','春光软糖精选礼盒，多种口味混装，节日馈赠最佳选择。',          '多口味混装｜精美礼盒｜保质期长｜全国包邮',   1, '2026-06-09 08:00:00', 5);

-- 3.3 新闻表（cg_news）
DROP TABLE IF EXISTS `cg_news`;
CREATE TABLE `cg_news` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT COMMENT '新闻ID',
  `title`       varchar(200) NOT NULL                COMMENT '新闻标题',
  `publish_time` datetime    NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '发布时间',
  `content`     longtext     NOT NULL                COMMENT '正文内容（HTML）',
  `cover_image` varchar(255) NOT NULL DEFAULT ''     COMMENT '封面图路径',
  `view_count`  int(11)      NOT NULL DEFAULT '0'   COMMENT '浏览次数',
  `category`    varchar(50)  NOT NULL DEFAULT '企业动态' COMMENT '新闻分类',
  `is_top`      tinyint(1)   NOT NULL DEFAULT '0'   COMMENT '是否置顶：1=是 0=否',
  PRIMARY KEY (`id`),
  KEY `idx_publish_time` (`publish_time`),
  KEY `idx_category` (`category`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='新闻表';

INSERT INTO `cg_news` (id, title, publish_time, content, cover_image, view_count, category, is_top) VALUES
(1, '省长莅临春光椰子王国产业园调研指导',
 '2026-06-05 10:00:00',
 '<p>近日，海南省长一行莅临春光食品椰子王国产业园进行调研考察，对园区建设成效给予高度评价，并就海南热带农业产业发展提出重要指示。</p>',
 '/images/news/governor-visit.jpg', 320, '企业动态', 1),
(2, '春光食品亮相第136届广交会，海南特产受到国际买家热捧',
 '2026-05-25 09:30:00',
 '<p>第136届广交会上，春光食品携全系列产品参展，吸引众多欧美及东南亚采购商洽谈，现场达成意向订单逾200万美元。</p>',
 '/images/news/canton-fair.jpg', 215, '参展资讯', 0),
(3, '海南自贸港政策赋能，春光食品龙楼智能生产线正式投产',
 '2026-05-15 14:00:00',
 '<p>依托海南自贸港税收优惠政策，春光食品投资1.2亿元在龙楼厂区新建智能化生产线，产能提升60%，正式投产。</p>',
 '/images/news/smart-production.jpg', 178, '政策新闻', 0);

-- 3.4 留言表（cg_message）
DROP TABLE IF EXISTS `cg_message`;
CREATE TABLE `cg_message` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT COMMENT '留言ID',
  `visitor_name` varchar(50) NOT NULL                COMMENT '访客姓名',
  `phone`       varchar(20)  NOT NULL DEFAULT ''     COMMENT '联系电话',
  `content`     text         NOT NULL                COMMENT '留言内容',
  `submit_time` datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '提交时间',
  `is_read`     tinyint(1)   NOT NULL DEFAULT '0'   COMMENT '已读状态：0=未读 1=已读',
  `reply`       text                                 COMMENT '回复内容',
  `ip_addr`     varchar(50)  NOT NULL DEFAULT ''     COMMENT '访客IP',
  PRIMARY KEY (`id`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_submit_time` (`submit_time`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='留言表';

INSERT INTO `cg_message` (id, visitor_name, phone, content, submit_time, is_read, reply, ip_addr) VALUES
(1, '李先生', '13800138001', '请问贵公司的椰子糖是否可以定制包装？我们需要为企业年会准备500份伴手礼。', '2026-06-08 14:23:00', 1, '您好，非常感谢您的关注！我公司支持企业定制包装服务，最低起订量为200份，欢迎致电0898-65805522详谈。', '192.168.1.101'),
(2, '王女士', '13900139002', '椰子脆片在哪里可以购买？当地超市没有看到。', '2026-06-08 16:45:00', 1, '您好！春光椰子脆片可在天猫、京东、拼多多各大电商平台购买，也可前往海南各大旅游景点及超市购买。', '192.168.1.102'),
(3, '张先生', '13700137003', '我是广东的经销商，想了解代理合作政策，请联系我。', '2026-06-09 09:10:00', 0, NULL, '192.168.1.103');

-- ============================================================
-- 完成！请在 phpMyAdmin 中导入此文件。
-- 导入后访问 http://127.0.0.1/ 即可查看网站
-- 后台地址：http://127.0.0.1/zb_system/admin/
-- 管理员账号：admin  密码：admin123
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;
