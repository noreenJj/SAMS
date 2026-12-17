<?php

namespace App\Helpers\SAC;

class WhtRuleTypes
{
    /**
     * Get predefined WHT rule types.
     *
     * @return array
     */
    public static function all()
    {
        return [
            'LOCAL_COMPANY' => 'Local Company WHT',
            'LOCAL_INDIVIDUAL' => 'Local Individual WHT',
            'FOREIGN_COMPANY' => 'Foreign Company WHT',
            'FOREIGN_INDIVIDUAL' => 'Foreign Individual WHT',
            'GOVERNMENT' => 'Government WHT',
            'NGO' => 'NGO WHT',
            'OTHER' => 'Other',
        ];
    }

    /**
     * Get client types.
     *
     * @return array
     */
    public static function clientTypes()
    {
        return [
            'LOCAL' => 'Local',
            'FOREIGN' => 'Foreign',
            'GOVERNMENT' => 'Government',
        ];
    }

    /**
     * Get client categories.
     *
     * @return array
     */
    public static function clientCategories()
    {
        return [
            'INDIVIDUAL' => 'Individual',
            'COMPANY' => 'Company',
            'NGO' => 'NGO',
            'GOVERNMENT' => 'Government',
        ];
    }

    /**
     * Get applies to options.
     *
     * @return array
     */
    public static function appliesTo()
    {
        return [
            'ALL' => 'All',
            'BOOTHS' => 'Booths',
            'PAVILIONS' => 'Pavilions',
            'SERVICES' => 'Services',
            'SPONSORSHIPS' => 'Sponsorships',
        ];
    }
}