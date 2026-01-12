<?php

declare(strict_types=1);

namespace Farzai\ThaiSlug\Traits;

/**
 * Shared Thai character mappings for transliteration strategies
 *
 * Provides common consonant, vowel, and digit mappings used by all strategies.
 * This eliminates code duplication across strategy implementations.
 */
trait ThaiCharacterMappings
{
    /**
     * Get Thai consonant to Latin character mapping
     *
     * @return array<string, string>
     */
    protected static function getConsonantMap(): array
    {
        return [
            'ก' => 'k', 'ข' => 'kh', 'ฃ' => 'kh', 'ค' => 'kh', 'ฅ' => 'kh', 'ฆ' => 'kh',
            'ง' => 'ng', 'จ' => 'ch', 'ฉ' => 'ch', 'ช' => 'ch', 'ซ' => 's', 'ฌ' => 'ch',
            'ญ' => 'y', 'ฎ' => 'd', 'ฏ' => 't', 'ฐ' => 'th', 'ฑ' => 'th', 'ฒ' => 'th',
            'ณ' => 'n', 'ด' => 'd', 'ต' => 't', 'ถ' => 'th', 'ท' => 'th', 'ธ' => 'th',
            'น' => 'n', 'บ' => 'b', 'ป' => 'p', 'ผ' => 'ph', 'ฝ' => 'f', 'พ' => 'ph',
            'ฟ' => 'f', 'ภ' => 'ph', 'ม' => 'm', 'ย' => 'y', 'ร' => 'r', 'ล' => 'l',
            'ว' => 'w', 'ศ' => 's', 'ษ' => 's', 'ส' => 's', 'ห' => 'h', 'ฬ' => 'l',
            'อ' => '', 'ฮ' => 'h',
        ];
    }

    /**
     * Get Thai digit to Arabic digit mapping
     *
     * @return array<string, string>
     */
    protected static function getDigitMap(): array
    {
        return [
            '๐' => '0', '๑' => '1', '๒' => '2', '๓' => '3', '๔' => '4',
            '๕' => '5', '๖' => '6', '๗' => '7', '๘' => '8', '๙' => '9',
        ];
    }

    /**
     * Get base Thai vowel and tone mark to Latin mapping
     *
     * This is the base mapping used by Phonetic and Custom strategies.
     * Royal strategy extends this with additional characters.
     *
     * @return array<string, string>
     */
    protected static function getBaseVowelMap(): array
    {
        return [
            'ะ' => 'a', 'า' => 'a', 'ิ' => 'i', 'ี' => 'i', 'ึ' => 'ue', 'ื' => 'ue',
            'ุ' => 'u', 'ู' => 'u', 'เ' => 'e', 'แ' => 'ae', 'โ' => 'o', 'ใ' => 'ai',
            'ไ' => 'ai', 'ำ' => 'am', 'ๅ' => '', 'ๆ' => '', '่' => '', '้' => '',
            '๊' => '', '๋' => '', '์' => '', 'ั' => 'a',
        ];
    }

    /**
     * Normalize whitespace in text
     *
     * Common cleanup operation used by all strategies after transliteration.
     */
    protected function normalizeWhitespace(string $text): string
    {
        $text = preg_replace('/\s+/', ' ', $text) ?? $text;

        return trim($text);
    }
}
