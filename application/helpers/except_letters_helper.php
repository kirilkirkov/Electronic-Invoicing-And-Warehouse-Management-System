<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

function except_letters($str)
{
    return preg_replace('/[^a-zA-Zа-яА-Я0-9\s]/u', '', $str);
}
