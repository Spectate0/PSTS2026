@@ -0,0 +1,35 @@
<?php
namespaceApp\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Grade;
use App\Models\Score;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'name', 'gender', 'birth_date', 'address', 'grade_id', 'photo'
    ];

    protected $casts = [
        'birth_date' => 'date'
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/default-student.jpg');
    }
}