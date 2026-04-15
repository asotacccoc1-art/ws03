<?php


function loadPartial ($path) {
    return __DIR__ . '/' . $path;
}

/**
 * @param string $name
 * @return void
 */

function partialView ($name) {
    require loadPartial ('views/' . $name . '.view.php');
}

?>