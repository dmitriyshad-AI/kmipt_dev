<?php
$arUrlRewrite=array (
  6 => 
  array (
    'CONDITION' => '#^/online/([\\.\\-0-9a-zA-Z]+)(/?)([^/]*)#',
    'RULE' => 'alias=$1',
    'ID' => NULL,
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  17 => 
  array (
    'CONDITION' => '#^/video/([\\.\\-0-9a-zA-Z]+)(/?)([^/]*)#',
    'RULE' => 'alias=$1&videoconf',
    'ID' => 'bitrix:im.router',
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  8 => 
  array (
    'CONDITION' => '#^/bitrix/services/ymarket/#',
    'RULE' => '',
    'ID' => '',
    'PATH' => '/bitrix/services/ymarket/index.php',
    'SORT' => 100,
  ),
  7 => 
  array (
    'CONDITION' => '#^/online/(/?)([^/]*)#',
    'RULE' => '',
    'ID' => NULL,
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  0 => 
  array (
    'CONDITION' => '#^/personal/courses/#',
    'RULE' => '',
    'ID' => 'rsvmaster:education',
    'PATH' => '/personal/courses/index.php',
    'SORT' => 100,
  ),
  5 => 
  array (
    'CONDITION' => '#^/stssync/calendar/#',
    'RULE' => '',
    'ID' => 'bitrix:stssync.server',
    'PATH' => '/bitrix/services/stssync/calendar/index.php',
    'SORT' => 100,
  ),
  9 => 
  array (
    'CONDITION' => '#^/personal/orders/#',
    'RULE' => '',
    'ID' => 'bitrix:sale.personal.order',
    'PATH' => '/personal/orders/index.php',
    'SORT' => 100,
  ),
  10 => 
  array (
    'CONDITION' => '#^/personal/admin/#',
    'RULE' => '',
    'ID' => 'rsvmaster:admin',
    'PATH' => '/personal/admin/index.php',
    'SORT' => 100,
  ),
  12 => 
  array (
    'CONDITION' => '#^/fotogalereya/#',
    'RULE' => '',
    'ID' => 'bitrix:photogallery',
    'PATH' => '/fotogalereya/index.php',
    'SORT' => 100,
  ),
  14 => 
  array (
    'CONDITION' => '#^/publication/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/publication/index.php',
    'SORT' => 100,
  ),
  18 => 
  array (
    'CONDITION' => '#^/courses/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/courses/index.php',
    'SORT' => 100,
  ),
  15 => 
  array (
    'CONDITION' => '#^/news/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/news/index.php',
    'SORT' => 100,
  ),
);
