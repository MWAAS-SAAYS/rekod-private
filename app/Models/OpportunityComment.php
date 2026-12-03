<?php
declare(strict_types=1);
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class OpportunityComment extends Model
{
    protected $fillable = ['user_id', 'opportunity_id', 'parent_id', 'body', 'is_visible'];
    protected $casts = ['is_visible' => 'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function opportunity(): BelongsTo { return $this->belongsTo(Opportunity::class); }
    public function replies(): HasMany { return $this->hasMany(self::class, 'parent_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_id'); }
}
