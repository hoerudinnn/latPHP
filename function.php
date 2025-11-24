<?php
function greeting() {
    $nama = "hoer";
    $istri = "erliana";

    echo "hello $nama ini aku istri kamu bernama $istri";
}

function salam ($name) {
    echo "hello $name";
}

function wedding ($name, $istri) {
    if ($name) {
        echo "hello $name";
    }
}

    greeting();
    salam("hoer");
    wedding("hoer", "erliana");
?>
?>