<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class B2BMatchingService
{
    /**
     * Pata matches zilizopangwa kwa score (0-100)
     */
    public function findMatches($company, $limit = 100)
    {
        $mySectors = DB::table('company_sectors')
            ->where('companyID', $company->companyID)
            ->pluck('sectorID')
            ->toArray();

        if (empty($mySectors)) {
            return collect();
        }

        $companiesWithSectors = DB::table('company_sectors as cs')
            ->join('companies', 'cs.companyID', '=', 'companies.companyID')
            ->whereIn('cs.sectorID', $mySectors)
            ->where('cs.companyID', '!=', $company->companyID)
            ->where('companies.status', 1)
            ->select('companies.*', 'cs.sectorID as matched_sector')
            ->get()
            ->groupBy('companyID');

        $scored = [];

        foreach ($companiesWithSectors as $companyID => $rows) {
            $other = $rows->first();
            $otherSectors = $rows->pluck('matched_sector')->unique()->toArray();

            $score = $this->calculateScore($company, $other, $mySectors, $otherSectors);

            $scored[] = (object) [
                'companyID' => $other->companyID,
                'companyName' => $other->companyName,
                'companyEmail' => $other->companyEmail,
                'country' => $other->country,
                'region' => $other->region,
                'council' => $other->council,
                'institution_type' => $other->institution_type,
                'originality' => $other->originality,
                'common_sectors' => $otherSectors,
                'score' => $score,
                'match_level' => $this->getMatchLevel($score),
            ];
        }

        // Check featured status kwa kila company
        foreach ($scored as &$match) {
            $hasFeatured = DB::table('b2b_subscriptions')
                ->where('companyID', $match->companyID)
                ->where('payment_status', 'PAID')
                ->where('tier', 'ENTERPRISE')
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->exists();
            $match->is_featured = $hasFeatured;
        }

        // Sort: featured first, kisha score
        usort($scored, function ($a, $b) {
            if ($a->is_featured && !$b->is_featured) return -1;
            if (!$a->is_featured && $b->is_featured) return 1;
            return $b->score <=> $a->score;
        });

        return collect($scored)->take($limit);
    }

    private function calculateScore($company, $other, $mySectors, $otherSectors)
    {
        $score = 0;

        $commonSectors = array_intersect($mySectors, $otherSectors);
        $sectorScore = min(count($commonSectors) * 30, 60);
        $score += $sectorScore;

        if (!empty($company->country) && !empty($other->country)
            && strcasecmp($company->country, $other->country) === 0) {
            $score += 20;
        }

        if (!empty($company->institution_type) && !empty($other->institution_type)
            && $company->institution_type === $other->institution_type) {
            $score += 10;
        }

        if (!empty($company->region) && !empty($other->region)
            && strcasecmp($company->region, $other->region) === 0) {
            $score += 10;
        }

        return min($score, 100);
    }

    public function getMatchLevel($score)
    {
        if ($score >= 80) return 'EXCELLENT';
        if ($score >= 60) return 'GOOD';
        if ($score >= 40) return 'FAIR';
        return 'LOW';
    }
}