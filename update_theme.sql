UPDATE `202309150130`.`zbp_config` SET `conf_Value`='s:9:"chunguang";' WHERE `conf_Name`='system' AND `conf_Key`='ZC_BLOG_THEME';
DELETE FROM `202309150130`.`zbp_config` WHERE `conf_Name`='cache' AND `conf_Key`='templates_md5';
SELECT conf_Key, conf_Value FROM `202309150130`.`zbp_config` WHERE conf_Name='system' AND conf_Key='ZC_BLOG_THEME';
