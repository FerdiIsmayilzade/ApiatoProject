<?php

namespace Tests\Feature;

use App\Containers\AppSection\Authorization\Data\Repositories\RoleRepository;
use App\Containers\AppSection\Blog\Models\Blog;
use App\Containers\AppSection\Contact\Models\Contact;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Resume\Models\Resume;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

final class PortfolioFlowsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_resume_download_and_blog_article_rendering_use_published_database_content(): void
    {
        Profile::query()->create(['name' => 'CV Tester', 'headline' => 'Backend Developer', 'bio' => 'A real profile summary.', 'email' => 'cv@example.test', 'location' => 'Baku', 'is_active' => true]);
        Project::query()->create(['title' => 'Selected existing project', 'slug' => 'selected-existing-project', 'summary' => 'Project description.', 'is_published' => true]);
        Resume::query()->create(['title' => 'Computer Engineering', 'organization' => 'ASOIU', 'type' => 'education', 'is_published' => true]);
        Resume::query()->create(['title' => 'Backend', 'type' => 'skill', 'description' => 'PHP · Laravel', 'is_published' => true]);
        Blog::query()->create(['title' => 'Architecture Notes', 'slug' => 'architecture-notes', 'category' => 'Architecture', 'excerpt' => 'A short note.', 'body' => "## Clear boundaries\n\nUse **small modules**.", 'published_at' => now(), 'is_published' => true]);

        $this->get('/blog')->assertOk()->assertSee('Architecture')->assertSee('1 min read');
        $this->get('/blog/architecture-notes')->assertOk()->assertSee('<h2>Clear boundaries</h2>', false)->assertSee('<strong>small modules</strong>', false);
        $this->get('/resume')->assertOk()->assertSee('CV Tester')->assertSee('Computer Engineering')->assertSee('PHP · Laravel')->assertSee('Selected existing project');

        $pdf = $this->get('/resume/pdf')->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename="cv-tester-CV.pdf"');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
    }

    public function test_public_pages_show_published_database_content(): void
    {
        Profile::query()->create(['name' => 'Portfolio Tester', 'headline' => 'Developer', 'bio' => 'Thoughtful software.', 'is_active' => true]);
        Project::query()->create(['title' => 'Published project', 'slug' => 'published-project', 'summary' => 'Project summary', 'category' => 'Backend Development', 'role' => 'Backend Developer', 'tech_stack' => 'PHP, Laravel', 'description' => 'Project details', 'is_published' => true]);
        Blog::query()->create(['title' => 'Published article', 'slug' => 'published-article', 'excerpt' => 'Article excerpt', 'category' => 'Backend', 'body' => "## Article body\n\nA **formatted** paragraph.", 'published_at' => now(), 'is_published' => true]);
        Blog::query()->create(['title' => 'Draft article', 'slug' => 'draft-article', 'body' => 'Private draft', 'is_published' => false]);
        Resume::query()->create(['title' => 'Published skill', 'type' => 'skill', 'is_published' => true]);

        $this->get('/')->assertOk()->assertSee('Portfolio Tester')->assertSee('Published project')->assertSee('Backend Development')->assertSee('View details');
        $this->get('/about')->assertRedirect('/#about');
        $this->get('/projects')->assertRedirect('/#work');
        $this->get('/experience')->assertRedirect('/#capabilities');
        $this->get('/contact')->assertRedirect('/#contact');
        $this->get('/projects/published-project')->assertOk()->assertSee('Project details')->assertSee('Backend Developer');
        $this->get('/writing')->assertOk()->assertSee('Published article')->assertDontSee('Draft article');
        $this->get('/blog')->assertOk()->assertSee('Published article')->assertSee('Backend')->assertSee('1 min read');
        $this->get('/writing/published-article')->assertOk()->assertSee('<h2>Article body</h2>', false)->assertSee('<strong>formatted</strong>', false);
        $this->get('/blog/published-article')->assertOk()->assertSee('<h2>Article body</h2>', false);
        $this->get('/writing/draft-article')->assertNotFound();
        $this->get('/resume')->assertOk()->assertSee('Published skill')->assertSee('Download CV');
        $pdf = $this->get('/resume/pdf')->assertOk()->assertHeader('content-type', 'application/pdf')->assertHeader('content-disposition', 'attachment; filename="portfolio-tester-CV.pdf"');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->get('/login')->assertOk()->assertSee('Welcome back.');
    }

    public function test_public_pages_keep_legacy_image_urls_and_show_image_fallbacks(): void
    {
        Profile::query()->create(['name' => 'Legacy image profile', 'avatar_url' => 'https://legacy.example.test/avatar.jpg', 'is_active' => true]);
        Project::query()->create(['title' => 'Legacy image project', 'slug' => 'legacy-image-project', 'image_url' => 'https://legacy.example.test/project.jpg', 'is_published' => true]);
        Project::query()->create(['title' => 'No image project', 'slug' => 'no-image-project', 'is_published' => true]);
        Blog::query()->create(['title' => 'Legacy image article', 'slug' => 'legacy-image-article', 'cover_image' => 'https://legacy.example.test/cover.jpg', 'body' => 'Article text', 'published_at' => now(), 'is_published' => true]);
        Blog::query()->create(['title' => 'No image article', 'slug' => 'no-image-article', 'body' => 'Article text', 'published_at' => now(), 'is_published' => true]);

        $this->get('/')->assertOk()->assertSee('https://legacy.example.test/avatar.jpg')->assertSee('https://legacy.example.test/project.jpg');
        $this->get('/projects/no-image-project')->assertOk()->assertSee('Project image');
        $this->get('/writing')->assertOk()->assertSee('https://legacy.example.test/cover.jpg');
        $this->get('/writing/no-image-article')->assertOk()->assertSee('Article cover');
    }

    public function test_profile_initials_and_project_classification_are_visible_on_public_pages(): void
    {
        Profile::query()->create([
            'name' => 'Fərdi Ismayilov',
            'headline' => 'Backend Developer | Computer Engineering Student | PHP & Laravel',
            'bio' => "I am a Computer Engineering student.\n\nI build backend applications.",
            'location' => 'Baku, Azerbaijan',
            'social_links' => '{}',
            'is_active' => true,
        ]);
        Project::query()->create([
            'title' => 'Classified project',
            'slug' => 'classified-project',
            'summary' => 'A backend project summary.',
            'category' => 'Backend Development',
            'role' => 'Backend Developer',
            'tech_stack' => 'PHP, Laravel',
            'description' => 'Detailed backend project content.',
            'is_published' => true,
        ]);

        $this->get('/')->assertOk()
            ->assertSee('FI profile avatar')
            ->assertSee('Baku, Azerbaijan')
            ->assertSee('Backend Development')
            ->assertSee('PHP')
            ->assertSee('View details');
        $this->get('/projects/classified-project')->assertOk()
            ->assertSee('Backend Development')
            ->assertSee('Backend Developer')
            ->assertSee('Detailed backend project content.');
    }

    public function test_login_logout_and_admin_authorization(): void
    {
        $this->get('/admin')->assertRedirect();

        $regularUser = User::factory()->createOne(['email' => 'viewer@example.test']);
        $this->actingAs($regularUser, 'web')->get('/admin')->assertForbidden();

        $admin = User::factory()->createOne(['email' => 'admin-test@example.test']);
        app(RoleRepository::class)->makeSuperAdmin($admin);
        $this->actingAs($admin, 'web')->get('/admin')->assertOk()->assertSee('Welcome back');

        auth('web')->logout();
        $loginPassword = Str::random(32);
        $loginUser = User::factory()->createOne(['email' => 'login-test@example.test', 'password' => Hash::make($loginPassword)]);
        $this->post('/login', ['email' => $loginUser->email, 'password' => $loginPassword])->assertRedirect();
        $this->assertAuthenticatedAs($loginUser, 'web');
        $this->post('/logout')->assertRedirect();
        $this->assertGuest('web');
    }

    public function test_admin_can_manage_content_resume_profile_and_messages(): void
    {
        Storage::fake('public');
        $admin = User::factory()->createOne(['email' => 'content-admin@example.test']);
        app(RoleRepository::class)->makeSuperAdmin($admin);
        $this->actingAs($admin, 'web');

        $projectUpload = UploadedFile::fake()->image('project.png')->size(350);
        $this->post('/admin/projects', ['title' => 'CRUD project', 'slug' => 'crud-project', 'summary' => 'Original summary', 'category' => 'Backend Development', 'role' => 'Backend Developer', 'image_url' => $projectUpload, 'is_published' => '1'])
            ->assertRedirect();
        $project = Project::query()->where('slug', 'crud-project')->firstOrFail();
        $projectImage = $project->image_url;
        $projectPath = str_replace('/storage/', '', parse_url($projectImage, PHP_URL_PATH));
        Storage::disk('public')->assertExists($projectPath);
        $this->put('/admin/projects/' . $project->id, ['title' => 'Updated project', 'slug' => 'crud-project', 'category' => 'Software Engineering', 'role' => 'Backend Engineer', 'is_published' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Updated project', 'category' => 'Software Engineering', 'role' => 'Backend Engineer', 'image_url' => $projectImage]);

        $blogUpload = UploadedFile::fake()->image('cover.png')->size(350);
        $this->post('/admin/blogs', ['title' => 'CRUD article', 'slug' => 'crud-article', 'category' => 'Engineering', 'body' => 'Article text', 'cover_image' => $blogUpload, 'is_published' => '1'])
            ->assertRedirect();
        $article = Blog::query()->where('slug', 'crud-article')->firstOrFail();
        $blogImage = $article->cover_image;
        $blogPath = str_replace('/storage/', '', parse_url($blogImage, PHP_URL_PATH));
        Storage::disk('public')->assertExists($blogPath);
        $this->put('/admin/blogs/' . $article->id, ['title' => 'Updated article', 'slug' => 'crud-article', 'category' => 'Architecture', 'body' => 'Updated text', 'is_published' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('blogs', ['id' => $article->id, 'title' => 'Updated article', 'category' => 'Architecture', 'cover_image' => $blogImage]);

        $avatarUpload = UploadedFile::fake()->image('avatar.jpg')->size(350);
        $this->post('/admin/profile', [
            'name' => 'Managed profile', 'headline' => 'Developer', 'bio' => "A multiline\nbiography.",
            'email' => 'profile@example.test', 'location' => 'Baku', 'avatar_url' => $avatarUpload,
            'social_links' => '{"github":"https://github.com/example"}', 'is_active' => '1',
        ])
            ->assertRedirect();
        $profile = Profile::query()->where('name', 'Managed profile')->firstOrFail();
        $avatarImage = $profile->avatar_url;
        $avatarPath = str_replace('/storage/', '', parse_url($avatarImage, PHP_URL_PATH));
        Storage::disk('public')->assertExists($avatarPath);
        $this->assertDatabaseHas('profiles', ['id' => $profile->id, 'bio' => "A multiline\nbiography.", 'location' => 'Baku', 'avatar_url' => $avatarImage]);
        $this->put('/admin/profile/' . $profile->id, [
            'name' => 'Updated profile', 'headline' => 'Engineer', 'email' => 'profile@example.test',
            'location' => 'Ganja', 'social_links' => '{"github":"https://github.com/updated"}', 'is_active' => '1',
        ])
            ->assertRedirect();
        $this->assertDatabaseHas('profiles', ['id' => $profile->id, 'name' => 'Updated profile', 'location' => 'Ganja', 'avatar_url' => $avatarImage]);
        Storage::disk('public')->assertExists($avatarPath);
        $replacementAvatar = UploadedFile::fake()->image('avatar-replacement.png')->size(400);
        $this->put('/admin/profile/' . $profile->id, [
            'name' => 'Updated profile', 'headline' => 'Engineer', 'email' => 'profile@example.test',
            'location' => 'Ganja', 'social_links' => '{"github":"https://github.com/updated"}', 'is_active' => '1',
            'avatar_url' => $replacementAvatar,
        ])->assertRedirect();
        $replacementUrl = $profile->fresh()->avatar_url;
        $replacementPath = str_replace('/storage/', '', parse_url($replacementUrl, PHP_URL_PATH));
        Storage::disk('public')->assertExists($replacementPath);
        Storage::disk('public')->assertMissing($avatarPath);

        $this->post('/admin/resume', ['title' => 'Managed experience', 'type' => 'experience', 'organization' => 'Studio', 'is_published' => '1'])
            ->assertRedirect();
        $resume = Resume::query()->where('title', 'Managed experience')->firstOrFail();
        $this->put('/admin/resume/' . $resume->id, ['title' => 'Updated experience', 'type' => 'experience', 'is_published' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('resumes', ['id' => $resume->id, 'title' => 'Updated experience']);
        $this->post('/admin/resume', ['title' => 'Published skill', 'type' => 'skill', 'is_published' => '1'])
            ->assertRedirect();
        $skill = Resume::query()->where('title', 'Published skill')->firstOrFail();
        $this->put('/admin/resume/' . $skill->id, ['title' => 'Updated skill', 'type' => 'skill', 'description' => 'Updated skill notes', 'is_published' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('resumes', ['id' => $skill->id, 'title' => 'Updated skill', 'description' => 'Updated skill notes']);
        $this->get('/resume')->assertOk()->assertSee('Updated skill');

        $this->delete('/admin/projects/' . $project->id)->assertRedirect();
        $this->delete('/admin/blogs/' . $article->id)->assertRedirect();
        $this->delete('/admin/profile/' . $profile->id)->assertRedirect();
        $this->delete('/admin/resume/' . $resume->id)->assertRedirect();
        $this->delete('/admin/resume/' . $skill->id)->assertRedirect();

        $this->postJson('http://api.apiato.test/v1/contacts', [
            'name' => 'A visitor', 'email' => 'visitor@example.test', 'subject' => 'A question', 'message' => 'Please contact me.',
        ])->assertCreated();
        $contact = Contact::query()->where('email', 'visitor@example.test')->firstOrFail();
        $this->get('/admin/contacts/' . $contact->id)->assertOk()->assertSee('Please contact me.');
        $this->patch('/admin/contacts/' . $contact->id, ['status' => 'read'])->assertRedirect();
        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'status' => 'read']);
        $this->delete('/admin/contacts/' . $contact->id)->assertRedirect();
    }

    public function test_admin_form_pages_render_expected_controls_and_show_profile_validation(): void
    {
        $admin = User::factory()->createOne(['email' => 'forms-admin@example.test']);
        app(RoleRepository::class)->makeSuperAdmin($admin);
        $this->actingAs($admin, 'web');

        $this->get('/admin/profile/new')->assertOk()->assertSee('name="name"', false)->assertSee('type="email"', false)->assertSee('name="avatar_url"', false)->assertSee('type="file"', false)->assertSee('enctype="multipart/form-data"', false)->assertSee('name="social_links"', false);
        $this->get('/admin/projects/create')->assertOk()->assertSee('name="slug"', false)->assertSee('name="category"', false)->assertSee('name="role"', false)->assertSee('name="image_url"', false)->assertSee('accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"', false)->assertSee('type="checkbox"', false);
        $this->get('/admin/blogs/create')->assertOk()->assertSee('name="body"', false)->assertSee('name="category"', false)->assertSee('name="published_at"', false)->assertSee('name="cover_image"', false)->assertSee('type="file"', false);
        $this->get('/admin/resume/new')->assertOk()->assertSee('name="start_date"', false)->assertSee('name="type"', false);

        $this->from('/admin/profile/new')->post('/admin/profile', ['name' => '', 'email' => 'not-an-email'])->assertSessionHasErrors(['name', 'email']);
        $this->assertDatabaseMissing('profiles', ['email' => 'not-an-email']);
        $this->from('/admin/profile/new')->post('/admin/profile', [
            'name' => 'Invalid image profile',
            'avatar_url' => UploadedFile::fake()->create('portrait.gif', 200, 'image/gif'),
        ])->assertSessionHasErrors('avatar_url');
        $this->from('/admin/profile/new')->post('/admin/profile', [
            'name' => 'Oversized image profile',
            'avatar_url' => UploadedFile::fake()->create('large.jpg', 5121, 'image/jpeg'),
        ])->assertSessionHasErrors('avatar_url');
    }

    public function test_duplicate_content_slugs_return_validation_errors(): void
    {
        $admin = User::factory()->createOne(['email' => 'duplicate-admin@example.test']);
        app(RoleRepository::class)->makeSuperAdmin($admin);
        $this->actingAs($admin, 'web');
        Project::query()->create(['title' => 'Existing', 'slug' => 'taken', 'is_published' => false]);

        $this->from('/admin/projects/create')
            ->post('/admin/projects', ['title' => 'Duplicate', 'slug' => 'taken'])
            ->assertSessionHasErrors('slug');
    }
}
