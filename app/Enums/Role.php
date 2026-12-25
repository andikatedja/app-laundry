<?php

namespace App\Enums;

enum Role: int
{
    case Admin = 1;
    case Member = 2;

    /**
     * Name of the route this role lands on after logging in.
     */
    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.index',
            self::Member => 'member.index',
        };
    }
}
