<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('TEST_MODE', true);

// Bootstrap Z-Blog
define('ZBP_PATH', str_replace('\\', '/', realpath(dirname(__FILE__))) . '/');
require ZBP_PATH . 'zb_system/function/c_system_base.php';
require ZBP_PATH . 'zb_system/function/c_system_lib.php';
require ZBP_PATH . 'zb_system/function/lib/class.Template.php';
require ZBP_PATH . 'zb_system/function/lib/zblogphp.php';

try {
    $zbp = new ZBlogPHP();
    $zbp->Load();

    echo "<h2>Z-Blog Loaded OK</h2>";
    echo "<p>Theme: " . $zbp->template->theme . "</p>";
    echo "<p>Path: " . $zbp->template->GetPath() . "</p>";

    // Force template rebuild
    $zbp->template->LoadTemplates();
    $templates = $zbp->template->templates;
    echo "<p>Template count: " . count($templates) . "</p>";
    echo "<p>Template keys: " . implode(', ', array_keys($templates)) . "</p>";

    // Try to compile each template individually
    foreach ($templates as $name => $content) {
        echo "<hr><strong>Compiling: $name</strong> ... ";
        try {
            $s = $zbp->template->CompileFile($content);
            if ($s === null || $s === false) {
                echo "<span style='color:red'>FAILED (null/false returned)</span>";
            } else {
                echo "<span style='color:green'>OK (" . strlen($s) . " bytes)</span>";
            }
        } catch (Throwable $e) {
            echo "<span style='color:red'>EXCEPTION: " . htmlspecialchars($e->getMessage()) . " at " . $e->getFile() . ":" . $e->getLine() . "</span>";
        }
    }

} catch (Throwable $e) {
    echo "<h2 style='color:red'>Fatal Error</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "\n" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>
