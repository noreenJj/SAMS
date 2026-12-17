<?php

namespace App\Models\SAC;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ContractVersion extends Model
{
    use HasFactory;

    protected $table = 'contract_versions';
    protected $primaryKey = 'version_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'version_id',
        'exhibition_year',
        'document_type',
        'version_number',
        'content',
        'template_content',
        'file_path',
        'is_active',
        'tantrade_signer_name',
        'tantrade_signer_position',
        'tantrade_signature_path',
        'tantrade_signature_data',
        'tantrade_signed_at',
        'effective_from',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_from' => 'datetime',
        'tantrade_signed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->version_id)) {
                $model->version_id = (string) Str::uuid();
            }
        });
    }

    /**
     * Render template with actual company/user data.
     */
    public function renderTemplate($company, $user)
    {
        $template = $this->template_content ?? $this->content;

        if (!$template) {
            return 'No template content available.';
        }

        $replacements = [
            '{{ company_name }}' => '<strong>' . ($company->companyName ?? 'N/A') . '</strong>',
            '{{ company_address }}' => '<strong>' . ($company->companyAddress ?? 'N/A') . '</strong>',
            '{{ company_email }}' => '<strong>' . ($company->companyEmail ?? 'N/A') . '</strong>',
            '{{ company_phone }}' => '<strong>' . ($company->companyPhone ?? 'N/A') . '</strong>',
            '{{ company_tin }}' => '<strong>' . ($company->tinNo ?? 'N/A') . '</strong>',
            '{{ company_registration }}' => '<strong>' . ($company->registrationNo ?? 'N/A') . '</strong>',
            '{{ signer_name }}' => '<strong>' . ($user->first_name . ' ' . $user->last_name) . '</strong>',
            '{{ signer_email }}' => '<strong>' . ($user->email ?? 'N/A') . '</strong>',
            '{{ signer_phone }}' => '<strong>' . ($user->phone_number ?? 'N/A') . '</strong>',
            '{{ exhibition_year }}' => '<strong>' . ($this->exhibition_year ?? 'N/A') . '</strong>',
            '{{ current_date }}' => '<strong>' . date('d M Y') . '</strong>',
            '{{ tantrade_signer_name }}' => '<strong>' . ($this->tantrade_signer_name ?? 'TANTRADE OFFICIAL') . '</strong>',
            '{{ tantrade_signer_position }}' => '<strong>' . ($this->tantrade_signer_position ?? 'Director General') . '</strong>',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}