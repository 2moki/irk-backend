<?php

declare(strict_types=1);

namespace App\Enums;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';
    public function label(): string
    {
        return __('genders.' . $this->value);
    }
}
