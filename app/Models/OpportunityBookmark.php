<?php
declare(strict_types=1);
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OpportunityBookmark extends Model
{
    protected $fillable = ['user_id', 'opportunity_id', 'folder'];
    protected $casts = ['user_id' => 'integer', 'opportunity_id' => 'integer'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }
}
