<?php
declare(strict_types=1);
require __DIR__ . '/../../services/holoscope/public/app/bootstrap.php';
use HoloScope\Service\PublicationHold;
use HoloScope\Application;
use HoloScope\Config\AppConfig;
use HoloScope\Http\Request;
function check(bool $value,string $label): void {
    if (!$value) { throw new RuntimeException($label); }
}
$root = realpath(__DIR__ . '/../../services/holoscope/public');
$release = realpath(__DIR__ . '/../../services/holoscope/release/releases/20261203-040339-auto-1241');
$config = new AppConfig($root, 'https','cf278796.cloudfree.jp','/holoscope','HoloScope',$release,$root.'/templates',false);
$app = Application::create($config);
$slugs = json_decode(file_get_contents($argv[1]), true, 32, JSON_THROW_ON_ERROR);
check(count($slugs) === 472, 'target count');
$read = static fn(string $path,string $method='GET') => $app->handle(new Request($method,'https','cf278796.cloudfree.jp','/holoscope'.$path));
foreach ($slugs as $slug => $id) {
    check(PublicationHold::has($slug), 'missing target: '.$slug);
    check($read('/streams/'.$slug.'/')->status() === 404, 'still public: '.$slug);
}
check($read('/streams/fuwamoco-gp7gelaw0xu/', 'HEAD')->body()==='', 'HEAD body');
check($read('/streams/ninomae-inanis-0dkc5z4ncma/')->status()===200, 'normal article');
$search=$read('/streams/');
check($search->status()===200 && str_contains($search->body(), '769件'), 'search count after hold');
foreach (['/feeds/all.xml','/feeds/streams.xml','/sitemaps/streams.xml'] as $path) {
    $resp=$read($path);
    check($resp->status()===200, 'xml unavailable: '.$path);
    foreach ($slugs as $slug=>$unused) {check(!str_contains($resp->body(),'/streams/'.$slug.'/'), 'XML leak: '.$slug);}
}
check($read('/')->status()===200, 'home');
echo "PASS: 472 direct route checks, HEAD, normal article, search, RSS, sitemap, home\n";
