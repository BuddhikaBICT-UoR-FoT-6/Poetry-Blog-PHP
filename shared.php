<?php

function getHeader() {
    return 'Poetry Blog';
}

function getFooter() {
    return '© 2024 Poetry Blog. All rights reserved.';
}

function getNavigation() {
    echo '<nav>';
    echo '<a href="index.php">Home</a>';
    echo '<a href="archive.php">Archive</a>';
    echo '<a href="gallery.php">Gallery</a>';
    echo '<a href="about.php">About</a>';
    echo '<a href="contact.php">Contact</a>';
    echo '</nav>';
}

function displayHeader() {
    echo '<!DOCTYPE html>';
    echo '<html>';
    echo '<head>';
    echo '<title>' . htmlspecialchars(getHeader()) . '</title>';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head>';
    echo '<body>';
    echo '<header>';
    echo '<h1>' . htmlspecialchars(getHeader()) . '</h1>';
    getNavigation();
    echo '</header>';
    echo '<main>';
}

function displayFooter() {
    echo '</main>';
    echo '<footer>';
    echo '<p>' . htmlspecialchars(getFooter()) . '</p>';
    echo '</footer>';
    echo '</body>';
    echo '</html>';
}
?>