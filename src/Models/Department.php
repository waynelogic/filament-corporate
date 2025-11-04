<?php

namespace Waynelogic\Corporate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Waynelogic\FilamentCms\Database\Traits\Activatable;
use Waynelogic\FilamentCms\Database\Traits\HasExternalId;
use Waynelogic\FilamentCms\Database\Traits\Sortable;

class Department extends Model
{
    use Activatable, HasExternalId, Sortable;

    protected array $slugs = [
        'slug' => 'name',
    ];

    protected $fillable = [
        'name',
        'slug',
        'phone',
        'email',
        'address',
        'coordinates',
        'preview_text',
        'description',
        'parent_id',
    ];

    public function parent() : BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }
    public function children() : HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }
    public function employees() : HasMany
    {
        return $this->hasMany(Employee::class, 'department_id');
    }

}
