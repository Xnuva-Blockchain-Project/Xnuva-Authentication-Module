<?php
declare(strict_types=1);
namespace Xnuva\Authentication;

/** Native, purpose-bound, single-use challenge. Requires an active server session. */
final class ArithmeticChallenge
{
    private const KEY='xnuva_auth_arithmetic_challenges';
    private const TTL=600;

    private static function purpose(string $purpose): void
    {
        if(!in_array($purpose,['login','registration','recovery'],true))throw new \InvalidArgumentException('Invalid challenge purpose');
    }

    public static function issue(string $purpose): string
    {
        self::purpose($purpose);
        if(session_status()!==PHP_SESSION_ACTIVE)throw new \RuntimeException('Session unavailable');
        $a=random_int(1,10);$b=random_int(1,10);
        switch(random_int(0,2)){
            case 0: $question="$a + $b";$answer=$a+$b;break;
            case 1: $high=max($a,$b);$low=min($a,$b);$question="$high − $low";$answer=$high-$low;break;
            default: $question="$a × $b";$answer=$a*$b;
        }
        $_SESSION[self::KEY][$purpose]=['answer'=>(string)$answer,'issued'=>time()];
        return $question;
    }

    public static function consume(string $purpose,mixed $response): bool
    {
        self::purpose($purpose);
        if(session_status()!==PHP_SESSION_ACTIVE)return false;
        $challenge=$_SESSION[self::KEY][$purpose]??null;
        unset($_SESSION[self::KEY][$purpose]);
        if(!is_array($challenge)||!is_string($challenge['answer']??null)||!is_int($challenge['issued']??null)||!is_string($response))return false;
        $age=time()-$challenge['issued'];
        if($age<0||$age>self::TTL||strlen($response)>16)return false;
        $response=trim($response);
        return preg_match('/\A[0-9]{1,3}\z/',$response)===1&&hash_equals($challenge['answer'],$response);
    }
}
