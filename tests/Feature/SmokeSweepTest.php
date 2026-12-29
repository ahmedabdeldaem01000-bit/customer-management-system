<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Rule;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
use Throwable;

/**
 * Walks every route in the application as every role and records anything
 * that answers with a 500, so real server errors cannot hide.
 */
class SmokeSweepTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int,string> */
    protected array $failures = [];

    /** @var array<int,string> */
    protected array $ok = [];

    protected int $obLevel = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->obLevel = ob_get_level();
        $this->seed();
    }

    protected function tearDown(): void
    {
        while (ob_get_level() > $this->obLevel) {
            ob_end_clean();
        }

        parent::tearDown();
    }

    public function test_every_route_as_every_role(): void
    {
        $roles = [
            'guest' => null,
            'user' => User::where('rule_id', 1)->first(),
            'author' => User::where('rule_id', 2)->first(),
            'admin' => User::where('rule_id', 3)->first(),
            'manager' => User::where('rule_id', 4)->first(),
        ];

        foreach ($roles as $name => $user) {
            if ($name !== 'guest' && ! $user) {
                $this->failures[] = "SETUP: no user found for role {$name}";
            }
        }

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (str_starts_with($uri, '_ignition') || str_starts_with($uri, 'api/') || str_starts_with($uri, 'storage/')) {
                continue;
            }
            if (in_array('GET', $route->methods(), true)) {
                $path = $this->fillPlaceholders($uri);
                foreach ($roles as $name => $user) {
                    $this->hit($name, $user, 'GET', $path);
                }
            }
        }

        // Writes, one case per route name that matters.
        $this->sweepWrites($roles);

        // Ids that do not exist must be a clean 404, never a 500.
        $missing = [
            '/articles/999999',
            '/category/999999/article',
            '/admin/article/999999',
            '/admin/article/999999/edit',
            '/admin/category/999999',
            '/admin/comment/999999',
            '/admin/user/999999',
            '/admin/author/999999',
            '/admin/rule/999999',
            '/admin/admin/999999',
            '/admin/profile/999999',
            '/Author/post/999999',
        ];
        foreach ($missing as $path) {
            foreach (['guest', 'user', 'author', 'admin', 'manager'] as $name) {
                $this->hit($name, $roles[$name], 'GET', $path);
            }
        }

        // Odd input that used to break pages.
        foreach (['/article?search=%27%20or%201%3D1%20--', '/article?search[]=a', '/article?page=99999', '/category?page=99999'] as $path) {
            $this->hit('guest', null, 'GET', $path);
        }

        if ($this->failures) {
            $report = "\n\n=== 500 / EXCEPTION SWEEP ===\n" . implode("\n", $this->failures)
                . "\n\n=== checked OK: " . count($this->ok) . " requests ===\n";
            $this->fail($report);
        }

        $this->assertSame([], $this->failures, implode("\n", $this->failures));
        $this->assertGreaterThan(350, count($this->ok), 'the sweep should walk the whole route table');
    }

    private function sweepWrites(array $roles): void
    {
        $article = Article::where('status', 'published')->first();
        $category = Category::first();
        $comment = Comment::first();
        $contact = Contact::first();
        $setting = Setting::first();
        $rule = Rule::first();
        $admin = User::where('rule_id', 3)->first();
        $author = User::where('rule_id', 2)->first();
        $plain = User::where('rule_id', 1)->first();

        $cases = [
            // site
            ['guest', 'POST', '/contact/store', ['name' => 'Sweep', 'email' => 'sweep@example.com', 'phone' => '01000000000', 'subject' => 'Sweep', 'message' => 'Hello from the sweep']],
            ['guest', 'POST', '/contact/store', ['name' => '', 'email' => 'not-an-email', 'phone' => '', 'subject' => '', 'message' => '']],
            ['user', 'POST', '/comment/store', ['article_id' => $article?->id, 'content' => 'Sweep comment']],
            ['user', 'POST', '/comment/store', ['article_id' => 999999, 'content' => 'Missing article']],
            ['user', 'POST', "/articles/{$article?->id}/rate", ['rating' => 5]],
            ['user', 'POST', "/articles/{$article?->id}/rate", ['rating' => 99]],
            ['user', 'POST', "/articles/{$article?->id}/toggle-like", ['type' => 'like']],
            ['user', 'POST', "/articles/{$article?->id}/toggle-like", ['type' => 'nonsense']],
            ['user', 'POST', '/wishlist', ['article_id' => $article?->id]],
            ['user', 'POST', '/wishlist', ['article_id' => 999999]],
            ['user', 'PATCH', '/profile', ['name' => 'Sweep User', 'email' => 'sweep.user@example.com', 'phone' => '01111111111']],
            ['user', 'PATCH', '/profile', ['name' => '', 'email' => 'bad', 'phone' => '']],
            ['user', 'PATCH', '/profile/change-password', ['current_password' => 'wrong', 'password' => 'Aa@22222', 'password_confirmation' => 'Aa@22222']],

            // author panel
            ['author', 'POST', '/Author/post', ['title' => 'Sweep article', 'content' => 'Body', 'status' => 'published', 'category_id' => $category?->id]],
            ['author', 'POST', '/Author/post', ['title' => '', 'content' => '']],
            ['author', 'PUT', "/Author/post/{$article?->id}", ['title' => 'Sweep updated', 'content' => 'Body', 'status' => 'published', 'category_id' => $category?->id]],
            ['author', 'PUT', '/Author/post/999999', ['title' => 'x', 'content' => 'y']],

            // admin panel
            ['admin', 'POST', '/admin/article', ['title' => 'Admin sweep', 'content' => 'Body', 'status' => 'published', 'author_id' => $author?->id, 'category_id' => $category?->id]],
            ['admin', 'POST', '/admin/article', ['title' => '', 'content' => '']],
            ['admin', 'PUT', "/admin/article/{$article?->id}", ['title' => 'Admin updated', 'content' => 'Body', 'status' => 'published', 'author_id' => $author?->id, 'category_id' => $category?->id]],
            ['admin', 'POST', '/admin/category', ['name' => 'Sweep category', 'description' => 'd']],
            ['admin', 'POST', '/admin/category', ['name' => '']],
            ['admin', 'PUT', "/admin/category/{$category?->id}", ['name' => 'Sweep category renamed', 'description' => 'd']],
            ['admin', 'POST', '/admin/comment', ['content' => 'Sweep', 'article_id' => $article?->id, 'user_id' => $plain?->id]],
            ['admin', 'PUT', "/admin/comment/{$comment?->id}", ['content' => 'Sweep edited']],
            ['admin', 'POST', '/admin/user', ['name' => 'Sweep', 'email' => 'sweep.new@example.com', 'password' => 'Aa@11111', 'phone' => '01000000000', 'rule_id' => 1]],
            ['admin', 'POST', '/admin/user', ['name' => '', 'email' => 'bad', 'password' => '']],
            ['admin', 'PUT', "/admin/user/{$plain?->id}", ['name' => 'Sweep Renamed', 'email' => $plain?->email, 'phone' => '01000000000', 'rule_id' => 1]],
            ['admin', 'POST', '/admin/author', ['name' => 'Sweep Author', 'email' => 'sweep.author@example.com', 'password' => 'Aa@11111', 'phone' => '01000000000']],
            ['admin', 'PUT', "/admin/author/{$author?->id}", ['name' => 'Sweep Author', 'email' => $author?->email, 'phone' => '01000000000']],
            ['admin', 'POST', '/admin/setting', ['name' => 'sweep_key', 'value' => 'sweep_value']],
            ['admin', 'PUT', "/admin/setting/{$setting?->id}", ['name' => 'sweep_key', 'value' => 'sweep_value2']],
            ['admin', 'PUT', "/admin/profile/{$admin?->id}", ['name' => 'Sweep Admin', 'email' => $admin?->email, 'phone' => '01000000000']],
            ['admin', 'PATCH', "/admin/profile/{$admin?->id}/change-password", ['current_password' => 'wrong', 'password' => 'Aa@22222', 'password_confirmation' => 'Aa@22222']],
            ['manager', 'POST', '/admin/rule', ['name' => 'Sweep rule']],
            ['manager', 'PUT', "/admin/rule/{$rule?->id}", ['name' => 'Sweep rule renamed']],
            ['manager', 'POST', '/admin/admin', ['name' => 'Sweep Admin', 'email' => 'sweep.admin@example.com', 'password' => 'Aa@11111', 'phone' => '01000000000', 'rule_id' => 3]],

            // deletes last so the rows above still exist while being edited
            ['admin', 'DELETE', '/admin/category/999999', []],
            ['admin', 'DELETE', '/admin/article/999999', []],
            ['user', 'DELETE', '/wishlist/999999', []],
        ];

        foreach ($cases as [$role, $method, $path, $data]) {
            $this->hit($role, $roles[$role] ?? null, $method, $path, $data);
        }

        if ($comment) {
            $this->hit('admin', $roles['admin'], 'DELETE', "/admin/comment/{$comment->id}");
        }
        if ($contact) {
            $this->hit('admin', $roles['admin'], 'DELETE', "/admin/contact/{$contact->id}");
        }
    }

    private function hit(string $role, ?User $user, string $method, string $uri, array $data = []): void
    {
        $label = strtoupper($method) . ' ' . $uri . ' [' . $role . ']';

        ob_start();

        try {
            $this->flushSession();
            if ($user) {
                $this->actingAs($user);
            }
            $response = $this->call($method, $uri, $data);
            $status = $response->getStatusCode();
            $echoed = ob_get_clean();
            if (trim((string) $echoed) !== '') {
                $this->failures[] = $label . ' -> STRAY OUTPUT: ' . substr(preg_replace('/\s+/', ' ', $echoed), 0, 200);
            }
        } catch (Throwable $e) {
            ob_end_clean();
            $this->failures[] = $label . ' -> EXCEPTION ' . get_class($e) . ': ' . $e->getMessage()
                . ' @ ' . str_replace(base_path() . '/', '', $e->getFile()) . ':' . $e->getLine();
            return;
        }

        if ($status >= 500) {
            $body = substr(strip_tags($response->getContent() ?: ''), 0, 300);
            $this->failures[] = $label . ' -> HTTP ' . $status . ' :: ' . preg_replace('/\s+/', ' ', $body);
            return;
        }

        $this->ok[] = $label . ' -> ' . $status;
    }

    private function fillPlaceholders(string $uri): string
    {
        $map = [
            'article' => Article::query()->value('id'),
            'category' => Category::query()->value('id'),
            'comment' => Comment::query()->value('id'),
            'user' => User::query()->value('id'),
            'author' => User::where('rule_id', 2)->value('id'),
            'admin' => User::where('rule_id', 3)->value('id'),
            'rule' => Rule::query()->value('id'),
            'setting' => Setting::query()->value('id'),
            'profile' => User::where('rule_id', 4)->value('id'),
            'post' => Article::query()->value('id'),
            'wishlist' => 1,
        ];

        $path = preg_replace_callback('/\{([a-z_]+)\}/', function ($m) use ($map) {
            return (string) ($map[$m[1]] ?? 1);
        }, $uri);

        return '/' . ltrim($path, '/');
    }

    /**
     * Pages that used to answer 500 keep working for the role that needs them.
     */
    public function test_pages_that_used_to_crash(): void
    {
        $admin = User::where('rule_id', 3)->first();
        $manager = User::where('rule_id', 4)->first();
        $author = User::where('rule_id', 2)->first();
        $user = User::where('rule_id', 1)->first();
        $article = Article::where('status', 'published')->first();

        $this->actingAs($admin)->get("/admin/author/{$author->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->get("/admin/user/{$user->id}/edit")->assertStatus(200);
        $this->actingAs($manager)->get("/admin/admin/{$admin->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->get('/admin/profile')->assertStatus(200);
        $this->actingAs($user)->get('/wishlist')->assertStatus(200);

        // reading and searching never blows up on odd input
        $this->get('/article?search[]=a')->assertStatus(200);
        $this->get('/article?search=' . urlencode("' or 1=1 --"))->assertStatus(200);
        $this->get('/articles/999999')->assertStatus(404);
        $this->get('/category/999999/article')->assertStatus(404);

        // the wishlist write path works again for a signed in user
        $this->actingAs($user)->post('/wishlist', ['article_id' => $article->id])->assertStatus(302);
        $this->assertDatabaseHas('wishlists', ['article_id' => $article->id, 'user_id' => $user->id]);

        // a wrong current password is a validation error, not a crash
        $this->actingAs($admin)
            ->patch("/admin/profile/{$admin->id}/change-password", [
                'current_password' => 'definitely-wrong',
                'password' => 'Aa@22222',
                'password_confirmation' => 'Aa@22222',
            ])
            ->assertSessionHasErrors('current_password');

        // removed resource routes are simply gone
        $this->get('/wishlist/create')->assertStatus(405);
        $this->actingAs($author)->get("/Author/post/{$article->id}")->assertStatus(405);
    }
}
