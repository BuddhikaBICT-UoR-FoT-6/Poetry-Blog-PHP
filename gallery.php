<?php

function gallery() {
    $images = array(
        array('id' => 1, 'title' => 'Nature Inspired', 'src' => 'images/nature.jpg'),
        array('id' => 2, 'title' => 'Urban Poetry', 'src' => 'images/urban.jpg'),
        array('id' => 3, 'title' => 'Sunset Dreams', 'src' => 'images/sunset.jpg'),
        array('id' => 4, 'title' => 'Ocean Waves', 'src' => 'images/ocean.jpg')
    );
    return $images;
}

echo '<div class="gallery">';
echo '<h2>Poetry Gallery</h2>';

$images = gallery();
foreach ($images as $image) {
    echo '<div class="gallery-item">';
    echo '<img src="' . htmlspecialchars($image['src']) . '" alt="' . htmlspecialchars($image['title']) . '">';
    echo '<p>' . htmlspecialchars($image['title']) . '</p>';
    echo '</div>';
}

echo '</div>';
?>