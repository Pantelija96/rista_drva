<?php
namespace Database\Seeders;

use App\Models\{SiteStatistic,School,GalleryAlbum};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Explicit, repeatable publication of client-approved content from 29 November 2026. */
class ClientContent20261129Seeder extends Seeder
{
 public function run(): void
 {
  DB::transaction(function(){
   foreach([
    ['planted_trees','Posađena stabla','Planted trees',1230,null,0],
    ['partner_schools','Partnerske škole','Partner schools',20,null,1],
    ['participating_students','Učenika učestvovalo u sadnji','Students took part in planting',200,'+',4],
   ] as [$key,$label,$english,$value,$suffix,$sort]){
    $record=SiteStatistic::firstOrNew(['key'=>$key]);
    $translations=$record->translations ?? []; $translations['en']['label']=$english;
    $record->fill(['label'=>$label,'value'=>$value,'suffix'=>$suffix,'visible'=>true,'translations'=>$translations]);
    if(!$record->exists)$record->sort_order=$sort;
    $record->save();
   }
   foreach(config('client_content.schools') as $entry){
    $normalized=Str::slug($entry['name']);
    $school=School::all()->first(fn($s)=>Str::slug($s->name)===$normalized && mb_strtolower($s->city)===mb_strtolower($entry['city']));
    if(!$school){
     $school=School::create(['name'=>$entry['name'],'city'=>$entry['city'],'municipality'=>$entry['municipality']??null,'institution_type'=>$entry['type'],'description'=>'Partnerska škola — učešće u inicijativi tokom 2025. godine.','translations'=>['en'=>['description'=>'Partner school — participation in the initiative during 2025.']],'status'=>'published']);
    }
   }
   $manifest=config('client_content.photo_manifest', storage_path('app/private/imports/planting-2025.json'));
   if(is_file($manifest)){
    $photos=json_decode(file_get_contents($manifest),true,512,JSON_THROW_ON_ERROR);
    $album=GalleryAlbum::firstOrCreate(['slug'=>'sadnja-2025'],['title'=>'Sadnja 2025','description'=>'Fotografije sa prošlogodišnje sadnje, koje je dostavio EcoSync.','translations'=>['en'=>['title'=>'Planting in 2025','description'=>'Photos from last year’s planting activities, supplied by EcoSync.']],'category'=>'sadnje','published'=>true,'sort_order'=>0,'cover_image_path'=>$photos[0]['path']]);
    foreach($photos as $i=>$photo){
     if(!\Illuminate\Support\Facades\Storage::disk('public')->exists($photo['path']))throw new \RuntimeException('Prepared photo is missing.');
     $album->images()->firstOrCreate(['image_path'=>$photo['path']],['alt_text'=>'Sadnja stabala — Zelena diploma, 2025.','caption'=>'Sadnja stabala u okviru inicijative Zelena diploma, 2025.','translations'=>['en'=>['alt_text'=>'Tree planting — Zelena diploma, 2025.','caption'=>'Tree planting through the Zelena diploma initiative, 2025.']],'published'=>true,'sort_order'=>$i]);
    }
   }
  });
 }
}
