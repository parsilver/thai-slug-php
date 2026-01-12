<?php

declare(strict_types=1);

namespace Farzai\ThaiSlug\Strategies;

use Farzai\ThaiSlug\Traits\ThaiCharacterMappings;

/**
 * Royal Institute transliteration strategy
 *
 * Follows the official Royal Institute of Thailand transliteration standards.
 * This approach prioritizes consistency with official Thai romanization.
 */
class RoyalStrategy extends AbstractStrategy
{
    use ThaiCharacterMappings;

    public function getName(): string
    {
        return 'royal';
    }

    protected function doTransliterate(string $text): string
    {
        // Convert Thai digits
        $text = strtr($text, self::getDigitMap());

        // Convert consonants (Royal Institute system)
        $text = strtr($text, self::getConsonantMap());

        // Convert vowels and tone marks (Royal has additional character)
        $text = strtr($text, $this->getRoyalVowelMap());

        // Clean up multiple spaces and normalize
        return $this->normalizeWhitespace($text);
    }

    /**
     * Get Royal Institute vowel map with additional characters
     *
     * Royal Institute standard includes the '็' character mapping
     * that is not present in the base phonetic mapping.
     *
     * @return array<string, string>
     */
    private function getRoyalVowelMap(): array
    {
        return array_merge(self::getBaseVowelMap(), [
            '็' => '', // Mai Taikhu - Royal Institute specific
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getDefaultOptions(): array
    {
        return [
            'strict_royal' => true,
            'preserve_diacritics' => false,
        ];
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function validateOptions(array $options): bool
    {
        $validKeys = ['strict_royal', 'preserve_diacritics'];

        foreach (array_keys($options) as $key) {
            if (! in_array($key, $validKeys, true)) {
                return false;
            }
        }

        return true;
    }
}
