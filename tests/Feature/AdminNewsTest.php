<?php

namespace Tests\Feature;

use App\Models\Admin;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_an_authenticated_admin_can_publish_news(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/admin/create')->assertRedirect('/admin');
        $this->get('/dashboard')->assertRedirect('/admin');

        $this->post('/admin-dashboard', [
            'admin_email' => 'admin@example.test',
            'password' => 'incorrect',
        ])->assertRedirect('/admin')->assertSessionHasErrors('credentials');

        $this->post('/admin-dashboard', [
            'admin_email' => 'admin@example.test',
            'password' => 'Lab10Demo!2026',
            'remember' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated('admin');
        $this->assertNotEmpty(Admin::firstOrFail()->getRememberToken());
        $this->from('/admin/create')->post('/admin/create')
            ->assertRedirect('/admin/create')
            ->assertSessionHasErrors(['title', 'description', 'content']);

        $news = [
            'title' => 'Lab 10 news',
            'description' => 'Summary',
            'content' => '<script>alert("example")</script>',
        ];

        $this->post('/admin/create', $news)
            ->assertRedirect('/admin/create')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('news', $news);
        $this->get('/news')->assertOk()->assertSee($news['title'])->assertSee($news['content']);

        $this->post('/logout')->assertRedirect('/admin');
        $this->assertGuest('admin');
        $this->get('/dashboard')->assertRedirect('/admin');
    }
}
