<?php

namespace App\Attributes;

#[\Attribute]
class Model
{
    public function __construct(
        public string $modelClass
    ) {}
}

