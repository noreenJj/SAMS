# Contracts Management & Digital Signing - AI Agent Implementation Guide

> **Version:** 3.0 Bkmillanzi
> **Last Updated:** February 11, 2026
> **Purpose:** Step-by-step instructions to add the Contracts feature to an older copy of this Laravel project

---

## CONTEXT

This is a **Laravel 8** project (`laravel/framework: ^8.0`, PHP `^8.1.2`) for Tanzania Trade Development Authority (TanTrade). It manages the Dar es Salaam International Trade Fair (DITF). The Contracts feature adds digital contract signing via an embedded Flutter web app, with a REST API backend, admin panel, and security middleware.

### Key Dependencies Already in the Project
- `spatie/laravel-permission` (role-based access)
- `owen-it/laravel-auditing` (audit trail)
- `laravel/sanctum` (API auth)
- `fruitcake/laravel-cors` (CORS handling)
- `barryvdh/laravel-dompdf` / `carlos-meneses/laravel-mpdf` (PDF generation)

---

## PREREQUISITE CHECKS

Before starting, verify these exist in the older project:

1. **Auth system** - The project uses Laravel Breeze (`laravel/breeze: ^1.8`). The `auth` middleware must be registered.
2. **`companies` table** - Must have columns: `companyID`, `registrationID`, `companyName`, `companyEmail`, `companyPhone`, `companyAddress`. The `registrationID` column is the foreign key for contracts.
3. **Layout component** - Views use `<x-app-layout>` component (Blade component at `resources/views/layouts/app.blade.php`).
4. **Sidebar** - Menu is driven by `level_one_menus` and `level_two_menus` database tables rendered in `resources/views/layouts/sidebar.blade.php`.
5. **Named routes** - `dashboard` and `contracts.index` route names are referenced in views.
6. **Icon set** - Views use `icon-*` classes (icomoon icon font already in layouts).
7. **W3CSS** - The admin index view loads W3CSS from CDN inline.

---

## STEP-BY-STEP IMPLEMENTATION

Execute these steps **in order**. Each step lists the exact file to create or modify, with complete content.

---

### STEP 1: Add Environment Variables

**File:** `.env`
**Action:** Append these two lines (do NOT overwrite the file):

```
CONTRACT_API_KEY=C0000-7066-767-1-KBmachin3
CONTRACT_API_SECRET=C0000-7066-767-1-KBmachin3-SECRET-TZ2026
```

---

### STEP 2: Add Config Entry

**File:** `config/services.php`
**Action:** Add the following array entry inside the returned array, after the last existing service entry (e.g., after the `'ses'` block):

```php
'contract_api' => [
    'key' => env('CONTRACT_API_KEY', 'your-secure-random-key-here'),
    'secret' => env('CONTRACT_API_SECRET', 'your-secure-random-secret-here'),
],
```

---

### STEP 3: Create the Migration

**File:** `database/migrations/2026_02_10_084315_create_signed_contracts_table.php`
**Action:** Create this file with the following complete content:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSignedContractsTable extends Migration
{
    public function up()
    {
        Schema::create('signed_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('registration_id', 100);
            $table->enum('signer_type', ['exhibitor', 'witness']);
            $table->string('first_name', 100);
            $table->string('middle_name', 100);
            $table->string('last_name', 100);
            $table->string('qualification', 200)->nullable();
            $table->text('address')->nullable();
            $table->string('pdf_path', 255);
            $table->string('signature_path', 255);
            $table->unsignedBigInteger('related_signature_id')->nullable();
            $table->timestamps();

            $table->index('registration_id', 'idx_registration');
            $table->index('signer_type', 'idx_signer_type');
            $table->index('related_signature_id', 'idx_related');
        });
    }

    public function down()
    {
        Schema::dropIfExists('signed_contracts');
    }
}
```

**Then run:**
```bash
php artisan migrate
```

---

### STEP 4: Create Middleware - ValidateContractApiKey

**File:** `app/Http/Middleware/ValidateContractApiKey.php`
**Action:** Create this file with the following complete content:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateContractApiKey
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-Key') ?? $request->query('api_key');

        $validApiKey = config('services.contract_api.key');

        if (!$apiKey || $apiKey !== $validApiKey) {
            return response()->json([
                'status' => 0,
                'message' => 'Unauthorized. Invalid API key.'
            ], 401);
        }

        return $next($request);
    }
}
```

---

### STEP 5: Create Middleware - ContractApiRateLimiter

