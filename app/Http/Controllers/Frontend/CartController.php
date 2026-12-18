<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Cart;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class CartController extends Controller
{

    private $pagerecords;
    private $prefix = 'frontend.';
    private $folder = 'cart.';

    public function __construct()
    {
        $this->pagerecords = config('constants.FRONTEND_PAGE_RECORDS');
    }

    // Index Function

    // Index Function
    public function index($uuid = null)
    {
        try {

            if (!Auth::guard('web')->check()) {

                session([
                    'url.intended' => url()->current()
                ]);

                return redirect()
                    ->route('auth.login.index')
                    ->with(
                        'error',
                        'Please login to view your cart items.'
                    );
            }

            $userId = Auth::guard('web')->id();

            $cartItems = Cart::with([
                'product:id,uuid,name,image,price'
            ])
                ->select(
                    'id',
                    'uuid',
                    'user_id',
                    'product_id',
                    'quantity',
                    'unit_price',
                    'total_price'
                )
                ->where(
                    'user_id',
                    $userId
                )
                ->latest()
                ->get();

            $subTotal = $cartItems->sum(
                'total_price'
            );

            $totalQuantity = $cartItems->sum(
                'quantity'
            );

            $addresses = UserAddress::select(
                'id',
                'uuid',
                'user_id',
                'name',
                'email',
                'phone',
                'street_address',
                'city',
                'state',
                'country',
                'zip_code',
                'is_default',
                'is_active'
            )
                ->where(
                    'user_id',
                    $userId
                )
                ->whereNull('deleted_at')
                ->where(
                    'is_active',
                    1
                )
                ->latest()
                ->get();

            // dd($uuid);

            $enquiryDetails = null;

            if ($uuid) {

                $enquiryDetails = Enquiry::with([
                    'products.product'
                ])
                    ->where(
                        'uuid',
                        $uuid
                    )
                    ->first();
            }



            // dd($enquiryDetails,$uuid);

            return view(
                $this->prefix . $this->folder . 'index',
                compact(
                    'cartItems',
                    'subTotal',
                    'totalQuantity',
                    'addresses',
                    'enquiryDetails'
                )
            );
        } catch (Throwable $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    public function details($uuid)
    {
        $blog = Blog::with('category')
            ->select(
                'id',
                'uuid',
                'title',
                'slug',
                'blog_category_id',
                'author',
                'post_date',
                'image',
                'short_description',
                'description',
                'seo_title',
                'seo_description',
                'seo_keywords'
            )
            ->where('uuid', $uuid)
            ->where('is_active', 1)
            ->firstOrFail();

        $recentBlogs = Blog::select(
            'id',
            'title',
            'slug',
            'image',
            'post_date'
        )
            ->where('is_active', 1)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(5)
            ->get();

        $categories = BlogCategory::select(
            'id',
            'name',
            'slug'
        )
            ->where('is_active', 1)
            ->get();

        $products = Product::select(
            'id',
            'name'
        )
            ->active()
            ->orderBy('name', 'ASC')
            ->get();

        return view(
            $this->prefix . $this->folder . 'details',
            compact(
                'products',
                'blog',
                'recentBlogs',
                'categories'
            )
        );
    }

        public function thankyou($uuid)
    {


        $enquiry = Enquiry::with([
            'products.product'
        ])
            ->where(
                'uuid',
                $uuid
            )
            ->firstOrFail();

                // dd($uuid.$enquiry);

        return view('frontend.enquiries.thankyou',
            compact('enquiry')
        );
    }



    public function saveOrUpdate(Request $request, $uuid = null)
    {
        try {

            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255'
                ],
                'email' => [
                    'nullable',
                    'email',
                    'max:255'
                ],
                'phone' => [
                    'required',
                    'digits:10'
                ],
                'street_address' => [
                    'required'
                ],
                'city' => [
                    'required',
                    'max:100'
                ],
                'state' => [
                    'required',
                    'max:100'
                ],
                'country' => [
                    'required',
                    'max:100'
                ],
                'zip_code' => [
                    'required',
                    'max:20'
                ]
            ]);

            DB::beginTransaction();

            $userId = Auth::guard('web')->id();

            if ($uuid) {

                $address = UserAddress::where(
                    'uuid',
                    $uuid
                )
                    ->where(
                        'user_id',
                        $userId
                    )
                    ->firstOrFail();
            } else {

                $addressCount = UserAddress::where(
                    'user_id',
                    $userId
                )
                    ->whereNull('deleted_at')
                    ->count();

                if ($addressCount >= 2) {

                    return redirect()
                        ->back()
                        ->withInput()
                        ->with(
                            'error',
                            'You can add a maximum of 2 addresses.'
                        );
                }

                $address = new UserAddress();

                $address->uuid = Str::uuid();

                $address->user_id = $userId;
            }

            if ($request->is_default) {

                UserAddress::where(
                    'user_id',
                    $userId
                )
                    ->update([
                        'is_default' => 0
                    ]);
            }

            $address->name = $request->name;
            $address->email = $request->email;
            $address->phone = $request->phone;
            $address->street_address = $request->street_address;
            $address->city = $request->city;
            $address->state = $request->state;
            $address->country = $request->country;
            $address->zip_code = $request->zip_code;
            $address->is_default = $request->is_default ? 1 : 0;
            $address->is_active = 1;

            $address->save();

            DB::commit();

            return redirect()
                ->back()
                ->with(
                    'success',
                    $uuid
                        ? 'Address updated successfully.'
                        : 'Address added successfully.'
                );
        } catch (Throwable $e) {

            // dd($e->getMessage());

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




    // Cart Submit Function
    public function cartSubmit(Request $request)
{
    try {

        $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'id'),
            ],
            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $quantity = $request->quantity ?? 1;

        $product = Product::select(
            'id',
            'name',
            'price',
            'image'
        )
            ->active()
            ->findOrFail($request->product_id);

        if ($request->type === 'enquiry' && !Auth::guard('web')->check()) {

            session([
                'url.intended' => route('cart.index')
            ]);

            return redirect()
                ->route('auth.login.index')
                ->with(
                    'error',
                    'Please login to continue.'
                );
        }

        if (!Auth::guard('web')->check()) {

            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {

                if ($request->type === 'enquiry') {

                    return redirect()
                        ->route('cart.index')
                        ->with(
                            'success',
                            'Product is already in your cart.'
                        );
                }

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'This product has already been added to your cart.'
                    );
            }

            $cart[$product->id] = [
                'product_id'  => $product->id,
                'name'        => $product->name,
                'image'       => $product->image,
                'quantity'    => $quantity,
                'unit_price'  => $product->price,
                'total_price' => $product->price * $quantity,
            ];

            session()->put('cart', $cart);

            if ($request->type === 'enquiry') {

                return redirect()
                    ->route('cart.index')
                    ->with(
                        'success',
                        'Product added to cart successfully.'
                    );
            }

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Product added to cart successfully.'
                );
        }

        DB::beginTransaction();

        $cart = Cart::where('user_id', Auth::guard('web')->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {

            if ($request->type === 'enquiry') {

                $cart->quantity += $quantity;
                $cart->total_price = $cart->quantity * $cart->unit_price;
                $cart->save();

                DB::commit();

                return redirect()
                    ->route('cart.index')
                    ->with(
                        'success',
                        'Product quantity updated in your cart.'
                    );
            }

            DB::rollBack();

            return redirect()
                ->back()
                ->with(
                    'error',
                    'This product has already been added to your cart.'
                );
        }

        Cart::create([
            'uuid'        => Str::uuid(),
            'user_id'     => Auth::guard('web')->id(),
            'product_id'  => $product->id,
            'quantity'    => $quantity,
            'unit_price'  => $product->price,
            'total_price' => $product->price * $quantity,
        ]);

        DB::commit();

        if ($request->type === 'enquiry') {

            return redirect()
                ->route('cart.index')
                ->with(
                    'success',
                    'Product added to cart successfully.'
                );
        }

        return redirect()
            ->back()
            ->with(
                'success',
                'Product added to cart successfully.'
            );

    } catch (Throwable $e) {

        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return redirect()
            ->back()
            ->withInput()
            ->with(
                'error',
                $e->getMessage()
            );
    }
}
//     public function cartSubmit(Request $request)
// {
//     try {

