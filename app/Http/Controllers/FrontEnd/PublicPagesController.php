<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\companies;
use App\Models\exhibition\exhibition_products;
use Illuminate\Http\Request;
use App\Models\exhibition\exhibitors;
use App\Models\sectors;
use App\Models\settings\events;
use App\Models\space\booths;
use App\Models\space\pavilions;
use App\Models\Tickets\VipTicketBenefit;
use App\Traits\VistorsTrait;

class PublicPagesController extends Controller
{
    use VistorsTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $this->Vistors($ip = $request->ip()); // save new vistor

        return view('FrontEnd.Public_Pages.expirience');
    }

    public function About_ditf(Request $request)
    {
        // $this->Vistors($ip = $request->ip()); // save new vistor

        $event = events::where('event_status', 1)->first();
        $sectors = sectors::orderBy('sectorName', 'ASC')->get();

        return view('FrontEnd.Public_Pages.AboutDITF', compact('sectors', 'event'));
    }

    public function ditf_map(Request $request)
    {
        $event = events::where('event_status', 1)->first();

        $pavilionRows = pavilions::leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->leftJoin('streets', 'pavilions.spaceStreet', '=', 'streets.streetId')
            ->where('pavilions.space_status', '!=', 'SUNSPENDED')
            ->orderBy('pavilions.pavilionName')
            ->get([
                'pavilions.pavilionID',
                'pavilions.pavilionName',
                'pavilions.pavilionDescription',
                'pavilions.latitude',
                'pavilions.longitude',
                'pavilions.location',
                'pavilions.TotalBooths',
                'pavilions.pavilion_size',
                'pavilions.space_status',
                'pavilions.pavilionCategory',
                'space_categories.category_name',
                'streets.streetName',
            ]);

        $boothRows = booths::whereIn('pavilionID', $pavilionRows->pluck('pavilionID'))
            ->where('bookingStatus', '!=', 'SUNSPENDED')
            ->orderBy('boothNo')
            ->get([
                'boothID',
                'pavilionID',
                'boothNo',
                'latitude',
                'longitude',
                'location',
                'boothDescription',
                'bookingStatus',
                'boothSize',
            ]);

        $boothsByPavilion = $boothRows->groupBy('pavilionID');
        $mapPavilions = [];

        foreach ($pavilionRows as $pavilion) {
            $pavilionBooths = $boothsByPavilion->get($pavilion->pavilionID, collect());
            $boothPoints = $pavilionBooths->filter(function ($booth) {
                return $this->hasValidCoordinates($booth->latitude, $booth->longitude);
            })->values();

            $bounds = $this->pavilionMapBounds($pavilion, $boothPoints);
            if (!$bounds) {
                continue;
            }

            $latitude = ($bounds['north'] + $bounds['south']) / 2;
            $longitude = ($bounds['east'] + $bounds['west']) / 2;

            $pavilionUnavailable = $this->spaceIsUnavailable($pavilion->space_status);

            $mapPavilions[] = [
                'id' => $pavilion->pavilionID,
                'name' => $pavilion->pavilionName,
                'description' => $pavilion->pavilionDescription,
                'category' => $pavilion->category_name,
                'categoryId' => $pavilion->pavilionCategory,
                'street' => $pavilion->streetName,
                'location' => $pavilion->location,
                'size' => $pavilion->pavilion_size,
                'statusLabel' => $this->mapStatusLabel($pavilion->space_status),
                'isUnavailable' => $pavilionUnavailable,
                'latitude' => round((float) $latitude, 7),
                'longitude' => round((float) $longitude, 7),
                'bounds' => $bounds,
                'boothCount' => $pavilionBooths->count(),
                'hasBooths' => $pavilionBooths->count() > 0,
                'booths' => $pavilionBooths->map(function ($booth) {
                    return [
                        'id' => $booth->boothID,
                        'number' => $booth->boothNo,
                        'location' => $booth->location,
                        'description' => $booth->boothDescription,
                        'statusLabel' => $this->mapStatusLabel($booth->bookingStatus),
                        'size' => $booth->boothSize,
                        'latitude' => $this->hasValidCoordinates($booth->latitude, $booth->longitude)
                            ? round((float) $booth->latitude, 7)
                            : null,
                        'longitude' => $this->hasValidCoordinates($booth->latitude, $booth->longitude)
                            ? round((float) $booth->longitude, 7)
                            : null,
                    ];
                })->values(),
            ];
        }

        $mapsKey = config('services.google_maps.key');
        $isAuthenticated = (bool) $request->user();

        return view('FrontEnd.Public_Pages.DitfMap', compact(
            'event',
            'mapPavilions',
            'mapsKey',
            'isAuthenticated'
        ));
    }

    private function spaceIsUnavailable($status): bool
    {
        return in_array(strtoupper(trim((string) $status)), ['RESERVED', 'BOOKED', '1'], true);
    }

    private function mapStatusLabel($status): string
    {
        return $this->spaceIsUnavailable($status) ? 'Booked' : 'Unbooked';
    }

    private function hasValidCoordinates($latitude, $longitude): bool
    {
        if (!is_numeric($latitude) || !is_numeric($longitude)) {
            return false;
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        return $latitude >= -90 && $latitude <= 90
            && $longitude >= -180 && $longitude <= 180
            && !($latitude == 0.0 && $longitude == 0.0);
    }

    private function pavilionMapBounds($pavilion, $boothPoints): ?array
    {
        $latitude = $pavilion->latitude;
        $longitude = $pavilion->longitude;

        if (!$this->hasValidCoordinates($latitude, $longitude) && $boothPoints->count()) {
            $latitude = $boothPoints->avg('latitude');
            $longitude = $boothPoints->avg('longitude');
        }

        if (!$this->hasValidCoordinates($latitude, $longitude)) {
            return null;
        }

        $size = is_numeric($pavilion->pavilion_size) ? (float) $pavilion->pavilion_size : 0;
        if ($size <= 0) {
            $size = 36;
        }

        $side = sqrt($size);

        return $this->boundsAroundPoint((float) $latitude, (float) $longitude, $side, $side);
    }

    private function boundsAroundPoint(float $latitude, float $longitude, float $widthMeters, float $heightMeters): array
    {
        $halfLat = $this->metersToLatitude($heightMeters / 2);
        $halfLng = $this->metersToLongitude($widthMeters / 2, $latitude);

        return [
            'north' => round($latitude + $halfLat, 7),
            'south' => round($latitude - $halfLat, 7),
            'east' => round($longitude + $halfLng, 7),
            'west' => round($longitude - $halfLng, 7),
        ];
    }

    private function metersToLatitude(float $meters): float
    {
        return $meters / 111320;
    }

    private function metersToLongitude(float $meters, float $latitude): float
    {
        $scale = cos(deg2rad($latitude));

        return $meters / (111320 * ($scale == 0.0 ? 1 : $scale));
    }


    public function AboutSabaSabaTicket(Request $request)
    {
        $value = Null;
        $exhibitors = exhibitors::leftJoin('companies', 'exhibitors.exhibitor_id', '=', 'companies.companyID')
            ->where('companySector', 1)->get();

        $vipBenefits=VipTicketBenefit::get();
        return view('FrontEnd.Public_Pages.VipTickets.VipTicketBooking', compact('exhibitors','vipBenefits'));
    }


    public function carParking(Request $request){
        $event=Null;
        $exists=events::where('event_status',1)->first();
        if ($exists) {
            $event=$exists->event_id;
        }
        $sectors=sectors::count();
        $exhibitedProducts=exhibition_products::count();
        $exhibitors=exhibitors::where('exhibitor_event',$event)->count();

        return view('FrontEnd.Public_Pages.VipTickets.carparking',compact('sectors','exhibitedProducts','exhibitors'));
    }


    public function NationalBrandCompetition(Request $request){
        if ($request->submit) {
           $request->validate([
            'fullName'=>'required|min:5|max:100',
            'emailAddress'=>'required|email|max:100',
            'brandLogo'=>'required|file|mimes:zip|size:10240'
           ]);
           
        }

    }
}
