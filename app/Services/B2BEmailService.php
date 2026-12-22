<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class B2BEmailService
{
    /**
     * Tuma email ya meeting request
     */
    public function sendMeetingRequest($targetCompanyID, $requesterCompanyName, $message, $meetingId)
    {
        $target = DB::table('companies')->where('companyID', $targetCompanyID)->first();
        if (!$target || !$target->companyEmail) {
            return false;
        }

        try {
            Mail::raw(
                "Habari {$target->companyName},\n\n" .
                "{$requesterCompanyName} ameomba kukutana nawe kupitia mfumo wa B2B.\n\n" .
                "Ujumbe: {$message}\n\n" .
                "Bonyeza kiungo hiki kuona maelezo zaidi:\n" .
                route('exhibitor.b2b.view-meeting', $meetingId) . "\n\n" .
                "Ahsante,\nTANTRADE B2B Team",
                function ($mail) use ($target) {
                    $mail->to($target->companyEmail)
                        ->subject('New B2B Meeting Request');
                }
            );
            return true;
        } catch (\Exception $e) {
            \Log::error('B2B email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Tuma email ya subscription activated
     */
    public function sendSubscriptionActivated($companyID, $tier, $expiresAt)
    {
        $company = DB::table('companies')->where('companyID', $companyID)->first();
        if (!$company || !$company->companyEmail) {
            return false;
        }

        $tierName = ucfirst(strtolower($tier));
        $expires = \Carbon\Carbon::parse($expiresAt)->format('d M Y');

        try {
            Mail::raw(
                "Habari {$company->companyName},\n\n" .
                "Subscription yako ya B2B ({$tierName}) imefanikiwa!\n\n" .
                "Inaisha: {$expires}\n\n" .
                "Unaweza kuanza kutumia huduma zote za B2B sasa.\n\n" .
                "Ahsante,\nTANTRADE B2B Team",
                function ($mail) use ($company) {
                    $mail->to($company->companyEmail)
                        ->subject('B2B Subscription Activated');
                }
            );
            return true;
        } catch (\Exception $e) {
            \Log::error('B2B email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Tuma email ya meeting response (accept/decline)
     */
    public function sendMeetingResponse($requesterCompanyID, $targetCompanyName, $action, $meetingId)
    {
        $requester = DB::table('companies')->where('companyID', $requesterCompanyID)->first();
        if (!$requester || !$requester->companyEmail) {
            return false;
        }

        $statusText = $action === 'ACCEPTED' ? 'imekubaliwa' : 'imekataliwa';

        try {
            Mail::raw(
                "Habari {$requester->companyName},\n\n" .
                "Ombi lako la kukutana na {$targetCompanyName} {$statusText}.\n\n" .
                "Bonyeza kiungo hiki kuona maelezo:\n" .
                route('exhibitor.b2b.view-meeting', $meetingId) . "\n\n" .
                "Ahsano,\nTANTRADE B2B Team",
                function ($mail) use ($requester) {
                    $mail->to($requester->companyEmail)
                        ->subject('B2B Meeting Response');
                }
            );
            return true;
        } catch (\Exception $e) {
            \Log::error('B2B email error: ' . $e->getMessage());
            return false;
        }
    }
}