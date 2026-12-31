<?php
foreach (['app.js', ...glob(__DIR__.'/../assets/js/*.js'), ...glob(__DIR__.'/../assets/styles/*.css')] as $path) {
    $relative = $path==='app.js' ? $path : basename(dirname($path)).'/'.basename($path);
    $dest=__DIR__.'/../public/'.$relative;
    if (!is_dir(dirname($dest))) mkdir(dirname($dest),0755,true);
    copy(__DIR__.'/../assets/'.$relative,$dest);
}