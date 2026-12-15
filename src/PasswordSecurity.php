<?php
declare(strict_types=1);
namespace Xnuva\Authentication;
final class PasswordSecurity
{
    public static function hash(string $password,string $confirmation):string
    {
        if(strlen($password)<12||strlen($password)>72||str_contains($password,"\0")||!hash_equals($password,$confirmation))
            throw new \InvalidArgumentException('Password requirements not met');
        return password_hash($password,PASSWORD_DEFAULT);
    }
}
