<?php
declare(strict_types=1);
foreach(['UsernamePolicy','PasswordSecurity','RecoveryCodes','AttemptKeys'] as $c)require dirname(__DIR__)."/src/$c.php";
use Xnuva\Authentication\{UsernamePolicy,PasswordSecurity,RecoveryCodes,AttemptKeys};
function ck(bool $v,string $m):void{if(!$v)throw new RuntimeException($m);}
function refuses(callable $fn):void{try{$fn();}catch(InvalidArgumentException $e){return;}throw new RuntimeException('Invalid value accepted');}
ck(UsernamePolicy::normalize('  Test_User  ')==='test_user','canonical identity');
foreach(['admin','a@b.com','ab','a b','éclair','root'] as $v)refuses(fn()=>UsernamePolicy::normalize($v));
$hash=PasswordSecurity::hash('test-password-123','test-password-123');
ck(password_verify('test-password-123',$hash),'password verification');
refuses(fn()=>PasswordSecurity::hash('test-password-123','wrong'));
refuses(fn()=>PasswordSecurity::hash('short','short'));
refuses(fn()=>PasswordSecurity::hash(str_repeat('x',73),str_repeat('x',73)));
$codes=RecoveryCodes::generate();ck(count($codes)===8&&count(array_unique($codes))===8,'eight distinct codes');
foreach($codes as $code=>$digest){ck(RecoveryCodes::digest(strtoupper(str_replace('-','',$code)))===$digest,'canonical recovery digest');ck($code!==$digest,'no plaintext digest');}
refuses(fn()=>RecoveryCodes::digest('wrong'));
ck(AttemptKeys::network('192.0.2.1')[1]===AttemptKeys::network('192.0.2.254')[1],'IPv4 prefix');
ck(AttemptKeys::network('2001:db8:1:2::1')[1]===AttemptKeys::network('2001:db8:1:2::2')[1],'IPv6 prefix');
ck(AttemptKeys::network('::ffff:192.0.2.1')===AttemptKeys::network('192.0.2.1'),'mapped IPv4');
refuses(fn()=>AttemptKeys::network('bad'));
ck(AttemptKeys::digest(str_repeat('x',32),'signup','ip:a')!==AttemptKeys::digest(str_repeat('x',32),'recovery','ip:a'),'scope separation');
echo "PASS: native identity, password, recovery and network throttle primitives\n";
