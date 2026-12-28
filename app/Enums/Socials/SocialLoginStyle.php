<?php

namespace App\Enums\Socials;

enum SocialLoginStyle: string
{
    case DEFAULT = 'default';
    case STANDARD = 'standard';
    case CLEAR = 'clear';

    public function label(): string
    {
        return match ($this) {
            self::DEFAULT => 'Default',
            self::STANDARD => 'Standard',
            self::CLEAR => 'Clear',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::DEFAULT => 'Full width brand colored buttons for each provider.',
            self::STANDARD => 'Full width light buttons with provider icons.',
            self::CLEAR => 'Compact row of icon-only provider buttons.',
        };
    }

    /**
     * @return array<int, self>
     */
    public static function options(): array
    {
        return self::cases();
    }
}
