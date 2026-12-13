<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_section_with_menu_items_cannot_be_deleted(): void
    {
        $employee = Employee::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $section = Section::create(['name' => 'Mains']);
        MenuItem::create([
            'name' => 'Pasta',
            'price' => 100,
            'section_id' => $section->id,
        ]);

        $this->actingAs($employee, 'employee')
            ->delete(route('sections.destroy', $section))
            ->assertRedirect(route('sections.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sections', ['id' => $section->id]);
    }

    public function test_empty_section_can_be_deleted(): void
    {
        $employee = Employee::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $section = Section::create(['name' => 'Desserts']);

        $this->actingAs($employee, 'employee')
            ->delete(route('sections.destroy', $section))
            ->assertRedirect(route('sections.index'));

        $this->assertDatabaseMissing('sections', ['id' => $section->id]);
    }
}
