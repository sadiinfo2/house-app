<?php

namespace Modules\Property\Tests\Feature;

use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Auth\Models\User;
use Modules\Billing\Models\Account;
use Modules\Property\Models\Floor;
use Modules\Property\Models\Property;
use Modules\Property\Models\Unit;
use Tests\TestCase;

class PropertyFloorUnitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $role, ?Account $account = null): User
    {
        $account ??= Account::create(['name' => 'Test Workspace', 'status' => 'active']);

        $user = User::factory()->create(['account_id' => $account->id]);
        $user->syncRoles([$role]);

        return $user;
    }

    public function test_admin_can_create_property_and_code_auto_generates(): void
    {
        $user = $this->userWithRole('property-owner');

        $response = $this->actingAs($user)->post(route('admin.properties.store'), [
            'name' => 'Green View Apartments',
            'address' => 'House 12/B, Dhanmondi',
            'status' => 'active',
        ]);

        $this->assertDatabaseCount('properties', 1);
        $property = Property::first();
        $this->assertSame('PROP-00001', $property->property_code);
        $this->assertSame($user->account_id, $property->account_id);
        $response->assertRedirect(route('admin.properties.show', $property));
    }

    public function test_admin_can_create_floor(): void
    {
        $user = $this->userWithRole('property-owner');
        $property = Property::create(['account_id' => $user->account_id, 'name' => 'P1', 'address' => 'Addr', 'status' => 'active']);

        $this->actingAs($user)->post(route('admin.properties.floors.store', $property), [
            'name' => 'Ground Floor',
            'floor_number' => 0,
            'status' => 'active',
        ]);

        $this->assertDatabaseCount('floors', 1);
        $this->assertSame($property->id, Floor::first()->property_id);
    }

    public function test_duplicate_floor_number_is_rejected(): void
    {
        $user = $this->userWithRole('property-owner');
        $property = Property::create(['account_id' => $user->account_id, 'name' => 'P1', 'address' => 'Addr', 'status' => 'active']);
        $property->floors()->create(['name' => 'Ground Floor', 'floor_number' => 0, 'status' => 'active']);

        $response = $this->actingAs($user)->post(route('admin.properties.floors.store', $property), [
            'name' => 'Ground Floor Again',
            'floor_number' => 0,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('floor_number');
        $this->assertDatabaseCount('floors', 1);
    }

    public function test_admin_can_create_unit_with_valid_floor(): void
    {
        $user = $this->userWithRole('property-owner');
        $property = Property::create(['account_id' => $user->account_id, 'name' => 'P1', 'address' => 'Addr', 'status' => 'active']);
        $floor = $property->floors()->create(['name' => 'Ground Floor', 'floor_number' => 0, 'status' => 'active']);

        $response = $this->actingAs($user)->post(route('admin.units.store'), [
            'property_id' => $property->id,
            'floor_id' => $floor->id,
            'unit_number' => 'A-1',
            'monthly_rent' => 12000,
            'status' => 'vacant',
        ]);

        $this->assertDatabaseCount('units', 1);
        $unit = Unit::first();
        $this->assertSame('UNIT-00001', $unit->unit_code);
        $response->assertRedirect(route('admin.units.show', $unit));
    }

    public function test_unit_floor_must_belong_to_selected_property(): void
    {
        $user = $this->userWithRole('property-owner');
        $property1 = Property::create(['account_id' => $user->account_id, 'name' => 'P1', 'address' => 'Addr', 'status' => 'active']);
        $property2 = Property::create(['account_id' => $user->account_id, 'name' => 'P2', 'address' => 'Addr', 'status' => 'active']);
        $floorOfProperty2 = $property2->floors()->create(['name' => 'GF', 'floor_number' => 0, 'status' => 'active']);

        $response = $this->actingAs($user)->post(route('admin.units.store'), [
            'property_id' => $property1->id,
            'floor_id' => $floorOfProperty2->id,
            'unit_number' => 'A-1',
            'monthly_rent' => 12000,
            'status' => 'vacant',
        ]);

        $response->assertSessionHasErrors('floor_id');
        $this->assertDatabaseCount('units', 0);
    }

    public function test_property_search_filters_results(): void
    {
        $user = $this->userWithRole('property-owner');
        Property::create(['account_id' => $user->account_id, 'name' => 'Green View Apartments', 'address' => 'Dhanmondi', 'status' => 'active']);
        Property::create(['account_id' => $user->account_id, 'name' => 'Blue Sky Tower', 'address' => 'Gulshan', 'status' => 'active']);

        $response = $this->actingAs($user)->get(route('admin.properties.index', ['q' => 'Green']));

        $response->assertOk();
        $response->assertSee('Green View Apartments');
        $response->assertDontSee('Blue Sky Tower');
    }

    public function test_account_cannot_access_other_accounts_property(): void
    {
        $accountA = Account::create(['name' => 'Account A', 'status' => 'active']);
        $accountB = Account::create(['name' => 'Account B', 'status' => 'active']);

        $userA = $this->userWithRole('property-owner', $accountA);
        $userB = $this->userWithRole('property-owner', $accountB);

        $propertyA = Property::create(['account_id' => $accountA->id, 'name' => 'A Prop', 'address' => 'Addr', 'status' => 'active']);

        $this->actingAs($userB)->get(route('admin.properties.show', $propertyA))->assertNotFound();
        $this->actingAs($userA)->get(route('admin.properties.show', $propertyA))->assertOk();
    }

    public function test_permission_restriction_blocks_view_only_role(): void
    {
        $user = $this->userWithRole('staff');

        $this->actingAs($user)->get(route('admin.properties.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.properties.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.properties.store'), [
            'name' => 'X', 'address' => 'Y', 'status' => 'active',
        ])->assertForbidden();
    }

    public function test_property_and_unit_routes_return_successfully(): void
    {
        $user = $this->userWithRole('property-owner');
        $property = Property::create(['account_id' => $user->account_id, 'name' => 'P1', 'address' => 'Addr', 'status' => 'active']);
        $unit = $property->units()->create(['unit_number' => 'A-1', 'monthly_rent' => 5000, 'status' => 'vacant']);

        $this->actingAs($user)->get(route('admin.properties.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.properties.create'))->assertOk();
        $this->actingAs($user)->get(route('admin.properties.show', $property))->assertOk();
        $this->actingAs($user)->get(route('admin.properties.edit', $property))->assertOk();
        $this->actingAs($user)->get(route('admin.units.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.units.create'))->assertOk();
        $this->actingAs($user)->get(route('admin.units.show', $unit))->assertOk();
        $this->actingAs($user)->get(route('admin.units.edit', $unit))->assertOk();
    }
}
