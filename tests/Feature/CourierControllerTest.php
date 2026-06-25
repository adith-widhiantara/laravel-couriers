<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierControllerTest extends TestCase
{
    use RefreshDatabase;

    protected string $endpoint = '/api/couriers';

    public function test_can_get_list_of_couriers(): void
    {
        Courier::factory()->count(3)->create();

        $response = $this->getJson($this->endpoint);

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_index_returns_paginated_results(): void
    {
        Courier::factory()->count(15)->create();

        $response = $this->getJson($this->endpoint.'?per_page=5');

        $response->assertStatus(200)
            ->assertJsonPath('per_page', 5)
            ->assertJsonPath('total', 15);
    }

    public function test_index_default_sort_by_name(): void
    {
        Courier::factory()->create(['name' => 'Chandra']);
        Courier::factory()->create(['name' => 'Aditya']);
        Courier::factory()->create(['name' => 'Budi']);

        $response = $this->getJson($this->endpoint);

        $response->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Aditya')
            ->assertJsonPath('data.1.name', 'Budi')
            ->assertJsonPath('data.2.name', 'Chandra');
    }

    public function test_index_can_sort_by_created_at(): void
    {
        Courier::factory()->create(['name' => 'Budi', 'created_at' => '2025-01-01']);
        Courier::factory()->create(['name' => 'Aditya', 'created_at' => '2025-03-01']);
        Courier::factory()->create(['name' => 'Chandra', 'created_at' => '2025-02-01']);

        $response = $this->getJson($this->endpoint.'?sort=created_at');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Budi')
            ->assertJsonPath('data.1.name', 'Chandra')
            ->assertJsonPath('data.2.name', 'Aditya');
    }

    public function test_index_can_search_courier_by_name(): void
    {
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Siti Rahayu']);

        $response = $this->getJson($this->endpoint.'?search=budi');

        $response->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.name', 'Budi Santoso');
    }

    public function test_index_can_filter_by_level(): void
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 5]);

        $response = $this->getJson($this->endpoint.'?filter[level][]=2&filter[level][]=3');

        $response->assertStatus(200)
            ->assertJsonPath('total', 2);
    }

    public function test_can_store_new_courier(): void
    {
        $data = Courier::factory()->make()->toArray();

        $response = $this->postJson($this->endpoint, $data);

        $response->assertStatus(200)
            ->assertJson(['message' => 'success']);

        $this->assertDatabaseHas('couriers', ['email' => $data['email']]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson($this->endpoint, []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone', 'email', 'level']);
    }

    public function test_store_validates_level_between_1_and_5(): void
    {
        $data = Courier::factory()->make(['level' => 6])->toArray();

        $response = $this->postJson($this->endpoint, $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['level']);
    }

    public function test_store_validates_unique_email_and_phone(): void
    {
        $existing = Courier::factory()->create();

        $data = Courier::factory()->make([
            'email' => $existing->email,
            'phone' => $existing->phone,
        ])->toArray();

        $response = $this->postJson($this->endpoint, $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone']);
    }

    public function test_can_show_detail_courier(): void
    {
        $model = Courier::factory()->create();

        $response = $this->getJson($this->endpoint.'/'.$model->id);

        $response->assertStatus(200)
            ->assertJson(['id' => $model->id]);
    }

    public function test_can_update_courier(): void
    {
        $model = Courier::factory()->create();
        $newData = Courier::factory()->make()->toArray();

        $response = $this->putJson($this->endpoint.'/'.$model->id, $newData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'success']);

        $this->assertDatabaseHas('couriers', ['id' => $model->id, 'email' => $newData['email']]);
    }

    public function test_update_allows_same_email_and_phone_for_same_courier(): void
    {
        $model = Courier::factory()->create();

        $response = $this->putJson($this->endpoint.'/'.$model->id, $model->toArray());

        $response->assertStatus(200)
            ->assertJson(['message' => 'success']);
    }

    public function test_can_delete_courier(): void
    {
        $model = Courier::factory()->create();

        $response = $this->deleteJson($this->endpoint.'/'.$model->id);

        $response->assertStatus(200)
            ->assertJson(['message' => 'success']);

        $this->assertDatabaseMissing('couriers', ['id' => $model->id]);
    }
}
