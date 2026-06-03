<?php

$port = 9010;
$startFile = __DIR__."/public";

exec("php -S localhost:$port -t $startFile");
