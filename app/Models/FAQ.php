<?php

namespace App\Models;

use App\Enities\Relations\MaterialTraits;
use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    use HasFactory;
    use ModelTrait;
    protected $table = 'frequently_asked_questions';
    protected $fillable = ['question_ar', 'question_en', 'answer_ar', 'answer_en'];
    public function getLocalAnswerAttribute()
    {
        return app()->getLocale() == 'en' ? $this->answer_en : $this->answer_ar;
    }
    public function getLocalQuestionAttribute()
    {
        return app()->getLocale() == 'en' ? $this->question_en : $this->question_ar;
    }
    public function scopeOfSearch($query, $search)
    {
        return app()->getLocale() == 'ar' ?
            $query->where('question_ar', 'like', "%$search%")->orWhere('answer_ar', 'like', "%$search%") :
            $query->where('question_en', 'like', "%$search%")->orWhere('answer_en', 'like', "%$search%");
    }
}
