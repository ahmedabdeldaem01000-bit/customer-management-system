<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Counts the database queries every page runs, so N+1 problems are visible
 * before and after a fix.
 */
class QueryCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_queries_per_page(): void
    {
        $this->seed();

        $author = User::where('rule_id', 2)->first();
        $admin = User::where('rule_id', 3)->first();
        $user = User::where('rule_id', 1)->first();
        $article = Article::where('status', 'published')->first();
        $category = Category::first();

        $pages = [
            ['guest', null, '/'],
            ['guest', null, '/article'],
            ['guest', null, "/articles/{$article->id}"],
            ['guest', null, '/category'],
            ['guest', null, "/category/{$category->id}/article"],
            ['user', $user, '/wishlist'],
            ['user', $user, '/profile'],
            ['author', $author, '/Author/dashboard'],
            ['author', $author, '/Author/post'],
            ['author', $author, '/Author/post/create'],
            ['admin', $admin, '/admin'],
            ['admin', $admin, '/admin/article'],
            ['admin', $admin, '/admin/category'],
            ['admin', $admin, '/admin/comment'],
            ['admin', $admin, '/admin/contact'],
            ['admin', $admin, '/admin/user'],
            ['admin', $admin, '/admin/author'],
        ];

        $report = [];

        foreach ($pages as [$role, $actor, $uri]) {
            $queries = [];
            DB::flushQueryLog();
            DB::enableQueryLog();

            if ($actor) {
                $this->actingAs($actor);
            } else {
                auth()->logout();
                $this->flushSession();
            }

            $status = $this->get($uri)->getStatusCode();

            foreach (DB::getQueryLog() as $entry) {
                $queries[] = $entry['query'];
            }
            DB::disableQueryLog();

            $counts = array_count_values($queries);
            arsort($counts);
            $top = array_slice($counts, 0, 3, true);

            $report[] = sprintf(
                "%-46s %s queries=%3d | repeated: %s",
                $uri . ' [' . $role . ']',
                $status,
                count($queries),
                collect($top)->map(fn ($n, $sql) => $n . 'x ' . substr(preg_replace('/\s+/', ' ', $sql), 0, 70))->implode(' ;; ')
            );
        }

        fwrite(STDERR, "\n=== QUERY REPORT ===\n" . implode("\n", $report) . "\n");
        $this->assertTrue(true);
    }
}
