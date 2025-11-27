<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class GiftController extends Controller
{
    public function index()
    {
        return view('gift');
    }

    public function getGift(Request $request)
    {
        $products = Product::all();
        $gift = $products->random();

        // Сохраняем выбранный подарок в сессии
        $request->session()->put('gift', $gift);

        return response()->json([
            'id' => $gift->id,
            'name' => $gift->name,
            'price' => $gift->price,
            'image' => $gift->image
        ]);
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $gift = $request->session()->get('gift');

        if(!$gift){
            return response()->json(['error' => 'Сначала получите подарок!']);
        }

        $email = $request->input('email');

        Mail::raw(
            "Здравствуйте!\n\nВаш подарок — товар: {$gift->name}\nЦена: {$gift->price}\nСсылка: ".url("/products/{$gift->id}")."\n\nСпасибо, что участвуете в акции!",
            function($message) use ($email){
                $message->to($email)->subject('Ваш подарок!');
            }
        );

        return response()->json(['success' => true]);
    }
}
