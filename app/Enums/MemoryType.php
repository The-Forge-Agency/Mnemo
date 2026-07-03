<?php

namespace App\Enums;

enum MemoryType: string
{
    case Decision = 'decision';
    case Convention = 'convention';
    case Preference = 'preference';
    case Todo = 'todo';
    case Reference = 'reference';
    case Fact = 'fact';

    public function label(): string
    {
        return match ($this) {
            self::Decision => 'décision',
            self::Convention => 'convention',
            self::Preference => 'préférence',
            self::Todo => 'todo',
            self::Reference => 'référence',
            self::Fact => 'fait projet',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::Decision => 'Décisions',
            self::Convention => 'Conventions',
            self::Preference => 'Préférences',
            self::Todo => 'TODO',
            self::Reference => 'Références',
            self::Fact => 'Faits projet',
        };
    }

    /**
     * Tailwind classes for the type badge, mapped to design tokens only.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Decision => 'text-type-decision bg-type-decision/12',
            self::Convention => 'text-type-convention bg-type-convention/12',
            self::Preference => 'text-type-preference bg-type-preference/15',
            self::Todo => 'text-type-todo bg-type-todo/12',
            self::Reference => 'text-ink-alt bg-ink-alt/12',
            self::Fact => 'text-ink bg-ink/8',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Decision => 'An architectural or product decision and its rationale',
            self::Convention => 'A code or workflow convention to follow',
            self::Preference => 'A user preference about how to work',
            self::Todo => 'Something to do later',
            self::Reference => 'A pointer to an external resource (URL, doc, ticket)',
            self::Fact => 'A durable fact about the project',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
