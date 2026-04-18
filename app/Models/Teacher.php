@@ -0,0 +1,39 @@
<?php
namespaceApp\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Score;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['nip', 'name', 'gender', 'birth_date', 'address', 'photo'];

    protected $casts = [
        'birth_date' => 'date'
    ];

    public function grades()
    {
        return $this->belongsToMany(Grade::class, 'grade_teachers');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teachers');
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/default-teacher.jpg');
    }
}