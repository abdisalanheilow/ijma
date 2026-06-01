<?php
require __DIR__ . '/vendor/autoload.php';

if (class_exists('BladeUI\Heroicons\BladeHeroiconsServiceProvider')) {
    echo "Class found!\n";
}
else {
    echo "Class NOT found!\n";
}
