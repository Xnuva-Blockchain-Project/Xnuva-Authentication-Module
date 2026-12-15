<?php
declare(strict_types=1);
namespace Xnuva\Authentication;
final class UsernamePolicy
{
    public static function normalize(string $name):string
    {
        $name=strtolower(trim($name));
        if(!preg_match('/\A[a-z][a-z0-9_-]{2,31}\z/',$name)
            ||in_array($name,['admin','administrator','root','system','support','moderator','postmaster','webmaster'],true))
            throw new \InvalidArgumentException('Choose a valid username');
        return $name;
    }
}