//         $request->validate([
//             'product_id' => [
//                 Rule::when(
//                     $request->type !== 'enquiry',
//                     ['required', Rule::exists('products', 'id')],
//                     ['nullable']
//                 ),
//             ],
//             'quantity' => [
//                 'nullable',
//                 'integer',
//                 'min:1',
//             ],
//         ]);

//         $quantity = $request->quantity ?? 1;
//         $product = null;

//         if ($request->type !== 'enquiry') {
//             $product = Product::select(
//                 'id',
//                 'name',
//                 'price',
//                 'image'
//             )
//             ->active()
//             ->findOrFail($request->product_id);
//         }

//         if ($request->type === 'enquiry' && !Auth::guard('web')->check()) {
//           session(['redirect_after_login' => route('cart.index')]);

// return redirect()
//     ->route('auth.login.index')
//     ->with('error', 'Please login to continue.');
//         }

//         if (!Auth::guard('web')->check()) {

//             $cart = session()->get('cart', []);

//             if (isset($cart[$product->id])) {
//                 return redirect()
//                     ->back()
//                     ->with(
//                         'error',
//                         'This product has already been added to your cart.'
//                     );
//             }

//             $cart[$product->id] = [
//                 'product_id'  => $product->id,
//                 'name'        => $product->name,
//                 'image'       => $product->image,
//                 'quantity'    => $quantity,
//                 'unit_price'  => $product->price,
//                 'total_price' => $product->price * $quantity,
//             ];