**File:** `app/Http/Middleware/ContractApiRateLimiter.php`
**Action:** Create this file with the following complete content:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ContractApiRateLimiter
{
    public function handle(Request $request, Closure $next)
    {
        $registrationId = $request->query('registrationID') ?? $request->input('registration_id') ?? 'unknown';

        $key = 'contract-api:' . Str::lower($registrationId);

        $maxAttempts = 10;
        $decayMinutes = 1;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'status' => 0,
                'message' => 'Too many requests. Please try again in ' . $seconds . ' seconds.',
                'retry_after' => $seconds
            ], 429);
        }

        RateLimiter::hit($key, $decayMinutes * 60);

        $response = $next($request);

        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', RateLimiter::remaining($key, $maxAttempts));

        return $response;
    }
}
```

---

### STEP 6: Create Middleware - ValidateContractSignature

**File:** `app/Http/Middleware/ValidateContractSignature.php`
**Action:** Create this file with the following complete content:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateContractSignature
{
    public function handle(Request $request, Closure $next)
    {
        $signature = $request->header('X-Signature');
        $timestamp = $request->header('X-Timestamp');

        if (!$signature || !$timestamp) {
            return response()->json([
                'status' => 0,
                'message' => 'Missing signature or timestamp header'
            ], 401);
        }

        if (abs(time() - $timestamp) > 300) {
            return response()->json([
                'status' => 0,
                'message' => 'Request timestamp expired'
            ], 401);
        }

        $secret = config('services.contract_api.secret');

        $method = $request->method();
        $uri = $request->getRequestUri();
        $body = $request->getContent();

        $payload = $method . $uri . $body . $timestamp;
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid signature'
            ], 401);
        }

        return $next($request);
    }
}
```

---

### STEP 7: Register Middleware in Kernel

**File:** `app/Http/Kernel.php`
**Action:** Add these three entries to the `$routeMiddleware` array (at the end, before the closing `];`):

```php
'contract.api' => \App\Http\Middleware\ValidateContractApiKey::class,
'contract.ratelimit' => \App\Http\Middleware\ContractApiRateLimiter::class,
'contract.signature' => \App\Http\Middleware\ValidateContractSignature::class,
```

Also verify that this line exists in the global `$middleware` array (for iframe support):
```php
\App\Http\Middleware\XFrameHeadersMiddleware::class,
```

---

### STEP 8: Create the API Controller

**File:** `app/Http/Controllers/APIs/ContractSignatureController.php`
**Action:** Create the `APIs` subdirectory if it doesn't exist, then create this file:

```php
<?php

namespace App\Http\Controllers\APIs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ContractSignatureController extends Controller
{
    /**
     * Get company information by registration ID
     * Endpoint: GET /api/contract/get-company?registrationID=xxx
     */
    public function getCompany(Request $request)
    {
        $registrationID = $request->query('registrationID');

        if (!$registrationID) {
            return response()->json([
                'status' => 0,
                'message' => 'Registration ID is required'
            ], 400);
        }

        $company = DB::table('companies')
            ->where('registrationID', $registrationID)
            ->first();

        if (!$company) {
            return response()->json([
                'status' => 0,
                'message' => 'Company not found with this Registration ID'
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Company found',
            'data' => [
                'company_name' => $company->companyName,
                'address' => $company->companyAddress ?? '',
                'email' => $company->companyEmail ?? '',
                'phone' => $company->companyPhone ?? $company->companyTel ?? '',
            ]
        ]);
    }

    /**
     * Check if signature exists for this registration ID
     * Endpoint: GET /api/contract/check-signature?registrationID=xxx
     */
    public function checkSignature(Request $request)
    {
        $registrationID = $request->query('registrationID');

        if (!$registrationID) {
            return response()->json([
                'status' => 0,
                'message' => 'Registration ID is required'
            ], 400);
        }

        $signatures = DB::table('signed_contracts')
            ->where('registration_id', $registrationID)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($signatures->isEmpty()) {
            return response()->json([
                'status' => 1,
                'has_signature' => false,
                'is_complete' => false,
                'message' => 'No signatures found'
            ]);
        }

        $isComplete = $signatures->count() >= 2;
        $latestSignature = $signatures->first();

        return response()->json([
            'status' => 1,
            'has_signature' => true,
            'is_complete' => $isComplete,
            'data' => [
                'id' => $latestSignature->id,
                'signer_type' => $latestSignature->signer_type,
                'first_name' => $latestSignature->first_name,
                'middle_name' => $latestSignature->middle_name,
                'last_name' => $latestSignature->last_name,
                'qualification' => $latestSignature->qualification,
                'address' => $latestSignature->address,
                'signature_path' => $latestSignature->signature_path,
                'created_at' => $latestSignature->created_at,
            ],
            'signatures' => $signatures,
            'pdf_path' => $latestSignature->pdf_path,
        ]);
    }

    /**
     * Upload signed contract (PDF + signature image + data)
     * Endpoint: POST /api/contract/upload
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_id' => 'required|string',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'qualification' => 'nullable|string|max:200',
            'address' => 'nullable|string',
            'signer_type' => 'required|in:exhibitor,witness',
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
            'signature_image' => 'required|file|mimes:png,jpg,jpeg|max:2048',
            'existing_signature_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $pdfFile = $request->file('pdf_file');
            $pdfFileName = $request->registration_id . '_' . time() . '.pdf';
            $pdfPath = $pdfFile->storeAs('signed_contracts', $pdfFileName, 'public');

            $signatureFile = $request->file('signature_image');
            $signatureFileName = 'signature_' . time() . '.png';
            $signaturePath = $signatureFile->storeAs('signatures', $signatureFileName, 'public');

            $signatureId = DB::table('signed_contracts')->insertGetId([
                'registration_id' => $request->registration_id,
                'signer_type' => $request->signer_type,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'qualification' => $request->qualification,
                'address' => $request->address,
                'pdf_path' => $pdfPath,
                'signature_path' => $signaturePath,
                'related_signature_id' => $request->existing_signature_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->existing_signature_id) {
                DB::table('signed_contracts')
                    ->where('id', $request->existing_signature_id)
                    ->update([
                        'related_signature_id' => $signatureId,
                        'pdf_path' => $pdfPath,
                        'updated_at' => now(),
                    ]);
            }

            $signatureCount = DB::table('signed_contracts')
                ->where('registration_id', $request->registration_id)
                ->count();

            return response()->json([
                'status' => 1,
                'message' => 'Contract uploaded successfully',
                'signature_id' => $signatureId,
                'both_signatures_complete' => $signatureCount >= 2,
                'pdf_path' => $pdfPath,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
```

