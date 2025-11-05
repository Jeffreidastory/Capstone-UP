<?php
// Clear PHP opcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ OPcache cleared successfully!<br>";
} else {
    echo "ℹ️ OPcache is not enabled.<br>";
}

// Clear realpath cache
clearstatcache(true);
echo "✅ Realpath cache cleared!<br>";

echo "<br><strong>Cache cleared! The latest code should now be active.</strong><br>";
echo "<br><a href='kfood_crew/dashboard.php'>Go to Crew Dashboard</a>";
?>
