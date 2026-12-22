<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $fillable = ['name', 'email', 'status', 'department_id'];

    public function department(): BelongsTo
    {
        return $this->belongsTo('App\\Models\\Department');
    }

    public function leaves(): HasMany
    {
        return $this->hasMany('App\\Models\\StaffLeave');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOnLeave(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->whereHas('leaves', function (Builder $q) use ($today) {
            $q->whereDate('start_date', '<=', $today)
              ->whereDate('end_date', '>=', $today);
        });
    }
}
