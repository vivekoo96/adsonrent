
<?php

namespace App\Services;

class ContentValidationService
{
    /**
     * Blacklisted words that should not appear in content
     */
    protected array $blacklistedWords = [
        'viagra', 'casino', 'gambling', 'porn', 'xxx', 'adult', 'escort',
        'crypto', 'bitcoin', 'forex', 'trading', 'investment opportunity',
        'make money fast', 'get rich quick', 'mlm', 'pyramid scheme',
        'free money', 'earn money online', 'work from home $',
        'click here', 'buy now', 'limited offer', 'act now',
        'congratulations', 'winner', 'lottery', 'prize'
    ];

    /**
     * Validate content for spam and quality issues
     */
    public function validate(string $content, int $minWords = 300): array
    {
        $errors = [];
        $warnings = [];
        $score = 100;

        // Strip HTML tags for validation
        $plainText = strip_tags($content);

        // 1. Minimum word count
        $wordCount = $this->countWords($plainText);
        if ($wordCount < $minWords) {
            $errors[] = "Description must be at least {$minWords} words. Current: {$wordCount} words.";
            $score -= 20;
        }

        // 2. ALL CAPS detection
        $capsPercentage = $this->calculateCapsPercentage($plainText);
        if ($capsPercentage > 30) {
            $errors[] = "Content contains too many capital letters ({$capsPercentage}%). Please use normal sentence case.";
            $score -= 15;
        }

        // 3. Blacklisted words check
        $blacklistHits = $this->checkBlacklistedWords($plainText);
        if (!empty($blacklistHits)) {
            $errors[] = "Content contains prohibited words: " . implode(', ', $blacklistHits);
            $score -= 30;
        }

        // 4. Keyword repetition / keyword stuffing detection
        $repetitionScore = $this->detectKeywordStuffing($plainText);
        if ($repetitionScore['is_stuffing']) {
            $warnings[] = "Possible keyword stuffing detected. Word '{$repetitionScore['word']}' appears {$repetitionScore['count']} times.";
            $score -= 15;
        }

        // 5. HTML detection (should not have raw HTML)
        if ($plainText !== $content && preg_match('/<[^>]+>/', $content)) {
            $errors[] = "HTML tags are not allowed in description. Please use plain text only.";
            $score -= 10;
        }

        // 6. Link detection in description
        $linkCount = $this->countLinks($plainText);
        if ($linkCount > 0) {
            $warnings[] = "Description contains {$linkCount} link(s). Links in description will be displayed as plain text.";
        }

        // 7. Phone number spam detection (multiple phone numbers)
        $phoneCount = $this->countPhoneNumbers($plainText);
        if ($phoneCount > 3) {
            $warnings[] = "Too many phone numbers detected ({$phoneCount}). This may appear spammy.";
            $score -= 5;
        }

        // 8. Email spam detection (multiple emails)
        $emailCount = $this->countEmails($plainText);
        if ($emailCount > 2) {
            $warnings[] = "Too many email addresses detected ({$emailCount}). This may appear spammy.";
            $score -= 5;
        }

        return [
            'is_valid' => empty($errors),
            'errors' => $errors,
            'warnings' => $warnings,
            'score' => max(0, $score),
            'word_count' => $wordCount,
            'metrics' => [
                'caps_percentage' => $capsPercentage,
                'link_count' => $linkCount,
                'phone_count' => $phoneCount,
                'email_count' => $emailCount,
            ]
        ];
    }

    /**
     * Count words in text
     */
    public function countWords(string $text): int
    {
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return count($words);
    }

    /**
     * Calculate percentage of uppercase characters
     */
    protected function calculateCapsPercentage(string $text): float
    {
        $letters = preg_replace('/[^a-zA-Z]/', '', $text);
        if (strlen($letters) === 0) {
            return 0;
        }

        $upperCount = preg_match_all('/[A-Z]/', $letters);
        return round(($upperCount / strlen($letters)) * 100, 1);
    }

    /**
     * Check for blacklisted words
     */
    protected function checkBlacklistedWords(string $text): array
    {
        $text = strtolower($text);
        $hits = [];

        foreach ($this->blacklistedWords as $word) {
            if (stripos($text, $word) !== false) {
                $hits[] = $word;
            }
        }

        return $hits;
    }

    /**
     * Detect keyword stuffing
     */
    protected function detectKeywordStuffing(string $text, int $threshold = 5): array
    {
        $text = strtolower($text);
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        // Filter out common words
        $stopWords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by', 'is', 'are', 'was', 'were', 'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would', 'could', 'should', 'may', 'might', 'must', 'shall', 'can', 'this', 'that', 'these', 'those', 'i', 'you', 'he', 'she', 'it', 'we', 'they', 'what', 'which', 'who', 'when', 'where', 'why', 'how', 'all', 'each', 'every', 'both', 'few', 'more', 'most', 'other', 'some', 'such', 'no', 'not', 'only', 'own', 'same', 'so', 'than', 'too', 'very', 'just', 'also', 'now', 'here', 'there', 'then', 'if', 'as', 'from', 'up', 'down', 'out', 'over', 'under', 'again', 'further', 'once'];
        
        $filteredWords = array_diff($words, $stopWords);
        $wordCounts = array_count_values($filteredWords);
        
        if (empty($wordCounts)) {
            return ['is_stuffing' => false, 'word' => null, 'count' => 0];
        }

        arsort($wordCounts);
        $topWord = array_key_first($wordCounts);
        $topCount = $wordCounts[$topWord];

        // If a single word appears more than threshold times or more than 3% of total words
        $percentage = ($topCount / max(count($filteredWords), 1)) * 100;
        
        if ($topCount > $threshold || $percentage > 3) {
            return ['is_stuffing' => true, 'word' => $topWord, 'count' => $topCount];
        }

        return ['is_stuffing' => false, 'word' => $topWord, 'count' => $topCount];
    }

    /**
     * Count links in text
     */
    protected function countLinks(string $text): int
    {
        return preg_match_all('/https?:\/\/[^\s]+/i', $text);
    }

    /**
     * Count phone numbers in text
     */
    protected function countPhoneNumbers(string $text): int
    {
        return preg_match_all('/[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}/', $text);
    }

    /**
     * Count email addresses in text
     */
    protected function countEmails(string $text): int
    {
        return preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $text);
    }

    /**
     * Sanitize content - remove HTML and normalize
     */
    public function sanitize(string $content): string
    {
        // Strip all HTML tags
        $content = strip_tags($content);
        
        // Remove any remaining HTML entities except basic ones
        $content = htmlspecialchars_decode($content, ENT_QUOTES);
        
        // Normalize whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        
        // Trim
        $content = trim($content);
        
        return $content;
    }

    /**
     * Process website URL - add nofollow and ugc
     */
    public function processWebsiteUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        // Ensure protocol
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    /**
     * Get blacklisted words list
     */
    public function getBlacklistedWords(): array
    {
        return $this->blacklistedWords;
    }

    /**
     * Add custom blacklisted words
     */
    public function addBlacklistedWords(array $words): void
    {
        $this->blacklistedWords = array_merge($this->blacklistedWords, $words);
        $this->blacklistedWords = array_unique($this->blacklistedWords);
    }
}
