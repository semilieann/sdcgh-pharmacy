<?php
// Read the config file
$file = 'config/system.php';
$content = file_get_contents($file);

// Replace the facebook_link
$old = "'facebook_link' => 'https://www.facebook.com',";
$new = "'facebook_link' => 'https://www.facebook.com/profile.php?id=61593313252810',";

$updated = str_replace($old, $new, $content);

// Write back to file
if (file_put_contents($file, $updated)) {
    echo "✅ Facebook link updated successfully!\n";
    echo "Old: " . $old . "\n";
    echo "New: " . $new . "\n";
} else {
    echo "❌ Failed to update file\n";
}
?>
