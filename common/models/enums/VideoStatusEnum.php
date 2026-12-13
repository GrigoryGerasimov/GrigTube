<?php

declare(strict_types=1);

namespace common\models\enums;

enum VideoStatusEnum: int
{
    case UNLISTED = 0;
    case PUBLISHED = 1;
    
    public static function getVideoStatuses()
    {
        return [
            self::UNLISTED->value => 'Unlisted',
            self::PUBLISHED->value => 'Published'
        ];
    }
}