---

### STEP 9: Create the Web Controller

**File:** `app/Http/Controllers/ContractsManagementController.php`
**Action:** Create this file with the following complete content:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractsManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        try {
            $contracts = DB::table('signed_contracts')
                ->leftJoin('companies', 'signed_contracts.registration_id', '=', 'companies.registrationID')
                ->select(
                    'signed_contracts.registration_id',
                    'companies.companyName',
                    'companies.companyEmail',
                    'companies.companyPhone',
                    DB::raw("MAX(CASE WHEN signer_type = 'exhibitor' THEN CONCAT(signed_contracts.first_name, ' ', signed_contracts.middle_name, ' ', signed_contracts.last_name) END) as exhibitor_name"),
                    DB::raw("MAX(CASE WHEN signer_type = 'witness' THEN CONCAT(signed_contracts.first_name, ' ', signed_contracts.middle_name, ' ', signed_contracts.last_name) END) as witness_name"),
                    DB::raw("MAX(signed_contracts.pdf_path) as pdf_path"),
                    DB::raw("MAX(signed_contracts.updated_at) as last_updated"),
                    DB::raw("COUNT(DISTINCT signed_contracts.signer_type) as signature_count")
                )
                ->groupBy(
                    'signed_contracts.registration_id',
                    'companies.companyName',
                    'companies.companyEmail',
                    'companies.companyPhone'
                )
                ->orderBy('last_updated', 'desc')
                ->paginate(15);

            return view('Contracts.index', compact('contracts'));
        } catch (\Throwable $th) {
            return back()->with('fail', 'Error loading contracts: ' . $th->getMessage());
        }
    }

    public function contractSigning(Request $request)
    {
        $flutterAppPath = 'cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81';
        return view('Contracts.signing', compact('flutterAppPath'));
    }

    public function contractSigningFullpage(Request $request)
    {
        $flutterAppPath = 'cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81';
        return view('Contracts.signing-fullpage', compact('flutterAppPath'));
    }
}
```

---

### STEP 10: Create Routes File

**File:** `routes/contracts.php`
**Action:** Create this file with the following complete content:

```php
<?php

use App\Http\Controllers\ContractsManagementController;
use Illuminate\Support\Facades\Route;

Route::prefix('contracts-management')->middleware('auth')->name('contracts.')->group(function() {
    Route::get('/', [ContractsManagementController::class, 'index'])->name('index');
});

// Contract Signing App - Fullpage (DEFAULT - No Laravel UI, just Flutter app)
Route::get('contract-signing', [ContractsManagementController::class, 'contractSigningFullpage'])
    ->middleware('auth')
    ->name('contract.signing');

// Contract Signing App - Embedded (With Laravel UI - for admins)
Route::get('contract-signing-embedded', [ContractsManagementController::class, 'contractSigning'])
    ->middleware('auth')
    ->name('contract.signing.embedded');

