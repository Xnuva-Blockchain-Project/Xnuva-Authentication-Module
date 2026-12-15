<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/ArithmeticChallenge.php';
use Xnuva\Authentication\ArithmeticChallenge as C;
session_start();
function expect(bool $condition,string $label):void {
    if(!$condition)throw new RuntimeException('FAIL: '.$label);
}
function solve(string $question):string {
    [$a,$op,$b]=explode(' ',$question);
    return (string)match($op){'+'=>((int)$a+(int)$b),'−'=>((int)$a-(int)$b),'×'=>((int)$a*(int)$b)};
}
expect(!C::consume('login','1'),'missing challenge');
for($i=0;$i<50;$i++){
    $answer=solve(C::issue('login'));
    expect(C::consume('login',$answer),'correct answer');
    expect(!C::consume('login',$answer),'single use');
}
$answer=solve(C::issue('login'));
expect(!C::consume('registration',$answer),'purpose isolation');
expect(C::consume('login',$answer),'other purpose cannot consume login');
$answer=solve(C::issue('registration'));
expect(!C::consume('registration','999'),'wrong answer');
expect(!C::consume('registration',$answer),'wrong answer consumes challenge');
$answer=solve(C::issue('registration'));
$_SESSION['xnuva_auth_arithmetic_challenges']['registration']['issued']=time()-601;
expect(!C::consume('registration',$answer),'expired');
$answer=solve(C::issue('login'));
expect(!C::consume('login',[$answer]),'non-string answer refused');
expect(!C::consume('login',$answer),'malformed response consumes challenge');
$answer=solve(C::issue('login'));
$_SESSION=[];
expect(!C::consume('login',$answer),'session isolation');
$answer=solve(C::issue('registration'));
expect(C::consume('registration',$answer),'registration success');
$answer=solve(C::issue('login'));
$_SESSION['xnuva_auth_arithmetic_challenges']['login']['issued']=time()+1;
expect(!C::consume('login',$answer),'future timestamp refused');
$answer=solve(C::issue('login'));
expect(!C::consume('login',null),'missing response refused');
expect(!C::consume('login',$answer),'missing response consumes challenge');
try { C::issue('other'); throw new RuntimeException('FAIL: unknown purpose accepted'); }
catch (InvalidArgumentException $e) {}
session_destroy();
expect(!C::consume('login','1'),'inactive session fails closed');
echo "PASS: native arithmetic challenge, purpose isolation, expiry and single use\n";