//             session()->put('cart', $cart);

//             return redirect()
//                 ->back()
//                 ->with(
//                     'success',
//                     'Product added to cart successfully.'
//                 );
//         }

//         if ($request->type === 'enquiry') {
//             return redirect()
//                 ->route('cart.index')
//                 ->with(
//                     'success',
//                     'Enquiry submitted successfully.'
//                 );
//         }

//         DB::beginTransaction();

//         $cart = Cart::where('user_id', Auth::guard('web')->id())
//             ->where('product_id', $product->id)
//             ->first();

//         if ($cart) {
//             DB::rollBack();

//             return redirect()
//                 ->back()
//                 ->with(
//                     'error',
//                     'This product has already been added to your cart.'
//                 );
//         }

//         Cart::create([
//             'uuid'        => Str::uuid(),
//             'user_id'     => Auth::guard('web')->id(),
//             'product_id'  => $product->id,
//             'quantity'    => $quantity,
//             'unit_price'  => $product->price,
//             'total_price' => $product->price * $quantity,
//         ]);

//         DB::commit();

//         return redirect()
//             ->back()
//             ->with(
//                 'success',
//                 'Product added to cart successfully.'
//             );

//     } catch (Throwable $e) {

//         if (DB::transactionLevel() > 0) {
//             DB::rollBack();
//         }

//         return redirect()
//             ->back()
//             ->withInput()
//             ->with(
//                 'error',
//                 $e->getMessage()
//             );
//     }
// }
//     public function cartSubmit(Request $request)
//     {
//         try {
            
         

//     $request->validate([
//     'product_id' => [
//         Rule::when(
//             $request->type !== 'enquiry',
//             ['required', Rule::exists('products', 'id')],
//             ['nullable']
//         ),
//     ],
//     'quantity' => [
//         'nullable',
//         'integer',
//         'min:1',
//     ],
// ]);

//             $product = Product::select(
//                 'id',
//                 'name',
//                 'price',
//                 'image'
//             )
//                 ->active()
//                 ->findOrFail(
//                     $request->product_id
//                 );

//             $quantity = $request->quantity ?? 1;



//             if ($request->type === 'enquiry' && !Auth::guard('web')->check()) {

