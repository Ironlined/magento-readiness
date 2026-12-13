<?php
declare(strict_types=1);
$dir=sys_get_temp_dir().'/il-'.bin2hex(random_bytes(8));
mkdir($dir,0700);
function run(array $args, int $expected):string {
    global $dir;
    $proc=proc_open([PHP_BINARY,__DIR__.'/../bin/ironlined-magento','check',$dir,...$args],
        [1=>['pipe','w'],2=>['pipe','w']],$pipes);
    $out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);
    fclose($pipes[1]);fclose($pipes[2]);
    if(proc_close($proc)!==$expected||str_contains($out.$err,'private-data'))throw new Exception('Unexpected CLI result '.$err);
    return $out;
}
try{
    run([],2);
    mkdir("$dir/vendor/composer",0700,true);
    mkdir("$dir/pub/media",0700,true);
    file_put_contents("$dir/composer.json",json_encode(['require'=>['magento/product-community-edition'=>'2.4.8-p3'],'secret'=>'private-data']));
    $packages=[['name'=>'magento/product-community-edition','version'=>'2.4.8-p3'],['name'=>'sample/theme','version'=>'1.0','type'=>'magento2-theme','require'=>['php'=>'~8.3.0']]];
    foreach(['composer.lock','vendor/composer/installed.json'] as $path)file_put_contents("$dir/$path",json_encode(compact('packages')));
    $r=json_decode(run(['--json','--database=mysql:8.4','--opensearch=3.1'],1),true);
    if($r['constraints']!==['sample/theme (PHP)']||$r['installed_modules_and_themes']!==1||count($r['review'])!==2)throw new Exception('Constraint detection failed');
    if(!str_contains(run(['--php=8.4.0','--database=mariadb:10.6'],1),'outside the checked'))throw new Exception('Matrix check failed');
    run(['--target=2.4.10'],2);
    file_put_contents("$dir/composer.lock",'invalid private-data');
    run([],2);
    echo "CLI checks passed\n";
}finally{
    foreach(['composer.json','composer.lock','vendor/composer/installed.json'] as $file)if(is_file("$dir/$file"))unlink("$dir/$file");
    foreach(['vendor/composer','vendor','pub/media','pub',''] as $sub)if(is_dir("$dir/$sub"))rmdir("$dir/$sub");
}
