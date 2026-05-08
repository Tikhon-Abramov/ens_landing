<?php
$env = 'serv';
if ($env == 'mba') {
    $opts = array('host' => '172.16.238.12', 'user' => 'root', 'pass' => '', 'db' => 'gid_ens', 'charset' => 'utf8');
} elseif ($env = 'serv') {
    $opts = array('user' => 'root', 'pass' => '5skFRVmvSVm2n4i', 'db' => 'gid_ens', 'charset' => 'utf8');
}
