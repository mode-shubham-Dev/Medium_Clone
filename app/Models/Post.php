<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Post extends Model implements HasMedia
{

   
    use InteractsWithMedia;
    use HasFactory;
     protected $guarded = ['id']; 

     public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->width(400);

         $this
            ->addMediaConversion('large')
            ->width(1200);
    }
     public function user()
     {
        return $this->belongsTo(User::class);
     }

     public function category()
     {
         return $this->belongsTo(Category::class);
     }

     public function claps()
     {
         return $this->hasMany(Clap::class);
     }

     public function readTime($wordsPerMinute = 200 )
     {
         $wordCount = str_word_count(strip_tags($this->content));
         $minutes = ceil($wordCount / $wordsPerMinute); 
         return max(1,$minutes);
     }

   public function imageUrl($conversionName = '')
    {
        return $this->getFirstMedia()?->getUrl($conversionName) // Use uploaded media if it exists
            ?? asset('images/default.jpg');              // Otherwise, use the fallback
    }

    public function formattedDate()
    {
        return $this->created_at->format('M d, Y');
    }



}



