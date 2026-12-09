<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Classification of how a visitor arrived at the site.
 *
 * Parsed from the HTTP referrer and UTM parameters at collection time
 * so the dashboard can aggregate without re-deriving channels.
 */
enum TrafficSource: string
{
    case DIRECT = 'direct';
    case ORGANIC = 'organic';
    case SOCIAL = 'social';
    case REFERRAL = 'referral';
    case PAID = 'paid';
    case EMAIL = 'email';

    /**
     * Get display label for this traffic source.
     */
    public function label(): string
    {
        return match ($this) {
            self::DIRECT => 'Direct',
            self::ORGANIC => 'Organic Search',
            self::SOCIAL => 'Social',
            self::REFERRAL => 'Referral',
            self::PAID => 'Paid',
            self::EMAIL => 'Email',
        };
    }
}
