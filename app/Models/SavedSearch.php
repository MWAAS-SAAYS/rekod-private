<?php
declare(strict_types=1);
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class SavedSearch extends Model
{
    protected $fillable = ['user_id','field_taxonomy_id','county_id','town_id','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function fieldTaxonomy(): BelongsTo { return $this->belongsTo(FieldTaxonomy::class); }
}
