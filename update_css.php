<?php
// Files to update
$files = array(
    'my-booking.php',
    'profile.php',
    'search-carresult.php',
    'update-password.php',
    'page.php',
    'contact-us.php',
    'car-listing.php',
    'vehical-details.php'
);

foreach ($files as $file) {
    echo "Updating $file...\n";
    
    // Read file content
    $content = file_get_contents($file);
    
    // Replace CSS references
    $pattern = '/<link rel="stylesheet" href="assets\/css\/style.css".*?>/';
    $replacement = '<link rel="stylesheet" href="assets/css/style_clean.css" type="text/css">';
    $content = preg_replace($pattern, $replacement, $content);
    
    // Remove unnecessary CSS files
    $cssToRemove = array(
        '<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">',
        '<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">',
        '<link href="assets/css/slick.css" rel="stylesheet">',
        '<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">'
    );
    
    foreach ($cssToRemove as $css) {
        $content = str_replace($css, '', $content);
    }
    
    // Replace JS references
    $pattern = '/<script src="assets\/js\/interface.js"><\/script>.*?<script src="assets\/js\/owl.carousel.min.js"><\/script>/s';
    $replacement = '<script src="assets/js/interface_clean.js"></script>';
    $content = preg_replace($pattern, $replacement, $content);
    
    // Clean up switcher references in head
    $pattern = '/<link rel="stylesheet" id="switcher-css".*?<link rel="alternate stylesheet" type="text\/css" href="assets\/switcher\/css\/purple.css" title="purple" media="all" \/>/s';
    $replacement = '';
    $content = preg_replace($pattern, $replacement, $content);
    
    // Remove apple touch icons
    $pattern = '/<link rel="apple-touch-icon-precomposed".*?<link rel="shortcut icon" href="assets\/images\/favicon-icon\/favicon.png">/s';
    $replacement = '<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">';
    $content = preg_replace($pattern, $replacement, $content);
    
    // Remove switcher include from body
    $pattern = '/<!-- Start Switcher -->.*?<!-- \/Switcher -->/s';
    $replacement = '';
    $content = preg_replace($pattern, $replacement, $content);
    
    // Write updated content back to file
    file_put_contents($file, $content);
    
    echo "Done updating $file\n";
}

echo "All files updated successfully!";
?> 