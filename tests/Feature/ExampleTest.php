<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_quicksort_single_endpoint_returns_results(): void
    {
        $response = $this->postJson('/quicksort/single', [
            'size' => 10,
            'scenario' => 'random',
            'sort_by' => 'final_score',
            'order' => 'desc',
            'algo' => 'both',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure([
                'iterative_ms',
                'recursive_ms',
                'sorted_sample',
            ]);
    }

    public function test_quicksort_benchmark_endpoint_returns_results(): void
    {
        $response = $this->postJson('/quicksort/benchmark', [
            'scenario' => 'random',
            'sort_by' => 'final_score',
            'order' => 'desc',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['benchmark']);
    }

    public function test_quicksort_single_endpoint_rejects_invalid_input(): void
    {
        $response = $this->postJson('/quicksort/single', [
            'size' => 5,
            'scenario' => 'unknown',
            'sort_by' => 'unknown',
            'order' => 'sideways',
            'algo' => 'unknown',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['size', 'scenario', 'sort_by', 'order', 'algo']);
    }
}
