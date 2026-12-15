<?php
declare(strict_types=1);
namespace Xnuva\Authentication;
final class RecoveryCodes
{
    public const COUNT=8;
    /** 128 bits per code; plaintext belongs only to the immediate private response. */
    public static function generate():array
    {
        $codes=[];
        while(count($codes)<self::COUNT){
            $raw=bin2hex(random_bytes(16));
            $code=implode('-',str_split($raw,8));
            $codes[$code]=self::digest($code);
        }
        return $codes;
    }
    public static function digest(string $code):string
    {
        $code=strtolower(trim($code));
        if(!preg_match('/\A(?:[a-f0-9]{32}|[a-f0-9]{8}(?:-[a-f0-9]{8}){3})\z/',$code))
            throw new \InvalidArgumentException('Invalid recovery code');
        return hash('sha256','xnuva-recovery-v1:'.str_replace('-','',$code));
    }
}
