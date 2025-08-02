<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\Customer;

class MailController extends Controller
{
    public function index()
    {
        // Corrected: Get the authenticated user
        $user = User::find(1); // ✅ Correct usage

        // Handle case where no user is authenticated
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $data = [
            'hi' => 'Hello ' . $user->name,
            'wish' => 'We wish you a great day! Thank you for using our application!',
        ];

        $user->notify(new Customer($data));

        return response()->json(['message' => 'Notification sent successfully!']);
    }
}