//                 return redirect()
//                     ->route(
//                         'auth.login.index',
//                         [
//                             'redirect' => route('cart.index')
//                         ]
//                     )
//                     ->with(
//                         'error',
//                         'Please login to continue.'
//                     );
//             }

//             if (!Auth::guard('web')->check()) {

//                 $cart = session()->get(
//                     'cart',
//                     []
//                 );

//               if ($request->type !== 'enquiry') {

//     if (isset($cart[$product->id])) {

//         return redirect()
//             ->back()
//             ->with(
//                 'error',
//                 'This product has already been added to your cart.'
//             );
//     }

// }

//                 $cart[$product->id] = [
//                     'product_id'  => $product->id,
//                     'name'        => $product->name,
//                     'image'       => $product->image,
//                     'quantity'    => $quantity,
//                     'unit_price'  => $product->price,
//                     'total_price' => $product->price * $quantity
//                 ];

//                 session()->put(
//                     'cart',
//                     $cart
//                 );

//                 return redirect()
//                     ->back()
//                     ->with(
//                         'success',
//                         'Product added to cart successfully.'
//                     );
//             }

//             DB::beginTransaction();

//             $cart = Cart::where(
//                 'user_id',
//                 Auth::guard('web')->id()
//             )
//                 ->where(
//                     'product_id',
//                     $product->id
//                 )
//                 ->first();

//             if ($cart) {

//                 DB::rollBack();

//                 return redirect()
//                     ->back()
//                     ->with(
//                         'error',
//                         'This product has already been added to your cart.'
//                     );
//             }

//             Cart::create([
//                 'uuid'        => Str::uuid(),
//                 'user_id'     => Auth::guard('web')->id(),
//                 'product_id'  => $product->id,
//                 'quantity'    => $quantity,
//                 'unit_price'  => $product->price,
//                 'total_price' => $product->price * $quantity
//             ]);

//             DB::commit();

//             if ($request->type === 'enquiry') {

//                 return redirect()
//                     ->route('cart.index')
//                     ->with(
//                         'success',
//                         'Product added successfully.'
//                     );
//             }

//             return redirect()
//                 ->back()
//                 ->with(
//                     'success',
//                     'Product added to cart successfully.'
//                 );
//         } catch (Throwable $e) {

//             if (DB::transactionLevel() > 0) {
//                 DB::rollBack();
//             }

//             return redirect()
//                 ->back()
//                 ->withInput()
//                 ->with(
//                     'error',
//                     $e->getMessage()
//                 );
//         }
//     }
    
//   public function cartSubmit(Request $request)
// {
//     try {

//         $request->validate([
//             'product_id' => ['required', 'exists:products,id'],
//             'quantity'   => ['nullable', 'integer', 'min:1'],
//         ]);

//         // Login required for enquiry
//         if ($request->type === 'enquiry' && !Auth::guard('web')->check()) {

//             session()->put('url.intended', route('cart.index'));

//             return redirect()
//                 ->route('auth.login.index')
//                 ->with('error', 'Please login to continue.');
//         }

//         $product = Product::select(
//                 'id',
//                 'name',
//                 'price',
//                 'image'
//             )
//             ->active()
//             ->findOrFail($request->product_id);

//         $quantity = (int) ($request->quantity ?? 1);

//         /*
//         |--------------------------------------------------------------------------
//         | Guest Cart
//         |--------------------------------------------------------------------------
//         */

//         if (!Auth::guard('web')->check()) {

//             $cart = session()->get('cart', []);

//             if (isset($cart[$product->id])) {

//                 return back()->with(
//                     'error',
//                     'This product has already been added to your cart.'
//                 );
//             }

//             $cart[$product->id] = [
//                 'product_id'  => $product->id,
//                 'name'        => $product->name,
//                 'image'       => $product->image,
//                 'quantity'    => $quantity,
//                 'unit_price'  => $product->price,
//                 'total_price' => $product->price * $quantity,
//             ];

//             session()->put('cart', $cart);

//             return back()->with(
//                 'success',
//                 'Product added to cart successfully.'
//             );
//         }

