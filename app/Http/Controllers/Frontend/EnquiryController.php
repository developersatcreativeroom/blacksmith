<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Mail\EnquiryMail;
use App\Models\Cart;
use App\Models\EnquiryProduct;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProductEnquiryMail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class EnquiryController extends Controller
{

    private $pagerecords;
    private $prefix = 'frontend.';
    private $folder = 'enquiries.';

    public function __construct()
    {
        $this->pagerecords = config('constants.FRONTEND_PAGE_RECORDS');
    }

    // Index Function
    public function index($uuid = null)
    {
        $product = null;
        $products = collect();

        if ($uuid) {

            $product = Product::select(
                'id',
                'uuid',
                'name'
            )
                ->where('uuid', $uuid)
                ->active()
                ->firstOrFail();
        } else {

            $products = Product::select(
                'id',
                'name'
            )
                ->active()
                ->orderBy('name', 'ASC')
                ->get();
        }

        // dd($product,$products);

        return view(
            $this->prefix . $this->folder . 'index',
            compact('product', 'products')
        );
    }


    // Submit function
    public function submit(Request $request)
    {

        // dd($request->all());
        try {

            $validated = $request->validate([
                'user_id'      => 'nullable|integer|exists:users,id',
                'product_id'   => 'nullable|integer|exists:products,id',
                'name'         => 'required|string|max:255',
                'email'        => 'required|email|max:255',
                'phone'        => 'required|digits:10',
                'company_name' => 'nullable|string|max:255',
                'subject'      => 'required|string|max:255',
                'message'      => 'required|string',
                'g-recaptcha-response' => 'required|string',
            ], [
                'g-recaptcha-response.required' => 'Please verify that you are not a robot.'
            ]);

            $recaptcha = Http::asForm()
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret'   => config('services.recaptcha.secret_key'),
                    'response' => $validated['g-recaptcha-response'],
                    'remoteip' => $request->ip(),
                ]);

            if (!$recaptcha->json('success')) {

                throw ValidationException::withMessages([
                    'g-recaptcha-response' => 'Captcha verification failed. Please try again.'
                ]);
            }

            unset($validated['g-recaptcha-response']);

            $validated['uuid'] = (string) Str::uuid();
            $validated['type'] = 'enquiry';

            $product = !empty($validated['product_id'])
                ? Product::find($validated['product_id'])
                : null;

            $enquiry = Enquiry::create($validated);
            $enquiry->product_name = $product?->name;

            // A mail failure should not mask a successful save.
            try {

                Mail::to(config('constants.EMAIL.send'))
                    ->send(new EnquiryMail($enquiry));
            } catch (\Exception $mailException) {

                report($mailException);
            }

            if ($request->ajax() || $request->wantsJson()) {

                return response()->json([
                    'message' => 'Enquiry submitted successfully.'
                ]);
            }

            return redirect()
                ->back()
                ->with(
                    'success',
                    'Enquiry submitted successfully.'
                );
        } catch (ValidationException $e) {

            if ($request->ajax() || $request->wantsJson()) {

                return response()->json([
                    'message' => 'Validation failed.',
                    'errors'  => $e->errors()
                ], 422);
            }

            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {

            if ($request->ajax() || $request->wantsJson()) {

                return response()->json([
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }




    public function productenquiries(Request $request)
    {


        try {

            if (!Auth::guard('web')->check()) {

                session([
                    'url.intended' => route('cart.index')
                ]);

                return redirect()
                    ->route('auth.login.index')
                    ->with(
                        'error',
                        'Please login to submit your enquiry.'
                    );
            }

            $request->validate([
                'address_id' => [
                    'required',
                    'exists:user_addresses,id'
                ]
            ]);

            DB::beginTransaction();

            $address = UserAddress::where(
                'id',
                $request->address_id
            )
                ->where(
                    'user_id',
                    Auth::guard('web')->id()
                )
                ->firstOrFail();

            $cartItems = Cart::where(
                'user_id',
                Auth::guard('web')->id()
            )
                ->get();

            if ($cartItems->isEmpty()) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Your cart is empty.'
                    );
            }

            $enquiry = Enquiry::create([
                'uuid'            => Str::uuid(),
                'user_id'         => Auth::guard('web')->id(),
                'type'            => 'product',
                'address_id'      => $address->id,
                'street_address'  => $address->street_address,
                'city'            => $address->city,
                'state'           => $address->state,
                'country'         => $address->country,
                'zip_code'        => $address->zip_code,
                'name'            => $address->name,
                'email'           => $address->email,
                'phone'           => $address->phone,
                'is_read'         => 0,
                'is_replied'      => 0

            ]);

            foreach ($cartItems as $item) {

                EnquiryProduct::create([
                    'uuid'         => Str::uuid(),
                    'enquiry_id'   => $enquiry->id,
                    'product_id'   => $item->product_id,
                    'quantity'     => $item->quantity,
                    'unit_price'   => $item->unit_price,
                    'total_price'  => $item->total_price

                ]);
            }
            
            
        $enquiry->load('products.product');
       

        // Send email to Admin
        Mail::to(config('constants.EMAIL.send'))
            ->send(new ProductEnquiryMail($enquiry));

       


            Cart::where(
                'user_id',
                Auth::guard('web')->id()
            )->delete();

            DB::commit();

            // dd($enquiry->uuid);

            return redirect()
                ->route(
                    'cart.thankyou',
                    [
                        'uuid' => $enquiry->uuid
                    ]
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
}
