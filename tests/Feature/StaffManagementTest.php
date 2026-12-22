<?php

namespace Tests\Feature;

use App\Data\StaffData;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    public function test_sample_data_has_exact_required_counts(): void
    {
        $staff = StaffData::all();
        $stats = StaffData::stats($staff);

        $this->assertSame(333, $stats['total']);
        $this->assertSame(321, $stats['active']);
        $this->assertSame(12, $stats['on_leave']);
        $this->assertSame(0, $stats['inactive']);
        $this->assertSame(12, $stats['departments']);
    }

    public function test_all_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/staff',
            '/staff/create',
            '/staff/1',
            '/staff/1/edit',
            '/departments',
            '/attendance',
            '/reports',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('Staff Management System');
            $response->assertSee('laravel Test');
            $response->assertSee('Admin !');
        }
    }

    public function test_dashboard_displays_counts_and_ten_rows_per_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('333');
        $response->assertSee('321');
        $response->assertSee('12');
        $response->assertSee('Showing 1 to 10 of 333 staff members');
    }

    public function test_search_and_filters_work(): void
    {
        $first = StaffData::baseStaff()[0];

        $this->get('/staff?search=' . urlencode($first['staff_id']))
            ->assertOk()
            ->assertSee($first['name'])
            ->assertSee($first['email']);

        $this->get('/staff?department=Legal&status=On+Leave')
            ->assertOk()
            ->assertSee('Legal');
    }

    public function test_staff_can_be_added_edited_and_deleted_in_session(): void
    {
        // Create
        $storeResponse = $this->post('/staff', [
            'staff_id' => 'EMP-0334',
            'name' => 'Test Employee',
            'email' => 'test.employee@company.test',
            'department' => 'Engineering',
            'position' => 'QA Engineer',
            'join_date' => '2026-12-22',
            'status' => 'Inactive',
            'phone' => '+855 12 000 111',
            'address' => 'Phnom Penh',
        ]);

        $storeResponse->assertRedirect('/staff/334');

        // Confirm dynamic count updated (334 total, 1 Inactive)
        $this->get('/')
            ->assertOk()
            ->assertSee('334')
            ->assertSee('Test Employee');

        // Duplicate email validation fails
        $this->post('/staff', [
            'staff_id' => 'EMP-0335',
            'name' => 'Duplicate Test',
            'email' => 'test.employee@company.test',
            'department' => 'Engineering',
            'position' => 'Developer',
            'join_date' => '2026-12-22',
            'status' => 'Active',
        ])->assertSessionHasErrors('email');

        // Edit
        $this->put('/staff/334', [
            'staff_id' => 'EMP-0334',
            'name' => 'Updated Employee',
            'email' => 'test.employee@company.test',
            'department' => 'Design',
            'position' => 'UI/UX Designer',
            'join_date' => '2026-12-22',
            'status' => 'Active',
        ])->assertRedirect('/staff/334');

        $this->get('/staff/334')
            ->assertOk()
            ->assertSee('Updated Employee')
            ->assertSee('UI/UX Designer');

        // Delete
        $this->delete('/staff/334')->assertRedirect('/staff');
        $this->get('/')->assertOk()->assertSee('333');
    }

    public function test_sample_staff_can_be_edited_and_deleted_in_session(): void
    {
        $this->put('/staff/1', [
            'staff_id' => 'EMP-0001',
            'name' => 'Edited Sample',
            'email' => 'edited.sample@company.test',
            'department' => 'Finance',
            'position' => 'Auditor',
            'join_date' => '2024-01-15',
            'status' => 'Active',
        ])->assertRedirect('/staff/1');

        $this->get('/staff/1')
            ->assertOk()
            ->assertSee('Edited Sample');

        $this->delete('/staff/1')->assertRedirect('/staff');
        $this->get('/staff/1')->assertNotFound();
        $this->get('/')->assertOk()->assertSee('332');
    }
}
