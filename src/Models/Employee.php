<?php namespace Waynelogic\Corporate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Waynelogic\FilamentCms\Database\Traits\Activatable;
use Waynelogic\FilamentCms\Database\Traits\Sluggable;
use Waynelogic\FilamentCms\Database\Traits\Sortable;

class Employee extends Model implements HasMedia
{
    use InteractsWithMedia, Sluggable, Sortable, Activatable;

    protected $fillable = [
        'name',
        'slug',
        'middle_name',
        'last_name',
        'email',
        'phone',
        'post',
        'preview_text',
        'department_id',
    ];

    protected array $slugs = [
        'slug' => ['last_name', 'name', 'middle_name'],
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute() : string
    {
        $fName = [$this->name, $this->middle_name, $this->last_name];
        return implode(' ', array_filter($fName));
    }

    public function getAvatarAttribute() : string
    {
        return $this->getFirstMediaUrl('employee_avatars');
    }

    public function department() : BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
