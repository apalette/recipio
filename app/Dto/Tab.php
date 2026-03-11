<?php

namespace App\Dto;

class Tab
{
    public function __construct(
        public string $name,
        public string $url,
        public bool   $current = false
    )
    {
    }
}