//         /*
//         |--------------------------------------------------------------------------
//         | Logged In Cart
//         |--------------------------------------------------------------------------
//         */

//         $exists = Cart::where('user_id', Auth::guard('web')->id())
//             ->where('product_id', $product->id)
//             ->exists();

//         if ($exists) {

//             return back()->with(
//                 'error',
//                 'This product has already been added to your cart.'
//             );
//         }

//         DB::transaction(function () use ($product, $quantity) {

//             Cart::create([
//                 'uuid'        => Str::uuid(),
//                 'user_id'     => Auth::guard('web')->id(),
//                 'product_id'  => $product->id,
//                 'quantity'    => $quantity,
//                 'unit_price'  => $product->price,
//                 'total_price' => $product->price * $quantity,
//             ]);
//         });

//         if ($request->type === 'enquiry') {

//             return redirect()
//                 ->route('cart.index')
//                 ->with('success', 'Product added successfully.');
//         }

//         return back()->with(
//             'success',
//             'Product added to cart successfully.'
//         );

//     } catch (Throwable $e) {

//         return back()
//             ->withInput()
//             ->with('error', $e->getMessage());
//     }
// }


    public function quantityupdate(Request $request)
    {
        try {

            $request->validate([
                'product_id' => [
                    'required',
                    'exists:products,id'
                ],
                'quantity' => [
                    'required',
                    'integer',
                    'min:1'
                    
                ]
            ]);

            $product = Product::select(
                'id',
                'price'
            )
                ->active()
                ->findOrFail(
                    $request->product_id
                );

            $quantity = $request->quantity;

            // Guest User Cart (Session)
            if (!Auth::guard('web')->check()) {

                $cart = session()->get(
                    'cart',
                    []
                );

                if (!isset($cart[$product->id])) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Product not found in cart.'
                    ], 404);
                }

                $cart[$product->id]['quantity'] = $quantity;
                $cart[$product->id]['total_price'] = $product->price * $quantity;

                session()->put(
                    'cart',
                    $cart
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Quantity updated successfully.'
                ]);
            }

            // Logged In User Cart
            DB::beginTransaction();

            $cart = Cart::where(
                'user_id',
                Auth::guard('web')->id()
            )
                ->where(
                    'product_id',
                    $product->id
                )
                ->first();

            if (!$cart) {

                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Product not found in cart.'
                ], 404);
            }

            $cart->update([
                'quantity'    => $quantity,
                'total_price' => $product->price * $quantity
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Quantity updated successfully.'
            ]);
        } catch (Throwable $e) {

            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function destroy($id)
    {
        try {

            if (!Auth::guard('web')->check()) {

                $cart = session()->get(
                    'cart',
                    []
                );

                if (isset($cart[$id])) {

                    unset($cart[$id]);

                    session()->put(
                        'cart',
                        $cart
                    );

                    return redirect()
                        ->back()
                        ->with(
                            'success',
                            'Product removed from cart successfully.'
                        );
                }

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Cart item not found.'
                    );
            }

            DB::beginTransaction();

            $cart = Cart::where(
                'id',
                $id
            )
                ->where(
                    'user_id',
                    Auth::guard('web')->id()
                )
                ->first();

            if (!$cart) {

                DB::rollBack();

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Cart item not found.'
                    );
            }

            $cart->delete();

            DB::commit();

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Product removed from cart successfully.'
                );
        } catch (Throwable $e) {

            if (DB::transactionLevel() > 0) {

                DB::rollBack();
            }

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }




    public function setDefault(Request $request)
    {
        try {

            $request->validate([
                'address_id' => [
                    'required',
                    'exists:user_addresses,id'
                ]
            ]);

            UserAddress::where(
                'user_id',
                Auth::guard('web')->id()
            )->update([
                'is_default' => 0
            ]);

            UserAddress::where(
                'id',
                $request->address_id
            )
                ->where(
                    'user_id',
                    Auth::guard('web')->id()
                )
                ->update([
                    'is_default' => 1
                ]);

            return response()->json([
                'status' => true,
                'message' => 'Default address updated successfully.'
            ]);
        } catch (Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
