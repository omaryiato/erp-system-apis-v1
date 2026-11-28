<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class BusinessValidationException extends ValidationException
{
    public string $field;

    public string $translationKey;

    public array $replacements;

    public static function forField(string $field, string $translationKey, array $replacements = []): self
    {
        $exception = self::withMessages([$field => trans($translationKey, $replacements, 'en')]);
        $exception->field = $field;
        $exception->translationKey = $translationKey;
        $exception->replacements = $replacements;

        return $exception;
    }
}
