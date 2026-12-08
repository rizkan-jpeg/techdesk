<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechDeskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // demo data for every test, regardless of test order
    }

    private function admin(): User { return User::firstWhere('email', 'admin@demo.test'); }
    private function staff(): User { return User::firstWhere('email', 'user@demo.test'); }

    public function test_pages_render_for_each_role(): void
    {
        $this->get('/')->assertOk()->assertSee('Lapor sekali', false);
        $t = Ticket::first(); $a = Article::first();
        foreach (['/admin', '/admin/tiket', '/admin/tiket?status=resolved&priority=urgent&mine=1', "/admin/tiket/{$t->id}", '/admin/articles', '/admin/articles/create', "/panduan/{$a->slug}"] as $url) {
            $this->actingAs($this->admin())->get($url)->assertOk();
        }
        $own = $this->staff()->tickets()->first();
        foreach (['/dashboard', '/tiket', '/tiket/baru', "/tiket/{$own->id}", '/panduan', '/panduan?q=printer'] as $url) {
            $this->actingAs($this->staff())->get($url)->assertOk();
        }
    }

    public function test_staff_creates_ticket_with_sla_and_code(): void
    {
        $this->actingAs($this->staff());
        $this->post('/tiket', ['subject' => '', 'category' => 'Sihir', 'priority' => 'x', 'location' => '', 'description' => 'pendek'])
            ->assertSessionHasErrors(['subject', 'category', 'priority', 'location', 'description']);
        $this->post('/tiket', ['subject' => 'Mouse rusak', 'category' => 'Hardware', 'priority' => 'urgent', 'location' => 'Lt. 1', 'description' => 'Mouse tidak terdeteksi sama sekali sejak pagi.'])->assertRedirect();
        $t = Ticket::latest('id')->first();
        $this->assertMatchesRegularExpression('/^TD-\d{4}$/', $t->code);
        $this->assertEqualsWithDelta(4 * 60, $t->created_at->diffInMinutes($t->due_at), 1);
        $this->assertSame($this->staff()->id, $t->user_id);
    }

    public function test_staff_sees_only_own_tickets_and_no_internal_notes(): void
    {
        $staff = $this->staff();
        $other = Ticket::where('user_id', '!=', $staff->id)->first();
        $this->actingAs($staff)->get("/tiket/{$other->id}")->assertForbidden();
        $this->post("/tiket/{$other->id}/balas", ['body' => 'hai'])->assertForbidden();
        $vpn = Ticket::firstWhere('subject', 'VPN kantor tidak tersambung dari rumah');
        $this->get("/tiket/{$vpn->id}")->assertOk()->assertDontSee('Sertifikat VPN kedaluwarsa');
        $this->actingAs($this->admin())->get("/admin/tiket/{$vpn->id}")->assertSee('Sertifikat VPN kedaluwarsa');
    }

    public function test_staff_reply_reopens_waiting_and_close_resolves(): void
    {
        $t = Ticket::firstWhere('status', 'waiting');
        $owner = $t->user;
        $this->actingAs($owner)->post("/tiket/{$t->id}/balas", ['body' => 'Sudah disetujui atasan.'])->assertRedirect();
        $this->assertSame('in_progress', $t->fresh()->status);
        $this->patch("/tiket/{$t->id}/selesai")->assertRedirect();
        $this->assertSame('resolved', $t->fresh()->status);
        $this->assertNotNull($t->fresh()->resolved_at);
        $this->post("/tiket/{$t->id}/balas", ['body' => 'lagi'])->assertStatus(422);
    }

    public function test_admin_triage_reply_and_internal_note(): void
    {
        $this->actingAs($this->admin());
        $t = Ticket::whereNull('agent_id')->where('status', 'open')->first();
        $this->patch("/admin/tiket/{$t->id}", ['status' => 'in_progress', 'priority' => 'urgent', 'category' => 'Jaringan', 'agent_id' => $this->staff()->id])->assertSessionHasErrors('agent_id');
        $this->patch("/admin/tiket/{$t->id}", ['status' => 'in_progress', 'priority' => 'urgent', 'category' => 'Jaringan', 'agent_id' => $this->admin()->id])->assertRedirect();
        $this->assertSame('urgent', $t->fresh()->priority);
        $this->post("/admin/tiket/{$t->id}/balas", ['body' => 'Cek kabel LAN', 'internal' => '1'])->assertRedirect();
        $this->assertTrue($t->replies()->latest('id')->first()->internal);
        $this->post("/admin/tiket/{$t->id}/balas", ['body' => 'Sudah diganti', 'then' => 'resolved'])->assertRedirect();
        $this->assertSame('resolved', $t->fresh()->status);
    }

    public function test_staff_cannot_use_admin_routes(): void
    {
        $t = Ticket::first();
        $this->actingAs($this->staff());
        $this->get('/admin/tiket')->assertForbidden();
        $this->patch("/admin/tiket/{$t->id}", ['status' => 'resolved'])->assertForbidden();
        $this->post('/admin/articles', [])->assertForbidden();
    }

    public function test_article_crud_slug_and_views(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/articles', ['title' => ''])->assertSessionHasErrors(['title', 'category', 'summary', 'body']);
        $this->post('/admin/articles', ['title' => 'Cara pakai proyektor', 'category' => 'Hardware', 'summary' => 'Ringkas', 'body' => "Paragraf.\n\n- Langkah satu\n- Langkah dua"])->assertRedirect('/admin/articles');
        $a = Article::firstWhere('slug', 'cara-pakai-proyektor');
        $this->assertSame([['p', 'Paragraf.'], ['list', ['Langkah satu', 'Langkah dua']]], $a->blocks());
        $this->actingAs($this->staff())->get('/panduan/cara-pakai-proyektor')->assertOk();
        $this->assertSame(1, $a->fresh()->views);
        $this->actingAs($this->admin())->put("/admin/articles/{$a->slug}", ['title' => 'Proyektor ruang rapat', 'category' => 'Hardware', 'summary' => 'R', 'body' => 'B'])->assertRedirect();
        $this->assertSame('proyektor-ruang-rapat', $a->fresh()->slug);
        $this->delete('/admin/articles/proyektor-ruang-rapat')->assertRedirect();
        $this->assertModelMissing($a);
    }

    public function test_dashboard_counts_overdue_from_data(): void
    {
        $overdue = Ticket::where('status', '!=', 'resolved')->where('due_at', '<', now())->count();
        $this->actingAs($this->admin())->get('/admin')->assertViewHas('overdue', $overdue)->assertViewHas('openCount', Ticket::where('status', '!=', 'resolved')->count());
    }
}
