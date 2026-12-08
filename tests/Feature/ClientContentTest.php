<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\{SiteStatistic,School,GalleryAlbum};
use Database\Seeders\ClientContent20261129Seeder;
class ClientContentTest extends TestCase {
 use RefreshDatabase;
 public function test_approved_content_is_published_once_without_fake_coordinates(): void {
  $this->withoutVite();Storage::fake('public');
  $photos=[['path'=>'ecosync/test-planting-1.jpg'],['path'=>'ecosync/test-planting-2.jpg']];
  $manifest=tempnam(sys_get_temp_dir(),'ecosync-content-test-');file_put_contents($manifest,json_encode($photos));config(['client_content.photo_manifest'=>$manifest]);
  foreach($photos as $photo)Storage::disk('public')->put($photo['path'],'test fixture');
  $this->seed(ClientContent20261129Seeder::class);$this->seed(ClientContent20261129Seeder::class);
  $this->assertSame(1230,SiteStatistic::where('key','planted_trees')->first()->value);
  $this->assertSame(20,SiteStatistic::where('key','partner_schools')->first()->value);
  $student=SiteStatistic::where('key','participating_students')->first();$this->assertSame(200,$student->value);$this->assertSame('+',$student->suffix);
  $this->assertSame(14,School::count());$this->assertSame(0,School::whereNotNull('latitude')->count());
  $this->assertDatabaseHas('schools',['name'=>'Osnovna škola Nikola Tesla','city'=>'Vinča','municipality'=>'Grocka']);
  $album=GalleryAlbum::where('slug','sadnja-2025')->first();$this->assertSame(count($photos),$album->images()->count());
  $this->get('/sr/nas-zeleni-trag')->assertOk()->assertSee('2025.')->assertSee('20 partnerskih škola')->assertSee('Pranjani');
  $this->get('/en/galerija/sadnja-2025')->assertOk()->assertSee('Planting in 2025');unlink($manifest);
 }
}
