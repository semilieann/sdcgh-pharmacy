<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;

class TestNotificationController
{
    public function testApi()
    {
        // Return test data to verify API works
        return response()->json([
            'data' => [
                [
                    'id' => 1,
                    'user_id' => 1,
                    'type' => 'out_of_stock',
                    'product_id' => 1,
                    'batch_stock_id' => null,
                    'title' => 'Test Notification',
                    'message' => 'This is a test notification to verify the API is working',
                    'is_read' => 0,
                    'read_at' => null,
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ]
            ],
            'current_page' => 1,
            'total' => 1,
            'per_page' => 20,
            'last_page' => 1,
            'from' => 1,
            'to' => 1,
        ]);
    }
}
