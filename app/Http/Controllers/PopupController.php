<?php

namespace App\Http\Controllers;

use App\Models\UserPopupView;
use Illuminate\Http\Request;

class PopupController extends Controller
{
    public function recordView(Request $request)
    {
        $request->validate([
            'popup_id' => 'required|exists:popups,id',
        ]);

        $popupId = $request->input('popup_id');

        if (auth()->check()) {
            UserPopupView::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'popup_id' => $popupId,
                ],
                ['viewed_at' => now()]
            );
        }

        // For cookie-based tracking, the frontend JS handles setting the cookie.

        return response()->json(['status' => 'success']);
    }
}
