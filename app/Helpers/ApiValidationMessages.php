<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Exceptions\BusinessValidationException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ApiValidationMessages
{
    public static function forException(ValidationException $exception): array
    {
        if ($exception instanceof BusinessValidationException) {
            return [
                $exception->field => ResponseHelper::message($exception->translationKey, $exception->replacements),
            ];
        }

        $validator = clone $exception->validator;
        $translator = clone $validator->getTranslator();
        $validator->setTranslator($translator);
        $failed = $validator->failed();
        $details = [];

        // Render the recorded rule failures without repeating validation or database lookups.
        foreach (array_keys($exception->errors()) as $field) {
            $fieldRules = $failed[$field] ?? [];
            $messages = [];

            foreach (['ar', 'en'] as $locale) {
                $translator->setLocale($locale);
                $localized = [];

                foreach ($fieldRules as $rule => $parameters) {
                    $key = 'validation.'.Str::snake($rule);
                    $line = $translator->get($key, [], $locale, false);

                    if (is_array($line)) {
                        $value = $validator->getValue($field);
                        $type = match (true) {
                            $validator->hasRule($field, ['Numeric', 'Integer', 'Decimal']) => 'numeric',
                            $value instanceof UploadedFile => 'file',
                            is_array($value) => 'array',
                            default => 'string',
                        };
                        $line = $line[$type] ?? $key;
                    }

                    if ($line === $key) {
                        $line = $translator->get('api.invalid_field');
                    }

                    $localized[] = $validator->makeReplacements($line, $field, $rule, $parameters);
                }

                if ($localized === []) {
                    $localized[] = $validator->makeReplacements($translator->get('api.invalid_field'), $field, '', []);
                }

                $messages[$locale] = implode(' ', $localized);
            }

            $details[$field] = $messages;
        }

        return $details;
    }
}
