@@ -0,0 +1,24 @@
<?php
namespaceApp\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use App\Models\Score;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'credits', 'description'];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teachers');
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}