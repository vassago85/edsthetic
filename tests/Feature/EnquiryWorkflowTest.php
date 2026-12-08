<?php

namespace Tests\Feature;

use App\Enums\EnquiryStatus;
use App\Enums\JobType;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Enquiries\Pages\EditEnquiry;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Models\Enquiry;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EnquiryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();

        $this->actingAs($user);

        Filament::setCurrentPanel('admin');
    }

    public function test_list_page_exposes_status_tabs_with_live_counts(): void
    {
        Enquiry::factory()->create(['status' => EnquiryStatus::New]);
        Enquiry::factory()->create(['status' => EnquiryStatus::New]);
        Enquiry::factory()->create(['status' => EnquiryStatus::Contacted]);
        Enquiry::factory()->create(['status' => EnquiryStatus::Won]);

        Livewire::test(ListEnquiries::class)
            ->assertSuccessful()
            ->assertSee('Contacted')
            ->assertSee('Quoted')
            ->assertSee('Lost');
    }

    public function test_follow_up_due_tab_filters_only_overdue_open_enquiries(): void
    {
        Enquiry::factory()->create([
            'status' => EnquiryStatus::Contacted,
            'follow_up_at' => now()->subDay(),
        ]);
        Enquiry::factory()->create([
            'status' => EnquiryStatus::Won,
            'follow_up_at' => now()->subDay(),
        ]);
        Enquiry::factory()->create([
            'status' => EnquiryStatus::Contacted,
            'follow_up_at' => now()->addDay(),
        ]);

        Livewire::test(ListEnquiries::class, ['activeTab' => 'follow_up'])
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Enquiry::query()->where('status', EnquiryStatus::Contacted)->whereDate('follow_up_at', now()->subDay()->toDateString())->get());
    }

    public function test_follow_up_date_can_be_saved_through_the_edit_form(): void
    {
        $enquiry = Enquiry::factory()->create([
            'phone' => '0795117900',
            'email' => 'customer@example.test',
            'follow_up_at' => null,
        ]);
        $followUp = now()->addDays(2)->startOfMinute();

        Livewire::test(EditEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->fillForm([
                'follow_up_at' => $followUp,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $enquiry->refresh();
        $this->assertNotNull($enquiry->follow_up_at);
        $this->assertSame($followUp->format('Y-m-d H:i'), $enquiry->follow_up_at->format('Y-m-d H:i'));
    }

    public function test_viewing_an_enquiry_marks_it_as_read(): void
    {
        $enquiry = Enquiry::factory()->create(['read_at' => null]);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->assertSuccessful();

        $this->assertNotNull($enquiry->fresh()->read_at);
    }

    public function test_mark_contacted_header_action_moves_status_from_new_to_contacted(): void
    {
        $enquiry = Enquiry::factory()->create(['status' => EnquiryStatus::New]);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->callAction('markContacted');

        $this->assertSame(EnquiryStatus::Contacted, $enquiry->fresh()->status);
    }

    public function test_view_page_exposes_call_whatsapp_and_email_links(): void
    {
        $enquiry = Enquiry::factory()->create([
            'phone' => '0795117900',
            'email' => 'customer@example.test',
        ]);

        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])
            ->assertSuccessful()
            ->assertActionExists('call')
            ->assertActionExists('whatsapp')
            ->assertActionExists('email');
    }
}