// Redirect old contract_signing URL to new protected route (for backward compatibility)
Route::get('/contract_signing', function() {
    return redirect()->route('contract.signing');
})->middleware('auth');
```

---

### STEP 11: Include Routes in web.php

**File:** `routes/web.php`
**Action:** Add this line among the other `require` statements (the project already groups them together):

```php
require __DIR__.'/contracts.php';
```

---

### STEP 12: Add API Routes

**File:** `routes/api.php`
**Action:** First, add the import at the top of the file:

```php
use App\Http\Controllers\APIs\ContractSignatureController;
```

Then append this route group at the end of the file:

```php
// Contract Signing API Routes (Protected with API Key)
Route::prefix('contract')->middleware('contract.api')->group(function () {
    Route::get('/get-company', [ContractSignatureController::class, 'getCompany']);
    Route::get('/check-signature', [ContractSignatureController::class, 'checkSignature']);
    Route::post('/upload', [ContractSignatureController::class, 'upload']);
});
```

---

### STEP 13: Create Blade Views

Create the directory `resources/views/Contracts/` if it doesn't exist.

#### 13a: Admin Index View

**File:** `resources/views/Contracts/index.blade.php`
**Action:** Create with complete content:

```blade
<x-app-layout>
    <title>{{ env('APP_NAME') }} | Contracts Management</title>

    <!-- W3CSS -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <!-- Page header with breadcrumbs -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">Contracts Management</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">
        <div class="w3-card w3-white w3-round">
            <header class="w3-container w3-light-grey w3-padding">
                <h6>
                    <i class="icon-file-text2 position-left"></i>
                    <b>Signed Contracts</b>
                    <span class="w3-badge w3-blue w3-round" style="margin-left: 8px;">{{ $contracts->total() }}</span>
                    <small>Total</small>
                </h6>
            </header>

            <div class="w3-container w3-padding">
                {{-- Success/Error Messages --}}
                @if (session('success'))
                <div class="w3-panel w3-pale-green w3-border w3-border-green w3-leftbar w3-round" style="position: relative;">
                    <button onclick="this.parentElement.style.display='none'" class="w3-button w3-green w3-tiny" style="position: absolute; top: 0; right: 0;">&times;</button>
                    <p><b>Success!</b> {{ session('success') }}</p>
                </div>
                @endif

                @if (session('fail'))
                <div class="w3-panel w3-pale-red w3-border w3-border-red w3-leftbar w3-round" style="position: relative;">
                    <button onclick="this.parentElement.style.display='none'" class="w3-button w3-red w3-tiny" style="position: absolute; top: 0; right: 0;">&times;</button>
                    <p><b>Error!</b> {{ session('fail') }}</p>
                </div>
                @endif

                <div class="w3-responsive">
                    <table class="w3-table w3-bordered w3-striped">
                        <thead>
                            <tr class="w3-light-grey">
                                <th class="w3-center"><b>#</b></th>
                                <th><b>REGISTRATION ID</b></th>
                                <th><b>COMPANY NAME</b></th>
                                <th class="w3-center"><b>CONTACT</b></th>
                                <th class="w3-center"><b>EXHIBITOR</b></th>
                                <th class="w3-center"><b>WITNESS</b></th>
                                <th class="w3-center"><b>STATUS</b></th>
                                <th class="w3-center"><b>LAST UPDATED</b></th>
                                <th class="w3-center"><b>ACTIONS</b></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = ($contracts->currentPage() - 1) * $contracts->perPage() + 1; @endphp
                            @forelse($contracts as $contract)
                            <tr>
                                <td class="w3-center">{{ $i++ }}</td>
                                <td>
                                    <span class="w3-text-blue"><b>{{ $contract->registration_id }}</b></span>
                                </td>
                                <td style="text-transform: uppercase;">
                                    <b>{{ $contract->companyName ?? 'N/A' }}</b>
                                </td>
                                <td>
                                    @if($contract->companyEmail)
                                    <div class="w3-small w3-tag w3-round w3-white" style="margin-bottom: 4px;">
                                        <a href="mailto:{{ $contract->companyEmail }}">{{ $contract->companyEmail }}</a>
                                    </div>
                                    @endif
                                    @if($contract->companyPhone)
                                    <div>
                                        <div class="w3-small w3-tag w3-round w3-white" style="margin-bottom: 4px;">
                                        {{ $contract->companyPhone }}
                                        </div>
                                    </div>
                                    @endif
                                </td>
                                <td class="w3-center">
                                    @if($contract->exhibitor_name)

                                        {{ $contract->exhibitor_name }}

                                    @else
                                    <span class="w3-tag w3-orange w3-round w3-small">
                                        <i class="icon-hour-glass2 position-left"></i>
                                        Pending
                                    </span>
                                    @endif
                                </td>
                                <td class="w3-center">
                                    @if($contract->witness_name)

                                    <span class="">
                                        {{ $contract->witness_name }}
                                    </span>
                                    @else
                                    <span class="w3-tag w3-orange w3-round w3-small">
                                        <i class="icon-hour-glass2 position-left"></i>
                                        Pending
                                    </span>
                                    @endif
                                </td>
                                <td class="">
                                    @if($contract->signature_count >= 2)


                                    <div class="w3-row w3-center">
                                        <div class="w3-third">
                                             <i class="icon-checkmark-circle"></i>
                                        </div>
                                        <div class="w3-col" style="width:50%">
                                            <p> Complete</p>
                                        </div>

                                    </div>
                                    @else
                                    <span class="w3-tag w3-orange w3-round w3-small">
                                        <i class="icon-clock3 position-left"></i>
                                        Partial ({{ $contract->signature_count }}/2)
                                    </span>
                                    @endif
                                </td>
                                <td class="w3-center">
                                    @if($contract->last_updated)
                                    <span class="w3-text-grey w3-small">
                                        {{ \Carbon\Carbon::parse($contract->last_updated)->format('M d, Y') }}
                                        <br>
                                        {{ \Carbon\Carbon::parse($contract->last_updated)->format('h:i A') }}
                                    </span>
                                    @else
                                    <span class="w3-text-grey">N/A</span>
                                    @endif
                                </td>
                                <td class="w3-grid-padding">
                                    @if($contract->pdf_path)
                                    <a href="/cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81/?registrationID={{ $contract->registration_id }}"
                                        target="_blank"  style="margin-left: 30% !important;"
                                        class="w3-button w3-blue w3-tiny w3-round"
                                        title="View Contract PDF">
                                        <i class="icon-file-pdf"></i> View
                                    </a>

                                    <a href="/cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81/?registrationID={{ $contract->registration_id }}"
                                        download style="margin-top: 4px !important; margin-left: 30% !important;"
                                        class="w3-button w3-green w3-tiny w3-round"
                                        title="Download Contract PDF">
                                        <i class="icon-download"></i> Download
                                    </a>

                                    @else
                                    <span class="w3-tag w3-grey w3-round w3-small">
                                        <i class="icon-cross2 position-left"></i>
                                        No PDF
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="w3-center w3-padding-large">
                                    <div style="padding: 40px 20px;">
                                        <i class="icon-file-empty icon-3x w3-text-grey" style="display: block; margin-bottom: 10px;"></i>
                                        <h6><b>No signed contracts found</b></h6>
                                        <span class="w3-text-grey">Signed contracts will appear here once they are available</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($contracts->hasPages())
                <div class="w3-bar w3-border-top w3-padding w3-light-grey" style="margin-top: 16px;">
                    <div class="w3-left w3-padding-small">
                        <span class="w3-text-grey">
                            Showing {{ $contracts->firstItem() ?? 0 }} to {{ $contracts->lastItem() ?? 0 }}
                            of {{ $contracts->total() }} entries
                        </span>
                    </div>
                    <div class="w3-right">
                        {{ $contracts->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <!-- /content area -->

</x-app-layout>
```

#### 13b: Embedded Signing View

**File:** `resources/views/Contracts/signing.blade.php`
**Action:** Create with complete content:

```blade
<x-app-layout>
    <title>{{ env('APP_NAME') }} | Contract Signing</title>

    <!-- Page header with breadcrumbs -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li><a href="{{ route('contracts.index') }}">Contracts Management</a></li>
                <li class="active">Contract Signing</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">
        <div class="panel panel-white" style="margin-bottom: 0;">
            <div class="panel-heading">
                <h6 class="panel-title">
                    <i class="icon-pencil3 position-left"></i>
                    Digital Contract Signing
                </h6>
                <div class="heading-elements">
                    <a href="{{ route('contract.signing') }}" class="btn btn-sm btn-success" target="_blank" title="Open in clean fullpage view">
                        <i class="icon-enter"></i> Open Clean View
                    </a>
                    <button type="button" class="btn btn-sm btn-default" onclick="reloadFlutterApp()">
                        <i class="icon-reload-alt"></i> Reload
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" onclick="openFullscreen()">
                        <i class="icon-screen-full"></i> Fullscreen
                    </button>
                </div>
            </div>

            <div class="panel-body" style="padding: 0; margin: 0;">
                <!-- Embedded Flutter Web App -->
                <div id="flutter-container" style="position: relative; width: 100%; min-height: calc(100vh - 200px);">
                    <!-- Loading indicator -->
                    <div id="loading-indicator" style="
                        position: absolute;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        text-align: center;
                        z-index: 1;
                    ">
                        <i class="icon-spinner2 spinner" style="font-size: 48px; color: #2196F3;"></i>
                        <p style="margin-top: 15px; color: #666;">Loading Contract Signing App...</p>
                    </div>

                    <iframe
                        id="flutter-app-frame"
                        src="/{{ $flutterAppPath }}/index.html"
                        style="
                            width: 100%;
                            height: calc(100vh - 200px);
                            border: none;
                            display: block;
                        "
                        title="Contract Signing Application"
                        allow="clipboard-read; clipboard-write"
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- /content area -->

    <style>
        #flutter-container {
            background: white;
        }
        #flutter-app-frame {
            opacity: 0;
            transition: opacity 0.3s ease-in;
        }
        #flutter-app-frame.loaded {
            opacity: 1;
        }
        .fullscreen-active {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999 !important;
            background: white !important;
        }
        .fullscreen-active iframe {
            height: 100vh !important;
        }
    </style>

    <script>
        const iframe = document.getElementById('flutter-app-frame');
        const loadingIndicator = document.getElementById('loading-indicator');

        iframe.addEventListener('load', function() {
            console.log('Flutter app iframe loaded');
            this.classList.add('loaded');
            setTimeout(function() {
                if (loadingIndicator) {
                    loadingIndicator.style.display = 'none';
                }
            }, 500);
        });

        iframe.addEventListener('error', function() {
            if (loadingIndicator) {
                loadingIndicator.innerHTML = '<i class="icon-cross2" style="font-size: 48px; color: #f44336;"></i><p style="margin-top: 15px; color: #f44336;">Error loading app. Please reload.</p>';
            }
        });

        function reloadFlutterApp() {
            if (loadingIndicator) {
                loadingIndicator.style.display = 'block';
                loadingIndicator.innerHTML = '<i class="icon-spinner2 spinner" style="font-size: 48px; color: #2196F3;"></i><p style="margin-top: 15px; color: #666;">Loading Contract Signing App...</p>';
            }
            iframe.classList.remove('loaded');
            iframe.src = iframe.src;
        }

        function openFullscreen() {
            const container = document.getElementById('flutter-container');
            if (!document.fullscreenElement) {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }
                container.classList.add('fullscreen-active');
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
                container.classList.remove('fullscreen-active');
            }
        }

        document.addEventListener('fullscreenchange', function() {
            const container = document.getElementById('flutter-container');
            if (!document.fullscreenElement) {
                container.classList.remove('fullscreen-active');
            }
        });

        window.addEventListener('message', function(event) {
            console.log('Message from Flutter app:', event.data);
            if (event.data.type === 'signature_complete') {
                // Optionally redirect to contracts list
            }
        });
    </script>
