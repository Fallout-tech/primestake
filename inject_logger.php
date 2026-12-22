<?php
// Let's create a minimal script that logs EVERYTHING that happens in test_all_views.html
$runnerHtml = file_get_contents(__DIR__ . '/admin/test_all_views.html');
// Add immediate console logger
$logger = <<<HTML
<script>
window.onerror = function(msg, url, line, col, err) {
    var x = new XMLHttpRequest();
    x.open("POST", "../log_views_test.php", false);
    x.setRequestHeader("Content-Type", "application/json");
    x.send(JSON.stringify({ type: "GLOBAL_ERROR", msg: msg, line: line, col: col, stack: err ? err.stack : "" }));
};
console.log("Logger initialized");
</script>
HTML;
$runnerHtml = str_replace('<head>', '<head>' . $logger, $runnerHtml);
file_put_contents(__DIR__ . '/admin/test_all_views.html', $runnerHtml);
echo "Injected logger\n";

