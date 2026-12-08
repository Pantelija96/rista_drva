<?php
namespace Tests\Feature;

use App\Models\{Tree, TreeSpecies, TreeGroup, School, SchoolGeneration, TreeAdoption};
use App\Services\{Adoptions, AdoptionCertificates, PublicMapData};
use App\Support\BrandAssets;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class MapBrandingTest extends TestCase
{
    use RefreshDatabase;

    private const STATEMENT = 'Projekat je finansijski podržala kompanija dm drogerie markt kroz konkurs ,,Budućnost koja inspiriše". Za sadržaj i realizaciju Projekta, uključujući, volonterske akcije, isključivo odgovara Primalac donacije, a izneti stavovi ne predstavljaju nužno stavove kompanije dm.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
    }

    public function test_exact_statement_is_rendered_once_in_shared_footer_for_both_languages(): void
    {
        foreach (['sr','en'] as $locale) {
            $this->assertSame(self::STATEMENT, trans('branding.funding_statement', [], $locale));
            foreach (['','/nasa-misija','/pridruzi-se','/nas-zeleni-trag','/galerija','/kontakt'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk()->assertSee(self::STATEMENT)
                    ->assertDontSee('PROJEKAT FINANSIRA')->assertDontSee('Glavni finansijer projekta')->assertDontSee('Main project funder:');
                $dom = new \DOMDocument;
                @$dom->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
                $xpath = new \DOMXPath($dom);
                $statements = $xpath->query('//*[@id="footer"]//section[contains(@class,"ngo-funding-statement")]/p');
                $this->assertCount(1,$statements);
                $this->assertSame(self::STATEMENT,$statements[0]->textContent);
                $this->assertSame('sr-Latn',$statements[0]->getAttribute('lang'));
                $this->assertSame(1,substr_count($response->getContent(),e(self::STATEMENT)));
                $response->assertSee($locale==='en'?'Digital implementation:':'Digitalna realizacija:')->assertSee('https://s2d2.rs');
                $this->assertSame(0,$xpath->query('//*[@id="footer"]//img[contains(translate(@src,"DM","dm"),"dm-logo")]')->length);
            }
        }
    }

    public function test_map_uses_original_composition_with_current_controls_and_no_demo_data(): void
    {
        $this->get('/en/nas-zeleni-trag')->assertOk()->assertSee('ngo-map-toolbar')->assertSee('ngo-map-layout')->assertSee('ngo-tree-sidebar')->assertSee('ngo-tree-detail')->assertSee('Discover trees and locations')->assertSee('Additional filters')->assertDontSee('ECOSYNC_TREES')->assertDontSee('map-serbia.svg');
        $this->get('/sr')->assertDontSee('class="ngo-payment"',false)->assertSee('ngo-header-language');
    }

    public function test_map_card_projection_has_public_metadata_without_private_contacts(): void
    {
        $school=School::create(['name'=>'QA school','city'=>'Beograd','status'=>'published','contact_email'=>'PRIVATE-SCHOOL@example.test']);
        $generation=SchoolGeneration::create(['school_id'=>$school->id,'graduation_year'=>2026,'planting_model'=>'symbolic_generation_tree','status'=>'published']);
        $species=TreeSpecies::create(['common_name'=>'Lipa','scientific_name'=>'Tilia','published'=>true]);
        $group=TreeGroup::create(['name'=>'QA group','school_id'=>$school->id,'school_generation_id'=>$generation->id,'published'=>true]);
        $tree=Tree::create(['tree_species_id'=>$species->id,'school_id'=>$school->id,'school_generation_id'=>$generation->id,'tree_group_id'=>$group->id,'latitude'=>44.678,'longitude'=>20.718,'public_visibility'=>true,'adoption_status'=>'available','description'=>str_repeat('Javni tekst ',100),'notes'=>'PRIVATE TREE NOTE','featured_image_path'=>'ecosync/test.jpg','planted_at'=>'2026-03-21']);
        $markers=app(PublicMapData::class)->markers(tree:$tree);$this->assertCount(1,$markers);$record=$markers[0];
        $this->assertSame('Tilia',$record['scientific_name']);$this->assertSame('QA group',$record['group_name']);
        $this->assertSame(route('schools.show',$school->slug),$record['school_url']);
        $this->assertSame(route('generations.show',[$school->slug,$generation]),$record['generation_url']);
        $this->assertSame(route('groups.show',$group->slug),$record['group_url']);
        $this->assertStringEndsWith('#adopt-modal',$record['adoption_url']);
        $this->assertLessThanOrEqual(603,mb_strlen($record['description']));
        $adoption=app(Adoptions::class)->request($tree,['guardian_name'=>'PRIVATE GUARDIAN NAME','guardian_email'=>'private@example.test','guardian_phone'=>'PRIVATE PHONE','adoption_type'=>'symbolic','public_display_preference'=>'anonymous'],hash('sha256',Str::uuid()));
        $adoption->update(['status'=>'active','email_verified_at'=>now(),'approved_at'=>now()]);
        $payload=app(PublicMapData::class)->markers(tree:$tree);
        $this->assertSame('Anonimni staratelj',$payload[0]['guardian']);$this->assertNull($payload[0]['adoption_url']);
        $json=json_encode($payload);foreach(['PRIVATE','private@example.test','verification_token_hash','contact_email'] as $private)$this->assertStringNotContainsString($private,$json);
    }

    public function test_central_logo_asset_updates_site_and_document_image_without_dm_branding(): void
    {
        $this->assertNull(BrandAssets::logoPath());
        $this->get('/sr')->assertSee('ngo-logo-placeholder')->assertSee('Privremena oznaka');
        config(['branding.logo_path'=>'assets/images/favicon.svg']);
        $this->get('/en')->assertOk()->assertSee('ngo-brand-image')->assertDontSee('ngo-logo-placeholder');
        $this->assertStringStartsWith('data:image/svg+xml;base64,',BrandAssets::documentImage());
        $this->assertSame(realpath(public_path('assets/images/favicon.svg')),BrandAssets::logoPath());
        $mail = new \App\Mail\WorkflowMail('Test branding', ['Test only']);
        $this->assertStringContainsString('data:image/svg+xml;base64,', $mail->render());
        $species=TreeSpecies::create(['common_name'=>'QA species','published'=>true]);
        $tree=Tree::create(['tree_species_id'=>$species->id,'public_visibility'=>true]);
        $documents=app(AdoptionCertificates::class);$data=$documents->treeData($tree);
        $this->assertTrue($data['brandOfficial']);
        $this->assertSame(BrandAssets::documentImage(),$data['brandImage']);
        $this->assertStringStartsWith('%PDF-',$documents->label($tree));
        $html=view('pdf.tree-label',$data)->render();$this->assertStringNotContainsString('dm drogerie',$html);
    }

    public function test_logo_config_cannot_read_outside_public_directory(): void
    {
        config(['branding.logo_path'=>'../composer.json']);
        $this->expectException(\RuntimeException::class);BrandAssets::logoPath();
    }
}
