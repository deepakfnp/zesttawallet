<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['pre_controller'] = array(
    'class'    => 'SecurityHook',
    'function' => 'validateToken',
    'filename' => 'SecurityHook.php',
    'filepath' => 'hooks',
    'params'   => array()
);

?>