</x-app-layout>
```

#### 13c: Fullpage Signing View

**File:** `resources/views/Contracts/signing-fullpage.blade.php`
**Action:** Create with complete content:

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ env('APP_NAME') }} | Contract Signing</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        #flutter-container {
            width: 100vw;
            height: 100vh;
            position: relative;
        }
        #flutter-app-frame {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        #loading-indicator {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .spinner {
            border: 4px solid rgba(33, 150, 243, 0.1);
            border-top: 4px solid #2196F3;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        #loading-text {
            margin-top: 15px;
            color: #666;
            font-size: 14px;
        }
        #back-button {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 16px;
            text-decoration: none;
            color: #333;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        #back-button:hover {
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-1px);
        }
        #back-button svg {
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <!-- Back button -->
    <a href="{{ route('contracts.index') }}" id="back-button" title="Back to Contracts Management">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
            <path d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Back
    </a>

    <!-- Flutter App Container -->
    <div id="flutter-container">
        <div id="loading-indicator">
            <div class="spinner"></div>
            <div id="loading-text">Loading Contract Signing App...</div>
        </div>

        <iframe
            id="flutter-app-frame"
            src="/{{ $flutterAppPath }}/index.html"
            title="Contract Signing Application"
            allow="clipboard-read; clipboard-write"
        ></iframe>
    </div>

    <script>
        const iframe = document.getElementById('flutter-app-frame');
        const loadingIndicator = document.getElementById('loading-indicator');
        const backButton = document.getElementById('back-button');

        iframe.addEventListener('load', function() {
            setTimeout(function() {
                if (loadingIndicator) {
                    loadingIndicator.style.display = 'none';
                }
            }, 500);

            setTimeout(function() {
                if (backButton) {
                    backButton.style.opacity = '0.3';
                    backButton.addEventListener('mouseenter', function() {
                        this.style.opacity = '1';
                    });
                    backButton.addEventListener('mouseleave', function() {
                        this.style.opacity = '0.3';
                    });
                }
            }, 3000);
        });

        iframe.addEventListener('error', function() {
            if (loadingIndicator) {
                loadingIndicator.innerHTML = '<div style="color: #f44336; font-size: 18px; font-weight: bold;">Error Loading App</div><div style="margin-top: 10px; color: #666; font-size: 14px;">Please <a href="javascript:location.reload()" style="color: #2196F3;">reload the page</a> or <a href="{{ route("contracts.index") }}" style="color: #2196F3;">go back</a></div>';
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                if (confirm('Exit and return to contracts list?')) {
                    window.location.href = "{{ route('contracts.index') }}";
                }
            }
        });

        window.addEventListener('message', function(event) {
            if (event.data.type === 'signature_complete') {
                setTimeout(function() {
                    if (confirm('Contract signed successfully! Return to contracts list?')) {
                        window.location.href = "{{ route('contracts.index') }}";
                    }
                }, 1000);
            }
        });
    </script>
</body>
</html>
```

