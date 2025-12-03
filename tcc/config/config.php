<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define("BASE_URL", "http://localhost/testetcc1/tcc");
define("PATH_IMG_BARBEARIA", BASE_URL . "/uploads/barbearia_img/");