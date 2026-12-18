<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class AuthController extends Controller
{
    private $prefix = 'frontend.auth.';

    // Register Function
    public function register()
    {
        try {

            if (Auth::check()) {
                return redirect()->route('home.index');
            }

            return view(
                $this->prefix . 'register'
            );
        } catch (Exception $e) {

            return redirect()
                ->route('home.index')
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    // Register Submit Function
    public function registerSubmit(Request $request)
    {
        try {

            $request->validate([

                'name' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'email' => [
                    'required',
                    'email',
                    'unique:users,email'
                ],

                'phone' => [
                    'required',
                    'digits:10',
                    'unique:users,phone'
                ],

                'password' => [
                    'required',
                    'min:8'
                ]

            ]);

            DB::beginTransaction();

            $user = User::create([

                'uuid'      => Str::uuid(),

                'role_id'   => 2,

                'name'      => $request->name,

                'email'     => $request->email,

                'phone'     => $request->phone,

                'password'  => Hash::make(
                    $request->password
                ),

                'is_active' => 1

            ]);

            Auth::guard('web')->login(
                $user
            );

            $sessionCart = session()->get(
                'cart',
                []
            );

            if (!empty($sessionCart)) {

                foreach ($sessionCart as $item) {

                    $cart = Cart::where(
                        'user_id',
                        $user->id
                    )
                        ->where(
                            'product_id',
                            $item['product_id']
                        )
                        ->first();

                    if ($cart) {

                        $cart->quantity +=
                            $item['quantity'];

                        $cart->total_price =
                            $cart->quantity *
                            $cart->unit_price;

                        $cart->save();
                    } else {

                        Cart::create([

                            'uuid' =>
                            Str::uuid(),

                            'user_id' =>
                            $user->id,

                            'product_id' =>
                            $item['product_id'],

                            'quantity' =>
                            $item['quantity'],

                            'unit_price' =>
                            $item['unit_price'],

                            'total_price' =>
                            $item['total_price']

                        ]);
                    }
                }

                session()->forget(
                    'cart'
                );
            }

            DB::commit();

            $redirectUrl = session()->pull(
                'url.intended',
                route('home.index')
            );

            return redirect($redirectUrl)
                ->with(
                    'success',
                    'Registration completed successfully. Your cart items have been restored.'
                );
        } catch (Throwable $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }



    // Login Function
    // public function login(Request $request)
    // {
    //     try {

    //         if ($request->filled('redirect')) {

    //             session([
    //                 'url.intended' => $request->redirect
    //             ]);
    //         }

    //         if (Auth::guard('web')->check()) {

    //             return redirect()->route(
    //                 'home.index'
    //             );
    //         }

    //         return view(
    //             $this->prefix . 'login'
    //         );
    //     } catch (Exception $e) {

    //         return redirect()
    //             ->route('home.index')
    //             ->with(
    //                 'error',
    //                 $e->getMessage()
    //             );
    //     }
    // }
    
    public function login(Request $request)
{
    try {

        if (Auth::guard('web')->check()) {
            return redirect()->intended(route('home.index'));
        }

        return view($this->prefix . 'login');

    } catch (Throwable $e) {

        return redirect()
            ->route('home.index')
            ->with('error', $e->getMessage());
    }
}



    // Login Submit Function
    // public function loginSubmit(Request $request)
    // {
    //     try {

    //         $request->validate([
    //             'email' => [
    //                 'required',
    //                 'email'
    //             ],
    //             'password' => [
    //                 'required'
    //             ]
    //         ]);

    //         $credentials = [
    //             'email'     => $request->email,
    //             'password'  => $request->password,
    //             'is_active' => 1
    //         ];

    //         if (
    //             !Auth::guard('web')->attempt(
    //                 $credentials,
    //                 $request->boolean('remember')
    //             )
    //         ) {

    //             return redirect()
    //                 ->back()
    //                 ->withInput()
    //                 ->with(
    //                     'error',
    //                     'Invalid email or password.'
    //                 );
    //         }

    //         DB::beginTransaction();

    //         $request->session()->regenerate();

    //         $user = Auth::guard('web')->user();

    //         $sessionCart = session()->get(
    //             'cart',
    //             []
    //         );

    //         if (!empty($sessionCart)) {

    //             foreach ($sessionCart as $item) {

    //                 $cart = Cart::where(
    //                     'user_id',
    //                     $user->id
    //                 )
    //                     ->where(
    //                         'product_id',
    //                         $item['product_id']
    //                     )
    //                     ->first();

    //                 if ($cart) {

    //                     $cart->quantity += $item['quantity'];

    //                     $cart->total_price =
    //                         $cart->quantity *
    //                         $cart->unit_price;

    //                     $cart->save();
    //                 } else {

    //                     Cart::create([
    //                         'uuid'        => Str::uuid(),
    //                         'user_id'     => $user->id,
    //                         'product_id'  => $item['product_id'],
    //                         'quantity'    => $item['quantity'],
    //                         'unit_price'  => $item['unit_price'],
    //                         'total_price' => $item['total_price']
    //                     ]);
    //                 }
    //             }

    //             session()->forget('cart');
    //         }

    //         DB::commit();

    //         $redirectUrl = $request->redirect_url
    //             ?: route('home.index');

    //         return redirect($redirectUrl)
    //             ->with(
    //                 'success',
    //                 'Login successful. Your cart items have been restored.'
    //             );
    //     } catch (Throwable $e) {

    //         if (DB::transactionLevel() > 0) {
    //             DB::rollBack();
    //         }

    //         Auth::guard('web')->logout();

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->with(
    //                 'error',
    //                 $e->getMessage()
    //             );
    //     }
    // }
    
    
    public function loginSubmit(Request $request)
{
    try {

        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = [
            'email'     => $request->email,
            'password'  => $request->password,
            'is_active' => 1,
        ];

        if (!Auth::guard('web')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            return back()
                ->withInput($request->except('password'))
                ->with(
                    'error',
                    'Invalid email or password.'
                );
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        DB::transaction(function () use ($user) {

            $sessionCart = session()->get('cart', []);

            if (!empty($sessionCart)) {

                foreach ($sessionCart as $item) {

                    $cart = Cart::where('user_id', $user->id)
                        ->where('product_id', $item['product_id'])
                        ->first();

                    if ($cart) {

                        $cart->quantity += $item['quantity'];
                        $cart->total_price = $cart->quantity * $cart->unit_price;
                        $cart->save();

                    } else {

                        Cart::create([
                            'uuid'        => Str::uuid(),
                            'user_id'     => $user->id,
                            'product_id'  => $item['product_id'],
                            'quantity'    => $item['quantity'],
                            'unit_price'  => $item['unit_price'],
                            'total_price' => $item['total_price'],
                        ]);
                    }
                }

                session()->forget('cart');
            }
        });

        return redirect()
            ->intended(route('home.index'))
            ->with(
                'success',
                'Login successful. Your cart items have been restored.'
            );

    } catch (Throwable $e) {

        Auth::guard('web')->logout();

        return back()
            ->withInput($request->except('password'))
            ->with('error', $e->getMessage());
    }
}




    // Logout Function
 public function logout(Request $request)
{
    try {

        $redirectUrl = $request->redirect_url ?? route('home.index');

        Auth::guard('web')->logout();

        $request->session()->regenerate();

        $request->session()->regenerateToken();

        return redirect($redirectUrl)
            ->with(
                'success',
                'You have been logged out successfully.'
            );

    } catch (Exception $e) {

        return redirect()
            ->back()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}
}
