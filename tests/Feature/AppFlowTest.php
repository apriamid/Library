<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\SkillType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AppFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $type = SkillType::factory()->create(['name' => 'Backend']);
        Skill::factory()->for($type)->create(['title' => 'Laravel']);

        $this->get('/home')->assertOk()->assertSee('Laravel')->assertSee('Backend');
        $this->get('/contact-us')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_seeders_create_admin_with_admin_role(): void
    {
        $this->seed();

        $this->assertSame('admin', User::where('email', 'admin@library.com')->value('role'));
        $this->assertGreaterThan(0, Skill::count());
    }

    public function test_login_redirects_by_role_and_rejects_bad_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->user()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('skills.index'));
        $this->post('/logout');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('skill-types.index'));
        $this->post('/logout');

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHas('error');
    }

    public function test_role_access_is_enforced(): void
    {
        $this->get('/skills')->assertRedirect('/login');

        $this->actingAs(User::factory()->user()->create())->get('/skills')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/skills')->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get('/skill-types')->assertForbidden();
        $this->actingAs(User::factory()->user()->create())->get('/skill-types')->assertOk();
    }

    public function test_admin_can_crud_skill_with_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $type = SkillType::factory()->create();

        $this->actingAs($admin)->get('/skills/create')->assertOk();

        $this->actingAs($admin)->post('/skills', [
            'skill_type_id' => $type->id,
            'title' => 'Python',
            'synopsis' => 'Data analysis',
            'image' => UploadedFile::fake()->image('python.png'),
        ])->assertRedirect(route('skills.index'));

        $skill = Skill::firstWhere('title', 'Python');
        $this->assertNotNull($skill);
        Storage::disk('public')->assertExists($skill->image);
        $oldImage = $skill->image;

        $this->actingAs($admin)->get("/skills/{$skill->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/skills/{$skill->id}", [
            'skill_type_id' => $type->id,
            'title' => 'Python 3',
            'synopsis' => 'Data analysis',
        ])->assertRedirect(route('skills.index'));
        $this->assertSame($oldImage, $skill->fresh()->image);
        $this->assertSame('Python 3', $skill->fresh()->title);

        $this->actingAs($admin)->get('/skills?q=Python')->assertOk()->assertSee('Python 3');

        $this->actingAs($admin)->delete("/skills/{$skill->id}")->assertRedirect(route('skills.index'));
        $this->assertModelMissing($skill);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_skill_validation_rejects_unknown_type(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/skills', ['skill_type_id' => 999, 'title' => 'x', 'synopsis' => 'y'])
            ->assertSessionHasErrors(['skill_type_id', 'image']);
    }

    public function test_user_can_crud_skill_type_and_cannot_delete_used_one(): void
    {
        $user = User::factory()->user()->create();

        $this->actingAs($user)->post('/skill-types', ['name' => 'Cloud', 'description' => 'Layanan cloud'])
            ->assertRedirect(route('skill-types.index'));
        $type = SkillType::firstWhere('name', 'Cloud');

        $this->actingAs($user)->get("/skill-types/{$type->id}/edit")->assertOk();
        $this->actingAs($user)->put("/skill-types/{$type->id}", ['name' => 'Cloud 2', 'description' => 'x'])
            ->assertRedirect(route('skill-types.index'));
        $this->assertSame('Cloud 2', $type->fresh()->name);

        Skill::factory()->for($type)->create();
        $this->actingAs($user)->delete("/skill-types/{$type->id}")
            ->assertRedirect(route('skill-types.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($type);

        $type->skills()->delete();
        $this->actingAs($user)->delete("/skill-types/{$type->id}")->assertSessionHas('success');
        $this->assertModelMissing($type);
    }
}
