<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\DocTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminTemplatesTest extends TestCase
{
    use RefreshDatabase;

    private string $store;

    protected function setUp(): void
    {
        parent::setUp();
        $this->store = sys_get_temp_dir().'/tpl-test-'.uniqid();
        mkdir($this->store.'/app', 0775, true);
        $this->app->useStoragePath($this->store);
    }

    protected function tearDown(): void
    {
        exec('rm -rf '.escapeshellarg($this->store));
        parent::tearDown();
    }

    private function user(string $role = 'owner'): User
    {
        return User::query()->create(['name' => ucfirst($role), 'email' => $role.'@jflsolar.test', 'password' => 'a long test password', 'role' => $role, 'active' => true, 'must_change_password' => false]);
    }

    private function upload(User $u, array $files, string $title = 'Quotation template'): TestResponse
    {
        return $this->actingAs($u, 'web')->post('/admin/templates', ['title' => $title, 'notes' => "One page.\nValid 1 week.", 'files' => $files]);
    }

    public function test_guests_cannot_see_or_download_templates(): void
    {
        $this->get('/admin/templates')->assertRedirect('/admin/login');
        $t = DocTemplates::create('X', '', [UploadedFile::fake()->createWithContent('q.html', '<p>x</p>')], 'Owner');
        $this->get('/admin/templates/'.$t['id'].'/1')->assertRedirect('/admin/login');
    }

    public function test_staff_upload_list_and_download(): void
    {
        $editor = $this->user('editor');
        $this->actingAs($editor, 'web')->get('/admin/templates')->assertOk()->assertSee('No templates yet')->assertSee('href="/admin/templates"', false);

        $this->upload($editor, [
            UploadedFile::fake()->createWithContent('Quotation Template.html', '<html><script>alert(1)</script></html>'),
            UploadedFile::fake()->createWithContent('sample.pdf', "%PDF-1.4\n%test"),
        ])->assertRedirect('/admin/templates')->assertSessionHas('status', '“Quotation template” uploaded.');

        $t = DocTemplates::all()[0];
        $this->assertSame(['Quotation Template.html', 'sample.pdf'], array_column($t['files'], 'name'));
        $this->actingAs($editor, 'web')->get('/admin/templates')->assertSee('Quotation template')->assertSee('Quotation Template.html')
            ->assertSee('/admin/templates/'.$t['id'].'/2', false)->assertDontSee('/admin/templates/'.$t['id'].'/delete', false);

        $r = $this->actingAs($editor, 'web')->get('/admin/templates/'.$t['id'].'/1')->assertOk();
        $this->assertStringContainsString('attachment', $r->headers->get('Content-Disposition'));
        $this->assertSame('application/octet-stream', $r->headers->get('Content-Type'));
        $this->assertSame('nosniff', $r->headers->get('X-Content-Type-Options'));
        $this->actingAs($editor, 'web')->get('/admin/templates/'.$t['id'].'/3')->assertNotFound();
    }

    public function test_bad_uploads_are_rejected_with_the_title_kept(): void
    {
        $owner = $this->user();
        $this->upload($owner, [UploadedFile::fake()->createWithContent('run.php', '<?php echo 1;')])
            ->assertRedirect('/admin/templates#upload')->assertSessionHasErrors(['files'], null, 'upload')->assertSessionHasInput('title', 'Quotation template');
        $this->upload($owner, [])->assertSessionHasErrors(['files'], null, 'upload');
        $this->upload($owner, [UploadedFile::fake()->createWithContent('a.pdf', '%PDF-')], '')->assertSessionHasErrors(['files'], null, 'upload');
        $this->assertSame([], DocTemplates::all());
    }

    public function test_only_owners_delete(): void
    {
        $t = DocTemplates::create('SOA template', '', [UploadedFile::fake()->createWithContent('soa.html', '<p>x</p>')], 'Owner');
        $this->actingAs($this->user('editor'), 'web')->post('/admin/templates/'.$t['id'].'/delete')->assertRedirect('/admin');
        $this->assertNotNull(DocTemplates::find($t['id']));

        $owner = $this->user();
        $this->actingAs($owner, 'web')->get('/admin/templates')->assertSee('/admin/templates/'.$t['id'].'/delete', false);
        $this->actingAs($owner, 'web')->post('/admin/templates/'.$t['id'].'/delete')
            ->assertRedirect('/admin/templates')->assertSessionHas('status', '“SOA template” deleted.');
        $this->assertNull(DocTemplates::find($t['id']));
        $this->assertDirectoryDoesNotExist($this->store.'/app/templates/'.$t['id']);
    }
}
