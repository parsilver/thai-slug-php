<?php

declare(strict_types=1);

namespace Farzai\ThaiSlug\Strategies;

use Farzai\ThaiSlug\Traits\ThaiCharacterMappings;

/**
 * Phonetic transliteration strategy
 *
 * Uses natural pronunciation-based mapping for converting Thai to Latin.
 * This approach prioritizes readability and pronunciation accuracy.
 */
class PhoneticStrategy extends AbstractStrategy
{
    use ThaiCharacterMappings;

    public function getName(): string
    {
        return 'phonetic';
    }

    protected function doTransliterate(string $text): string
    {
        // Convert Thai digits
        $text = strtr($text, self::getDigitMap());

        // Convert consonants
        $text = strtr($text, self::getConsonantMap());

        // Convert vowels and tone marks
        $text = strtr($text, self::getBaseVowelMap());

        // Clean up multiple spaces and normalize
        return $this->normalizeWhitespace($text);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getDefaultOptions(): array
    {
        return [
            'preserve_tone_marks' => false,
            'preserve_digits' => true,
        ];
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function validateOptions(array $options): bool
    {
        // Validate specific phonetic options
        $validKeys = ['preserve_tone_marks', 'preserve_digits'];

        foreach (array_keys($options) as $key) {
            if (! in_array($key, $validKeys, true)) {
                return false;
            }
        }

        return true;
    }
}
