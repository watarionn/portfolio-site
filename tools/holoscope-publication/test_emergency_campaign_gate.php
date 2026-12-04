<?php
declare(strict_types=1);
// Run with an isolated copy of the real gate. Only a disposable test key is
// substituted; never read or use the Windows production signing key.
$source = $argv[1] ?? (__DIR__ . '/../../services/holoscope/public/app/Service/PublicationHold.php');
function check(bool $ok, string $label): void {
    if (!$ok) { throw new RuntimeException($label); }
    echo "PASS " . $label . "\n";
}
$code = file_get_contents($source);
preg_match('/private const STREAMS\s*=\s*\[(.*?)\];/s', $code, $m);
preg_match_all("/'([a-z0-9-]+)' => '([A-Za-z0-9_-]{11})'/", $m[1], $rows, PREG_SET_ORDER);
check(count($rows) === 470, 'exact remaining static scope');
$keys = array_column($rows, 2, 1);
check(!in_array('3Cb4IjPIxtw', $keys, true) && !in_array('__YRk8gLRLc', $keys, true), 'two baseline articles outside hold');
$testKey = openssl_pkey_new(['private_key_bits' => 3072, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
check($testKey !== false, 'ephemeral RSA key');
$pub = openssl_pkey_get_details($testKey)['key'];
$code = preg_replace("/private const CAMPAIGN_PUBLIC_KEY_B64 = '[A-Za-z0-9+\\/=]+';/", "private const CAMPAIGN_PUBLIC_KEY_B64 = '" . base64_encode($pub) . "';", $code, 1, $replacements);
check($replacements === 1, 'replace only public key in isolated fixture');
$tmp = sys_get_temp_dir() . '/holo-campaign-' . bin2hex(random_bytes(10));
mkdir($tmp, 0700);
$root = $tmp . '/20261204-120000-auto-1241';
mkdir($root . '/streams', 0700, true);
file_put_contents($tmp . '/Gate.php', $code);
require $tmp . '/Gate.php';
use HoloScope\Service\PublicationHold as Hold;
$slugs = array_keys($keys);
$a = $slugs[0]; $b = $slugs[1];
$article = json_encode(['videoId'=>$keys[$a],'slug'=>$a,'publicationStatus'=>'published','title'=>'日本語の記事']);
file_put_contents($root . '/streams/' . $a . '.json', $article);
$grant = ['video_id'=>$keys[$a],'packet_sha256'=>str_repeat('a',64),'export_sha256'=>hash('sha256',$article),'proof_release'=>'20261204-110000-auto-1241'];
$payload = ['schema'=>'holoscope-ja-campaign-grants-v1','scope'=>'4b16d7c0ee9ac93d568b53e2f7f82ea143f319f2636b72f4b3ea33e505bbbb46','grants'=>[$a=>$grant],'finished'=>false];
function signed(array $p, $key): string {
    $body = json_encode($p, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if (!openssl_sign($body,$signature,$key,OPENSSL_ALGO_SHA256)) { throw new RuntimeException('sign'); }
    return json_encode(['payload'=>base64_encode($body),'signature'=>base64_encode($signature)], JSON_THROW_ON_ERROR);
}
function install(string $root, string $raw, bool $validManifest=true): void {
    file_put_contents($root.'/emergency-ja-verified.json',$raw);
    file_put_contents($root.'/release-manifest.json',json_encode(['releaseId'=>basename($root),'files'=>[['path'=>'emergency-ja-verified.json','sha256'=>$validManifest ? hash('sha256',$raw) : str_repeat('0',64)]]]));
    Hold::setReleaseRoot($root);
}
Hold::setReleaseRoot($root);
check(Hold::has($a) && Hold::has($b), 'missing registry fails closed');
$raw = signed($payload,$testKey);
install($root,$raw);
check(!Hold::has($a) && Hold::has($b), 'valid one-ID grant');
check(!Hold::holdsCard(['videoId'=>$keys[$a]]) && Hold::holdsCard(['videoId'=>$keys[$b]]),'card video ID');
check(!Hold::holdsCard(['uid'=>'str_'.strtolower($keys[$a])]) && Hold::holdsCard(['uid'=>'str_'.strtolower($keys[$b])]),'card UID');
check(!Hold::holdsPath('/streams/'.$a.'/') && Hold::holdsPath('/streams/'.$b.'/'),'detail route');
$doc=Hold::filterDocument(['count'=>2,'items'=>[['slug'=>$a],['slug'=>$b]]]);
check($doc['count']===1 && count($doc['items'])===1 && $doc['items'][0]['slug']===$a,'list filtering');
install($root,$raw,false);
check(Hold::has($a),'manifest mismatch');
$env=json_decode($raw,true);
$env['signature']=base64_encode(str_repeat("\0",384));
install($root,json_encode($env));
check(Hold::has($a),'invalid signature');
$bad=$payload;$bad['scope']=str_repeat('b',64);install($root,signed($bad,$testKey));
check(Hold::has($a),'wrong scope');
$bad=$payload;$bad['grants']['outside-cohort']=$grant;install($root,signed($bad,$testKey));
check(Hold::has($a),'outside cohort fails all closed');
$bad=$payload;$bad['grants'][$a]['video_id']=$keys[$b];install($root,signed($bad,$testKey));
check(Hold::has($a),'wrong article identity');
$bad=$payload;$bad['finished']=true;install($root,signed($bad,$testKey));
check(Hold::has($a),'premature completion');
file_put_contents($root.'/streams/'.$a.'.json',$article.' ');
install($root,$raw);
check(Hold::has($a),'changed content remains hidden');
file_put_contents($root.'/streams/'.$a.'.json',$article);
install($root,$raw);
check(!Hold::has($a),'valid content restores only exact grant');
$finished=$payload;$finished['finished']=true;
foreach ($keys as $slug=>$vid) {
    $finished['grants'][$slug]=array_replace($grant,['video_id'=>$vid]);
}
install($root,signed($finished,$testKey));
check(!Hold::has($a) && !Hold::has($b) && !Hold::holdsCard(['videoId'=>$keys[$b]]),'signed final certificate exhausts scope');
// Test fixtures only, never touch any original release or production key.
echo "CAMPAIGN_GATE_TEST_PASS\n";
