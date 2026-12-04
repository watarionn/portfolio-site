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
$repo = realpath(__DIR__ . '/../..');
$releaseConfig = json_decode(file_get_contents($repo . '/config/holoscope-release.json'), true, 32, JSON_THROW_ON_ERROR);
$release = realpath($repo . '/' . $releaseConfig['releaseSource']);
$manifest = json_decode(file_get_contents($release . '/manifest.json'), true, 32, JSON_THROW_ON_ERROR);
$config = new AppConfig($root, 'https','cf278796.cloudfree.jp','/holoscope','HoloScope',$release,$root.'/templates',false);
$app = Application::create($config);
$slugs = json_decode(file_get_contents($argv[1]), true, 32, JSON_THROW_ON_ERROR);
check(count($slugs) === 472, 'original target count');
// The second argument names only explicitly reviewed and released slugs.
// The original cohort is immutable; a missing or unexpected hold fails.
$released = array_slice($argv, 2);
check(count($released) === count(array_unique($released)), 'duplicate released slug');
foreach ($released as $slug) { check(isset($slugs[$slug]), 'release outside original cohort'); }
$held = array_diff_key($slugs, array_fill_keys($released, true));
$visibleCount = $manifest['counts']['streams'] - count($held);
$read = static fn(string $path,string $method='GET') => $app->handle(new Request($method,'https','cf278796.cloudfree.jp','/holoscope'.$path));
foreach ($held as $slug => $id) {
    check(PublicationHold::has($slug), 'missing target: '.$slug);
    check($read('/streams/'.$slug.'/')->status() === 404, 'still public: '.$slug);
}
foreach ($released as $slug) {
    check(!PublicationHold::has($slug), 'reviewed target still held: '.$slug);
    $article = $read('/streams/'.$slug.'/');
    check($article->status() === 200, 'reviewed article unavailable: '.$slug);
    $payload = json_decode(file_get_contents($release.'/streams/'.$slug.'.json'), true, 32, JSON_THROW_ON_ERROR);
    check($payload['videoId'] === $slugs[$slug], 'released video identity mismatch');
    check(preg_match('/[\\x{3040}-\\x{30ff}\\x{3400}-\\x{9fff}]/u', $payload['title']) === 1, 'Japanese title missing');
    check(str_contains(html_entity_decode($article->body(), ENT_QUOTES, 'UTF-8'), $payload['title']), 'reviewed title not rendered');
}
check($read('/streams/fuwamoco-gp7gelaw0xu/', 'HEAD')->body()==='', 'HEAD body');
check($read('/streams/ninomae-inanis-0dkc5z4ncma/')->status()===200, 'normal article');
$search=$read('/streams/');
check($search->status()===200 && str_contains($search->body(), (string)$visibleCount.'件'), 'search count after hold');
foreach (['/feeds/all.xml','/feeds/streams.xml','/sitemaps/streams.xml'] as $path) {
    $resp=$read($path);
    check($resp->status()===200, 'xml unavailable: '.$path);
    foreach ($held as $slug=>$unused) {check(!str_contains($resp->body(),'/streams/'.$slug.'/'), 'XML leak: '.$slug);}
}
check($read('/')->status()===200, 'home');
echo "PASS: ".count($held)." held + ".count($released)." released routes, HEAD, normal article, search, RSS, sitemap, home\n";
