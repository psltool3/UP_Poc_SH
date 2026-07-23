<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$captcha_text = substr(md5(rand()), 0, 5);
$_SESSION['captcha'] = $captcha_text;

$width = 120;
$height = 40;

$svg = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$svg .= '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" style="background:#060505;">' . "\n";

$line_color = 'rgb(39,152,213)';
for ($i = 0; $i < 5; $i++) {
    $x1 = rand(0, $width);
    $y1 = rand(0, $height);
    $x2 = rand(0, $width);
    $y2 = rand(0, $height);
    $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="' . $line_color . '" stroke-width="1.5" />' . "\n";
}

$svg .= '<text x="50%" y="55%" fill="#ffffff" font-family="Arial,Helvetica,sans-serif" font-size="20" font-weight="bold" text-anchor="middle" dominant-baseline="middle">' . $captcha_text . '</text>' . "\n";
$svg .= '</svg>';

if (ob_get_length()) {
    ob_clean();
}

header('Content-Type: image/svg+xml');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo $svg;
exit;
?>
