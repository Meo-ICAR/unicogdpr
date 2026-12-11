<?php

namespace App\Models;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Corretto
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // <-- ASSICURATI CHE SIA QUESTO
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

// use App\Models\Company;

class User extends Authenticatable implements FilamentUser, HasAvatar, HasDefaultTenant, HasTenants
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'email_verified_at', 'remember_token', 'last_company_id', 'holding_id', 'whatsapp_number', 'cf', 'azure_id', 'microsoft_id'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class)->withPivot('role')->withTimestamps();
    }

    public function socialiteUsers(): HasMany
    {
        return $this->hasMany(SocialiteUser::class);
    }

    public function employee(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Profilo polimorfico dell'utente (allineato al pattern usato da unicobpm),
     * usato dal motore RBAC condiviso (vedi App\Models\EmployeeType e helpers.php).
     * In questa applicazione il collegamento già popolato resta employee().
     */
    public function profile(): MorphTo
    {
        return $this->morphTo();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'company-admin') {
            // Il portale di sola consultazione è riservato a chi è collegato ad almeno una company
            return $this->companies()->exists();
        }

        return true; // Il DPO accede a Filament
    }

    // Restituisce tutte le aziende attive censite (il DPO le gestisce tutte,
    // ma le aziende disattivate non compaiono nello switcher tenant).
    public function getTenants(Panel $panel): array|Collection
    {
        if ($panel->getId() === 'company-admin') {
            return $this->companies()->where('is_active', true)->get();
        }

        return Company::where('is_active', true)->get();
    }

    /**
     * Al login riporta sull'ultima azienda su cui si stava lavorando; se non
     * è più accessibile o attiva, Filament ricade sulla prima disponibile.
     */
    public function getDefaultTenant(Panel $panel): ?Model
    {
        if (! $this->last_company_id) {
            return $this->getTenants($panel)->first();
        }

        return $this->getTenants($panel)->firstWhere('id', $this->last_company_id)
            ?? $this->getTenants($panel)->first();
    }

    /**
     * Immagine profilo dell'account Google/Microsoft collegato (se presente).
     */
    public function getFilamentAvatarUrl(): ?string
    {
        return $this->socialiteUsers()->whereNotNull('avatar')->latest('updated_at')->value('avatar');
    }

    public function canAccessTenant(Model $tenant): bool
    {
        if (Filament::getCurrentPanel()?->getId() === 'company-admin') {
            return $this->companies()->whereKey($tenant->getKey())->exists();
        }

        return true; // Il DPO ha accesso a qualsiasi tenant
    }

    public function holding(): BelongsTo
    {
        return $this->belongsTo(Holding::class);
    }
}
