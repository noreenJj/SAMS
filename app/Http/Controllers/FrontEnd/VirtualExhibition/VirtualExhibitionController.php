<?php

namespace App\Http\Controllers\FrontEnd\VirtualExhibition;

use App\Http\Controllers\Controller;
use App\Models\booking\booked_booths;
use App\Models\booking\booked_pavilions;
use App\Models\exhibition\VirtualService;
use App\Models\settings\events;
use App\Models\space\pavilions;
use Illuminate\Http\Request;
use App\Traits\VistorsTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class VirtualExhibitionController extends Controller
{
  use VistorsTrait;

  public function index(Request $request)
  {
    $this->Vistors($ip = $request->ip());

    $search = trim((string) $request->get('q', ''));
    $myProducts = $this->productQuery()
      ->when($search !== '', function ($query) use ($search) {
        $query->where(function ($inner) use ($search) {
          $inner->where('virtual_services.service_name', 'like', '%' . $search . '%')
            ->orWhere('virtual_services.service_descriptions', 'like', '%' . $search . '%')
            ->orWhere('companies.companyName', 'like', '%' . $search . '%');
        });
      })
      ->orderBy('virtual_services.service_name')
      ->orderBy('virtual_services.virtual_service_id')
      ->paginate(12)
      ->withQueryString();

    $activeEvent = events::where('event_status', 1)->first();

    return view('FrontEnd.Public_Pages.VirtualExhibition.welcomeVirtualExhibition', compact('myProducts', 'search', 'activeEvent'));
  }

  public function show($id)
  {
    $myProducts = $this->productQuery()
      ->where('virtual_services.virtual_service_id', $id)
      ->get();

    if ($myProducts->isEmpty()) {
      return redirect()->route('exhibited_products.index')->with('fail', 'The requested product was not found.');
    }

    $activeEvent = events::where('event_status', 1)->first();

    return view('FrontEnd.Public_Pages.VirtualExhibition.ExhibitedProductDescription', compact('myProducts', 'activeEvent'));
  }

  public function create()
  {
    return redirect()->route('exhibited_products.index');
  }

  public function store(Request $request)
  {
    return redirect()->route('exhibited_products.index');
  }

  public function update(Request $request, $id)
  {
    return redirect()->route('exhibited_products.index');
  }

  public function destroy($id)
  {
    return redirect()->route('exhibited_products.index');
  }

  public function edit($id)
  {
    $pavilion = pavilions::where('pavilionID', $id)->first();

    $pav_members = booked_pavilions::leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
      ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
      ->where('booked_pavilions.pavilionID', $id)->get();

    $both_members = booked_booths::leftJoin('companies', 'booked_booths.companyID', '=', 'companies.companyID')
      ->leftJoin('booths', 'booked_booths.boothID', '=', 'booths.boothID')
      ->orderBy('boothNo', 'ASC')->where('pavilionID', $id)->get();

    return view('FrontEnd.Public_Pages.VirtualExhibition.PavilionMembers', compact('pavilion', 'pav_members', 'both_members'));
  }

  private function productQuery()
  {
    return VirtualService::query()
      ->leftJoin('exhibitors', 'virtual_services.participation_id', '=', 'exhibitors.participation_id')
      ->leftJoin('events', 'exhibitors.exhibitor_event', '=', 'events.event_id')
      ->leftJoin('companies', 'exhibitors.exhibitor_id', '=', 'companies.companyID')
      ->leftJoin('company_details', 'exhibitors.exhibitor_id', '=', 'company_details.companyID')
      ->select(
        'virtual_services.virtual_service_id',
        'virtual_services.participation_id',
        'virtual_services.service_descriptions',
        'virtual_services.service_image_name',
        'virtual_services.service_name',
        'companies.companyName',
        'exhibitors.exhibitor_id',
        'events.event_status',
        'events.event_name',
        DB::raw('COALESCE(NULLIF(company_details.website, ""), companies.website) as website')
      );
  }

  public static function productImageUrl(?string $imageName): string
  {
    $fallback = asset('images/ditflogo.jpg');
    if (!$imageName) {
      return $fallback;
    }

    $path = public_path('VirtualImages/' . $imageName);
    return File::exists($path) ? asset('VirtualImages/' . $imageName) : $fallback;
  }
}
