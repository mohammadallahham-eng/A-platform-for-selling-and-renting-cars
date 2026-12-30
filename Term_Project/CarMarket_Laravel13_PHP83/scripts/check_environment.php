<?php
/** Standalone environment check. Run: php scripts/check_environment.php */
$extensions=['ctype','curl','dom','fileinfo','filter','hash','mbstring','openssl','pcre','pdo','session','tokenizer','xml'];
$driver=extension_loaded('pdo_mysql')||extension_loaded('pdo_sqlite');
$version=PHP_VERSION;
$ok=version_compare(PHP_VERSION,'8.3.0','>=') && version_compare(PHP_VERSION,'8.6.0','<');
echo "CarMarket runtime check\nPHP: {$version} ".($ok?'[OK]':'[FAIL: requires PHP 8.3–8.5]')."\n";
foreach($extensions as $ext) echo sprintf("%-12s %s\n",$ext,extension_loaded($ext)?'[OK]':'[MISSING]');
echo 'DB PDO driver: '.($driver?'[OK]':'[MISSING pdo_mysql/pdo_sqlite]')."\n";
echo 'Composer vendor: '.(file_exists(__DIR__.'/../vendor/autoload.php')?'[PRESENT]':'[NOT INSTALLED — run composer install]')."\n";
echo 'Env file: '.(file_exists(__DIR__.'/../.env')?'[PRESENT]':'[NOT CREATED — copy .env.example]')."\n";
echo "Instructions: docs/SETUP_AR.md\n";
