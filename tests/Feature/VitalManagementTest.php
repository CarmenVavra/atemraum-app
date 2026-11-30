<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkup_lifecycle(): void
    {
        $user = User::factory()->create();

        $id = $this->actingAs($user)->postJson('/checkups', ['title' => 'Augenarzt', 'due_date' => '2027-01-12'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'due')
            ->json('data.id');

        $this->actingAs($user)->patchJson("/checkups/{$id}", ['notes' => 'Nach Lesebrille fragen'])
            ->assertOk()->assertJsonPath('data.notes', 'Nach Lesebrille fragen');

        $this->actingAs($user)->patchJson("/checkups/{$id}", ['done' => true])
            ->assertOk()
            ->assertJsonPath('data.status', 'done')
            ->assertJsonPath('data.done_at', now()->toDateString());

        $this->actingAs($user)->deleteJson("/checkups/{$id}")->assertOk();
        $this->assertDatabaseMissing('checkups', ['id' => $id]);
    }

    public function test_checkup_reminder(): void
    {
        $user = User::factory()->create();
        $checkup = $user->checkups()->create(['title' => 'Zahnarzt']);

        $this->actingAs($user)->patchJson("/checkups/{$checkup->id}", ['reminder_set' => true])
            ->assertJsonPath('data.status', 'reminder');
    }

    public function test_checkups_of_others_are_protected(): void
    {
        $checkup = User::factory()->create()->checkups()->create(['title' => 'Lunge']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->patchJson("/checkups/{$checkup->id}", ['done' => true])->assertForbidden();
        $this->actingAs($intruder)->deleteJson("/checkups/{$checkup->id}")->assertForbidden();
    }

    public function test_doctor_questions_can_be_added_checked_and_removed(): void
    {
        $user = User::factory()->create();

        $id = $this->actingAs($user)->postJson('/doctor-questions', ['question' => 'Blutdruck morgens höher?'])
            ->assertCreated()->json('data.id');

        $this->actingAs($user)->patchJson("/doctor-questions/{$id}", ['done' => true])->assertJsonPath('data.done', true);
        $this->actingAs($user)->deleteJson("/doctor-questions/{$id}")->assertOk();

        $this->assertSame(0, $user->doctorQuestions()->count());
        $this->actingAs($user)->postJson('/doctor-questions', ['question' => ''])->assertJsonValidationErrors('question');
    }

    public function test_doctor_questions_of_others_are_protected(): void
    {
        $question = User::factory()->create()->doctorQuestions()->create(['question' => 'Privat']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->patchJson("/doctor-questions/{$question->id}", ['done' => true])->assertForbidden();
        $this->actingAs($intruder)->deleteJson("/doctor-questions/{$question->id}")->assertForbidden();
        $this->assertFalse($question->fresh()->done);
    }

    public function test_vital_page_shows_blood_pressure_and_milestones(): void
    {
        $user = User::factory()->create();
        $user->vitalLogs()->create(['date' => now()->toDateString(), 'systolic_bp' => 128, 'diastolic_bp' => 82, 'resting_heart_rate' => 68, 'sleep_quality' => 4]);

        $this->actingAs($user)->get('/vital')
            ->assertOk()
            ->assertSee('128 / 82')
            ->assertSee('Kohlenmonoxid im Blut normalisiert sich')
            ->assertSee('kein medizinischer Rat');
    }
}