---

### STEP 14: Create Storage Directories

Run these commands:

```bash
mkdir -p storage/app/public/signed_contracts
mkdir -p storage/app/public/signatures
php artisan storage:link
```

---

### STEP 15: Deploy the Flutter Web App

The Flutter app must be placed at:
```
public/cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81/
```

This folder must contain at minimum:
- `index.html` (with `<base href="./">`)
- `flutter.js`
- `flutter_bootstrap.js`
- `main.dart.js`
- `assets/` directory (with contract page images)
- `canvaskit/` directory

The Flutter app communicates with the Laravel backend via these API endpoints:
- `GET /api/contract/get-company?registrationID={id}` - Header: `X-API-Key`
- `GET /api/contract/check-signature?registrationID={id}` - Header: `X-API-Key`
- `POST /api/contract/upload` - Header: `X-API-Key`, Body: multipart form data

If you don't have the Flutter build, the views will show a loading spinner that never resolves. The rest of the system (API, admin panel) works independently.

---

### STEP 16: Add Sidebar Menu Entry (Database)

Insert a menu entry so the feature appears in the sidebar navigation. The menu system uses two tables:

**Table: `level_one_menus`**
```sql
INSERT INTO level_one_menus (
    level_one_menu_id,
    level_one_common_name,
    level_one_menu_status,
    level_one_icon_name,
    level_one_menu_link,
    level_one_gate_name,
    moduleNo
) VALUES (
    UUID(),
    'Contracts Management',
    1,
    'icon-file-text2',
    'contracts-management',
    'viewAny-contracts',
    1
);
```

