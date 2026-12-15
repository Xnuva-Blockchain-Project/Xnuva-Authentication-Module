<?php
declare(strict_types=1);
namespace Xnuva\Authentication;
final class AttemptKeys
{
    /** Exact IP and network prefix, no trust in request headers. */
    public static function network(string $ip):array
    {
        $packed=@inet_pton($ip);
        if($packed===false)throw new \InvalidArgumentException('Invalid client address');
        if(strlen($packed)===16&&substr($packed,0,12)===str_repeat("\0",10)."\xff\xff")$packed=substr($packed,12);
        $prefix=substr($packed,0,strlen($packed)===4?3:8);
        return ['ip:'.bin2hex($packed),'prefix:'.bin2hex($prefix)];
    }
    public static function digest(string $secret,string $scope,string $key):string
    {
        if(strlen($secret)<32||!in_array($scope,['signup','recovery'],true))throw new \InvalidArgumentException('Invalid throttle configuration');
        return hash_hmac('sha256',$scope.':'.$key,$secret);
    }
}
