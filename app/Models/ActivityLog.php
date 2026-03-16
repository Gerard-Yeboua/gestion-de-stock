<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'model_type',
        'model_id',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log(
        string $action,
        string $module,
        string $description,
        ?object $model = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        try {
            self::create([
                'user_id'     => auth()->id(),
                'action'      => $action,
                'module'      => $module,
                'description' => $description,
                'model_type'  => $model ? get_class($model) : null,
                'model_id'    => $model?->id,
                'ip_address'  => request()->ip(),
                'user_agent'  => substr(request()->userAgent() ?? '', 0, 255),
                'old_values'  => $oldValues,
                'new_values'  => $newValues,
            ]);
        } catch (\Exception $e) {
            Log::error('ActivityLog failed: ' . $e->getMessage());
        }
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'login'  => 'Connexion',
            'logout' => 'Déconnexion',
            'create' => 'Création',
            'update' => 'Modification',
            'delete' => 'Suppression',
            'view'   => 'Consultation',
            'export' => 'Export',
            default  => ucfirst($this->action),
        };
    }

    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'login'  => 'green',
            'logout' => 'gray',
            'create' => 'blue',
            'update' => 'yellow',
            'delete' => 'red',
            'view'   => 'purple',
            'export' => 'orange',
            default  => 'gray',
        };
    }

    public function getActionIconAttribute(): string
    {
        return match ($this->action) {
            'login'  => 'sign-in-alt',
            'logout' => 'sign-out-alt',
            'create' => 'plus-circle',
            'update' => 'edit',
            'delete' => 'trash-alt',
            'view'   => 'eye',
            'export' => 'download',
            default  => 'circle',
        };
    }
}
