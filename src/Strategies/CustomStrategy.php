<?php

declare(strict_types=1);

namespace Farzai\ThaiSlug\Strategies;

use Farzai\ThaiSlug\Traits\ThaiCharacterMappings;

/**
 * Custom transliteration strategy
 *
 * Allows for custom mapping rules and user-defined transliteration patterns.
 * Provides flexibility for specific use cases or domain requirements.
 */
class CustomStrategy extends AbstractStrategy
{
    use ThaiCharacterMappings;

    /** @var array<string, string> */
    private array $customMapping = [];

    /**
     * @param  array<string, mixed>  $options
     */
    public function __construct(array $options = [])
    {
        parent::__construct($options);

        // Apply custom mapping from options (moved from validateOptions to fix side-effect)
        if (isset($options['custom_mapping']) && is_array($options['custom_mapping'])) {
            /** @var array<string, string> $mapping */
            $mapping = $options['custom_mapping'];
            $this->customMapping = $mapping;
        }
    }

    public function getName(): string
    {
        return 'custom';
    }

    protected function doTransliterate(string $text): string
    {
        // Use custom mapping if provided, otherwise fall back to phonetic
        $mapping = $this->customMapping !== [] ? $this->customMapping : $this->getDefaultMapping();

        $text = strtr($text, $mapping);

        // Clean up multiple spaces and normalize
        return $this->normalizeWhitespace($text);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getDefaultOptions(): array
    {
        return [
            'custom_mapping' => [],
            'fallback_to_phonetic' => true,
        ];
    }

    /**
     * Validate options without side effects
     *
     * @param  array<string, mixed>  $options
     */
    public function validateOptions(array $options): bool
    {
        $validKeys = ['custom_mapping', 'fallback_to_phonetic'];

        foreach (array_keys($options) as $key) {
            if (! in_array($key, $validKeys, true)) {
                return false;
            }
        }

        // Validate custom mapping type if provided
        if (isset($options['custom_mapping']) && ! is_array($options['custom_mapping'])) {
            return false;
        }

        return true;
    }

    /**
     * Get default phonetic mapping for fallback
     *
     * @return array<string, string>
     */
    private function getDefaultMapping(): array
    {
        // Combine all character maps for fallback
        return array_merge(
            self::getConsonantMap(),
            self::getBaseVowelMap(),
            self::getDigitMap()
        );
    }
}