Note: `moduleNo` = 1 corresponds to the SAMS module. The `level_one_gate_name` value must match a Spatie permission gate if you want role-based visibility. If you want it visible to all authenticated users, set `level_one_gate_name` to `NULL` or an existing gate that all users pass.

---

### STEP 17: Clear Caches

```bash
php artisan route:clear
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

---

## DATABASE SCHEMA REFERENCE

### Table: `signed_contracts`

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | BIGINT UNSIGNED | NO | Auto-increment primary key |
| `registration_id` | VARCHAR(100) | NO | Links to `companies.registrationID` |
| `signer_type` | ENUM('exhibitor','witness') | NO | Type of signer |
| `first_name` | VARCHAR(100) | NO | Signer's first name |
| `middle_name` | VARCHAR(100) | NO | Signer's middle name |
| `last_name` | VARCHAR(100) | NO | Signer's last name |
| `qualification` | VARCHAR(200) | YES | Job title/role |
| `address` | TEXT | YES | Signer's address |
| `pdf_path` | VARCHAR(255) | NO | Storage path to signed PDF |
| `signature_path` | VARCHAR(255) | NO | Storage path to signature image |
| `related_signature_id` | BIGINT UNSIGNED | YES | Links exhibitor to witness signature |
| `created_at` | TIMESTAMP | YES | Auto-managed by Laravel |
| `updated_at` | TIMESTAMP | YES | Auto-managed by Laravel |

**Indexes:** `idx_registration` on `registration_id`, `idx_signer_type` on `signer_type`, `idx_related` on `related_signature_id`

### Table: `companies` (existing - key columns used)

| Column | Used By |
|--------|---------|
| `registrationID` | JOIN key in contracts query, API lookup |
| `companyName` | Displayed in admin panel |
| `companyEmail` | Displayed in admin panel |
| `companyPhone` | Displayed in admin panel |
| `companyAddress` | Returned by API |

---

## API REFERENCE

### Authentication
All endpoints require header: `X-API-Key: {CONTRACT_API_KEY from .env}`

### GET /api/contract/get-company

**Query params:** `registrationID` (required)

**Success (200):**
```json
{
  "status": 1,
  "message": "Company found",
  "data": {
    "company_name": "...",
    "address": "...",
    "email": "...",
    "phone": "..."
  }
}
```

**Not found (404):** `{"status": 0, "message": "Company not found with this Registration ID"}`
**No API key (401):** `{"status": 0, "message": "Unauthorized. Invalid API key."}`

### GET /api/contract/check-signature

**Query params:** `registrationID` (required)

**No signatures:**
```json
{"status": 1, "has_signature": false, "is_complete": false, "message": "No signatures found"}
```

**Has signatures:**
```json
{
  "status": 1,
  "has_signature": true,
  "is_complete": true,
  "data": { "id": 1, "signer_type": "exhibitor", "first_name": "...", ... },
  "signatures": [...],
  "pdf_path": "signed_contracts/T-206-336-022_123.pdf"
}
```

### POST /api/contract/upload

**Content-Type:** `multipart/form-data`

**Fields:**
| Field | Type | Required | Constraints |
|-------|------|----------|-------------|
| `registration_id` | string | YES | |
| `first_name` | string | YES | max:100 |
| `middle_name` | string | YES | max:100 |
| `last_name` | string | YES | max:100 |
| `qualification` | string | NO | max:200 |
| `address` | string | NO | |
| `signer_type` | enum | YES | "exhibitor" or "witness" |
| `pdf_file` | file | YES | PDF, max 10MB |
| `signature_image` | file | YES | PNG/JPG, max 2MB |
| `existing_signature_id` | integer | NO | Links to first signer's ID |

**Success (200):**
```json
{
  "status": 1,
  "message": "Contract uploaded successfully",
  "signature_id": 1,
  "both_signatures_complete": false,
  "pdf_path": "signed_contracts/T-206-336-022_1707563421.pdf"
}
```

---

## COMPLETE FILE MAP

Files to **create** (do not exist in older project):

```
app/Http/Controllers/ContractsManagementController.php          (Step 9)
app/Http/Controllers/APIs/ContractSignatureController.php       (Step 8)
app/Http/Middleware/ValidateContractApiKey.php                   (Step 4)
app/Http/Middleware/ContractApiRateLimiter.php                   (Step 5)
app/Http/Middleware/ValidateContractSignature.php                (Step 6)
database/migrations/2026_02_10_084315_create_signed_contracts_table.php  (Step 3)
resources/views/Contracts/index.blade.php                       (Step 13a)
resources/views/Contracts/signing.blade.php                     (Step 13b)
resources/views/Contracts/signing-fullpage.blade.php            (Step 13c)
routes/contracts.php                                            (Step 10)
public/cs_467807b523254a24356771dd94c810b552de5bacee1ef7ebb27b0de1461d1c81/  (Step 15 - Flutter app)
```

Files to **modify** (already exist):

```
.env                    (Step 1 - append 2 lines)
config/services.php     (Step 2 - add contract_api array)
app/Http/Kernel.php     (Step 7 - add 3 middleware aliases to $routeMiddleware)
routes/web.php          (Step 11 - add 1 require line)
routes/api.php          (Step 12 - add 1 import + 1 route group)
```

---

## ROUTE SUMMARY

| Method | URI | Controller@Method | Middleware | Name |
|--------|-----|-------------------|------------|------|
| GET | `/contracts-management` | ContractsManagementController@index | auth | contracts.index |
| GET | `/contract-signing` | ContractsManagementController@contractSigningFullpage | auth | contract.signing |
| GET | `/contract-signing-embedded` | ContractsManagementController@contractSigning | auth | contract.signing.embedded |
| GET | `/contract_signing` | Redirect to contract.signing | auth | - |
| GET | `/api/contract/get-company` | ContractSignatureController@getCompany | contract.api | - |
| GET | `/api/contract/check-signature` | ContractSignatureController@checkSignature | contract.api | - |
| POST | `/api/contract/upload` | ContractSignatureController@upload | contract.api | - |

---

## SECURITY LAYERS

1. **Laravel Auth Middleware** - All web routes require login (`middleware('auth')`)
2. **API Key Middleware** (`contract.api`) - Validates `X-API-Key` header against `config('services.contract_api.key')`
3. **Rate Limiter** (`contract.ratelimit`) - 10 requests/min per registration ID (registered but not applied by default; add to route group if needed)
4. **HMAC Signature** (`contract.signature`) - Validates `X-Signature` + `X-Timestamp` headers (registered but not applied by default; add to route group if needed)
5. **Obscured Flutter folder** - 64-character random hash prevents directory guessing

---

## SIGNING FLOW

1. User logs in to Laravel
2. Navigates to `/contract-signing` (fullpage) or `/contract-signing-embedded` (with Laravel UI)
3. Flutter app loads in iframe
4. User enters registration ID -> Flutter calls `GET /api/contract/get-company`
5. Flutter calls `GET /api/contract/check-signature` to check existing signatures
6. **Exhibitor signs first:** fills form, draws signature, Flutter calls `POST /api/contract/upload` with `signer_type=exhibitor`
7. **Witness signs second:** same flow, but includes `existing_signature_id` from exhibitor's response
8. Upload endpoint links the two signatures via `related_signature_id`
9. Admin views all contracts at `/contracts-management` with completion status

---

## TROUBLESHOOTING

| Problem | Cause | Fix |
|---------|-------|-----|
| 404 on `/contract-signing` | Routes not loaded | Ensure `require __DIR__.'/contracts.php';` is in `routes/web.php`, then `php artisan route:clear` |
| 401 on API calls | Missing or wrong API key | Check `.env` has `CONTRACT_API_KEY`, check `config/services.php` has `contract_api` entry, run `php artisan config:clear` |
| 500 on `get-company` | Column name mismatch | Verify `companies` table has `companyName`, `companyEmail`, `companyPhone`, `companyAddress` columns |
| Blank Flutter iframe | Missing Flutter build | Deploy Flutter web build to `public/cs_467807b...81/` with `<base href="./">` in index.html |
| Storage upload fails | Missing directories | Run `mkdir -p storage/app/public/signed_contracts storage/app/public/signatures && php artisan storage:link` |
| Middleware not found | Not registered in Kernel | Verify `contract.api`, `contract.ratelimit`, `contract.signature` are in `$routeMiddleware` in `app/Http/Kernel.php` |
| Duplicate sidebar menu | Multiple DB inserts | Check `level_one_menus` table for duplicates and delete extras |

---

## VERIFICATION CHECKLIST

After implementation, verify each item:

- [ ] `php artisan route:list | grep contract` shows all 4 web routes + 3 API routes
- [ ] Visiting `/contract-signing` while logged out redirects to login
- [ ] Visiting `/contract-signing` while logged in shows Flutter app (or loading spinner if no Flutter build)
- [ ] `curl -H "X-API-Key: C0000-7066-767-1-KBmachin3" http://127.0.0.1:8000/api/contract/get-company?registrationID=VALID_ID` returns company data
- [ ] `curl http://127.0.0.1:8000/api/contract/get-company?registrationID=VALID_ID` returns 401
- [ ] `/contracts-management` shows the admin table (may be empty initially)
- [ ] `storage/app/public/signed_contracts/` and `storage/app/public/signatures/` directories exist
- [ ] `public/storage` symlink exists (from `php artisan storage:link`)
