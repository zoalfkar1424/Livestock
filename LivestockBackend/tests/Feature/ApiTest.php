<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the API response structure.
     *
     * @return void
     */
    public function testApiReturnsCorrectJsonStructure()
    {
        // Make a get request to the API endpoint
        $response = $this->getJson('/api/setting/all');

        // Define the expected JSON structure
        $expectedStructure = [
            'message',
            'data' => [
                'app' => [
                    'langs',
                    'date_format'
                ]
            ]
        ];

        // Assert that the JSON structure matches
        $response->assertJsonStructure($expectedStructure);

        // Additional assertions if needed
        $response->assertJson([
            'message' => '',
            'data' => [
                'app' => [
                    'langs' => ['ar', 'en'],
                    'date_format' => 'Y-m-d'
                ]
            ]
        ]);

        // Assert the status code is 200
        $response->assertStatus(200);
    }
}
