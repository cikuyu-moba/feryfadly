<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class FeedService
{
    /**
     * Get the latest 3 articles from Tax Advisory Partners category feed.
     */
    public function getLatestArticles(): array
    {
        // Try getting from cache
        if (Cache::has('tax_articles')) {
            return Cache::get('tax_articles');
        }

        try {
            // Try fetching WP RSS category feed
            $response = Http::timeout(5)->get('https://www.taxadvisory-partners.com/category/artikel/feed/');
            
            if ($response->successful()) {
                $xml = simplexml_load_string($response->body());
                if ($xml && isset($xml->channel->item)) {
                    $articles = [];
                    $count = 0;
                    foreach ($xml->channel->item as $item) {
                        if ($count >= 3) break;
                        
                        $title = (string) $item->title;
                        $link = (string) $item->link;
                        $pubDate = (string) $item->pubDate;
                        
                        // Parse description or content to get text snippet
                        $description = strip_tags((string) $item->description);
                        if (strlen($description) > 150) {
                            $description = substr($description, 0, 147) . '...';
                        }
                        
                        // Extract image from description/content if any, or use a placeholder
                        $imageUrl = null;
                        if (preg_match('/<img[^>]+src="([^">]+)"/i', (string)$item->description, $matches)) {
                            $imageUrl = $matches[1];
                        } elseif (isset($item->children('content', true)->encoded)) {
                            $content = (string)$item->children('content', true)->encoded;
                            if (preg_match('/<img[^>]+src="([^">]+)"/i', $content, $matches)) {
                                $imageUrl = $matches[1];
                            }
                        }
                        
                        if (!$imageUrl) {
                            // Default nice tax-related Unsplash image placeholder
                            $placeholders = [
                                'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=600&q=80'
                            ];
                            $imageUrl = $placeholders[$count] ?? $placeholders[0];
                        }
                        
                        $articles[] = [
                            'title' => $title,
                            'link' => $link,
                            'date' => date('d M Y', strtotime($pubDate)),
                            'image' => $imageUrl,
                            'description' => $description
                        ];
                        $count++;
                    }
                    
                    if (!empty($articles)) {
                        Cache::put('tax_articles', $articles, 3600); // Cache successful result for 1 hour
                        return $articles;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to fetch RSS feed: ' . $e->getMessage());
        }
        
        // Fallback default mock articles if offline or fail
        return [
            [
                'title' => 'Panduan Lengkap Kepatuhan Pajak Badan di Indonesia',
                'link' => 'https://www.taxadvisory-partners.com/category/artikel/',
                'date' => date('d M Y'),
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80',
                'description' => 'Bagaimana perusahaan Anda menghadapi peraturan perpajakan terbaru tahun ini? Berikut poin penting yang harus diperhatikan.'
            ],
            [
                'title' => 'Tips Mengoptimalkan Pajak Pribadi Secara Legal',
                'link' => 'https://www.taxadvisory-partners.com/category/artikel/',
                'date' => date('d M Y', strtotime('-3 days')),
                'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
                'description' => 'Cara memanfaatkan pengurangan pajak dan insentif yang sah dari pemerintah untuk menurunkan beban pajak tahunan Anda.'
            ],
            [
                'title' => 'Reformasi Perpajakan dan Dampaknya Bagi Pelaku Bisnis',
                'link' => 'https://www.taxadvisory-partners.com/category/artikel/',
                'date' => date('d M Y', strtotime('-7 days')),
                'image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=600&q=80',
                'description' => 'Analisis mendalam mengenai undang-undang perpajakan baru dan langkah mitigasi yang harus disiapkan oleh bisnis.'
            ]
        ];
    }
}
