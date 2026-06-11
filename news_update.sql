USE `202309150130`;
SET NAMES utf8mb4;

SET @id1 = (SELECT log_ID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID LIMIT 1 OFFSET 0);
SET @id2 = (SELECT log_ID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID LIMIT 1 OFFSET 1);
SET @id3 = (SELECT log_ID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID LIMIT 1 OFFSET 2);
SET @id4 = (SELECT log_ID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID LIMIT 1 OFFSET 3);
SET @id5 = (SELECT log_ID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID LIMIT 1 OFFSET 4);

UPDATE zbp_post SET
  log_Title='海南春光食品携新品参展广交会 助力海南椰子产业走出去',
  log_CateID=9,
  log_Intro='日前，海南春光食品有限公司携多款椰子新品亮相广交会，向全球采购商展示海南热带特产食品的独特魅力，积极助力海南椰子产业迈向国际市场。'
WHERE log_ID=@id1;

UPDATE zbp_post SET
  log_Title='省长刘小明调研春光椰子王国 以新质生产力驱动产业升级',
  log_CateID=10,
  log_Intro='海南省长刘小明一行深入春光椰子王国产业园调研，详细了解企业新质生产力发展情况，并就椰子产业升级和品牌建设提出重要指示。'
WHERE log_ID=@id2;

UPDATE zbp_post SET
  log_Title='自贸港故事汇 海南春光食品发展迎来新机遇',
  log_CateID=10,
  log_Intro='随着海南自由贸易港政策深入推进，春光食品充分利用零关税、简政便利化等政策红利，企业规模持续扩大，产品出口量大幅提升。'
WHERE log_ID=@id3;

UPDATE zbp_post SET
  log_Title='春光食品参加第102届广交会',
  log_CateID=9,
  log_Intro='春光食品参加第102届中国进出口商品交易会，现场展出椰子糖、椰子粉、果干系列等200余款精品，吸引大批海内外客商驻足洽谈。'
WHERE log_ID=@id4;

UPDATE zbp_post SET
  log_Title='春光食品全国经销商年会胜利召开',
  log_CateID=8,
  log_Intro='春光食品全国经销商年会在海南省文昌市隆重召开，来自全国各地的200余名经销商代表出席，共话品牌合作新篇章，共谋2026年市场布局。'
WHERE log_ID=@id5;

SELECT log_ID, log_Title, log_CateID FROM zbp_post WHERE log_CateID IN (8,9,10) ORDER BY log_ID;
