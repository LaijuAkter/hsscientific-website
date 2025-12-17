<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthenticationController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PageContentController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Frontend\WebContactController;
use App\Http\Controllers\Frontend\WebCustomerController;
use App\Http\Controllers\Frontend\WebDashboardController;
use App\Http\Controllers\Frontend\WebHomeController;
use App\Http\Controllers\Frontend\WebOrderController;
use App\Http\Controllers\Frontend\WebProductController;
use App\Http\Controllers\Frontend\SearchController;
use Illuminate\Support\Facades\Mail;
use Laravel\Prompts\SearchPrompt;

// Route::get('/test-mail', function () {
//     Mail::raw('This is a test email from HSS Scientific Laravel backend.', function ($message) {
//         $message->to('your@gmail.com')
//                 ->subject('Test Email from HSS Scientific');
//     });

//     return 'Mail sent successfully!';
// });


//frontend routes start

//home

Route::get('/', [WebHomeController::class, 'home'])->name('home');

// Route::post('/contact/send', [WebCustomerController::class, 'sendContactMail'])->name('contact.send');

//customer signin and signup
Route::get('/sign-up', [WebCustomerController::class, 'signUp'])->name('sign.up');
Route::post('/do-sign-up', [WebCustomerController::class, 'doSignUp'])->name('do.sign.up');

Route::get('/sign-in', [WebCustomerController::class, 'signIn'])->name('sign.in');
Route::post('/do-sign-in', [WebCustomerController::class, 'doSignIn'])->name('do.sign.in');

//for clear cart from session
//Route::get('/clear-cart', [WebOrderController::class, 'clearCart'])->name('frontend.clear.cart');

//category by product
Route::get('/shop/{slug}', [WebProductController::class, 'categoryProduct'])->name('shop');

// page slug 
Route::get('/page/{slug}', [PageController::class, 'show'])->name('frontend.pages.page');

//category slug
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('frontend.pages.category');

//Subcategory slug
Route::get('/subcategory/{slug}', [WebProductController::class, 'show'])->name('frontend.pages.sub_category');

//single product details
Route::get('/product/details/{slug}', [WebProductController::class, 'productDetails'])->name('product.details');

//dashboard
Route::get('/dashboard', [WebDashboardController::class, 'index'])->name('customer.dashboard');

//cuatomer order table
Route::get('/orders-table', [WebDashboardController::class, 'ordertable'])->name('customer.orders');


// product_shop
Route::get('/products-shop/{slug}', [WebHomeController::class, 'shop'])->name('shop.product');




// cart
Route::get('/cart', [WebOrderController::class, 'cart'])->name('cart.page');

//add to cart
Route::get('/add-to-cart/{slug}', [WebOrderController::class, 'addToCart'])->name('add.to.cart');

//remove cart
Route::get('/remove-from-cart/{slug}', [WebOrderController::class, 'removeFromCart'])->name('remove.from.cart');

//update cart
Route::post('/update-cart', [WebOrderController::class, 'updateCart'])->name('update.cart');

//contact
Route::get('/contact-us', [WebContactController::class, 'contact'])->name('contact.us');
Route::post('/contact-us-query', [WebContactController::class, 'store'])->name('contact.us.query');

//faq
Route::get('/faq',[WebHomeController::class,'faq'])->name('faq');

Route::group(['middleware' => 'customerAuth'], function () {

    //checkout
    Route::get('/checkout', [WebOrderController::class, 'checkout'])->name('checkout');

    //shipping address
    Route::get('/shipping-info', [WebOrderController::class, 'shippingInfo'])->name('shipping.info');

    //place order
    Route::post('/place-order', [WebOrderController::class, 'placeOrder'])->name('place.order');

    //Sign-Out
    Route::get('/sign-out', [WebCustomerController::class, 'signOut'])->name('sign.out');
});


Route::get('/all-categories',[WebHomeController::class,'allcategory'])->name('allcategories');

//buynow
Route::get('/buynow/{productId}', [WebOrderController::class, 'buynow'])->name('buynow.page');

Route::post('/buynow/store', [WebOrderController::class, 'buynowstore'])->name('buynow.store');


//frontend routes end


//backend routes start
Route::get('/create-slug',[SubCategoryController::class,'createSlug'])->name('backend.createslug.page');

//for deliverycharge update
Route::post('/orders/{id}/apply-delivery-charge', [OrderController::class, 'applyDeliveryCharge'])->name('orders.applyDeliveryCharge');

Route::post('/admin/order/update-status', [OrderController::class, 'updateStatus'])->name('admin.order.updateStatus');

Route::middleware(['auth:customerGuard'])->group(function () {
    Route::get('/customer/order/{id}/detail', [WebDashboardController::class, 'customerOrderDetail'])
        ->name('customer.order.detail');
});


//invoice print
Route::get('/invoice-print/{id}',[OrderController::class, 'invoice'])->name('invoice');

//pdf download
Route::get('/invoice-print/{id}/download-pdf', [OrderController::class, 'downloadPdf'])->name('invoice.download.pdf');


//searches
Route::get('/search', [SearchController::class, 'index'])->name('search');


//authentication and management
Route::group(['prefix' => 'admin'], function () {

    //login
    Route::get('/login', [AuthenticationController::class, 'login'])->name('admin.login');
    Route::post('/do-login', [AuthenticationController::class, 'doLogin'])->name('admin.do-login');

    Route::group(['middleware' => 'auth'], function () {
        //Dashboard
        Route::get('/', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

        //category-management
        Route::group(['prefix' => 'category-management'], function () {
            Route::get('/', [CategoryController::class, 'create'])->name('admin.category.create');
            Route::post('/store', [CategoryController::class, 'store'])->name('admin.category.store');
            Route::get('/index', [CategoryController::class, 'index'])->name('admin.category.index');
            Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
            Route::post('/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
            Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.category.destroy');
        });

        //sub-category-management
        Route::group(['prefix' => 'sub-category-management'], function () {
            Route::get('/', [SubCategoryController::class, 'create'])->name('admin.sub.category.create');
            Route::post('/store', [SubCategoryController::class, 'store'])->name('admin.sub.category.store');
            Route::get('/index', [SubCategoryController::class, 'index'])->name('admin.sub.category.index');
            Route::get('/edit/{id}', [SubCategoryController::class, 'edit'])->name('admin.sub.category.edit');
            Route::post('/update/{id}', [SubCategoryController::class, 'update'])->name('admin.sub.category.update');
            Route::delete('/delete/{id}', [SubCategoryController::class, 'destroy'])->name('admin.sub.category.destroy');
        });

        //product-management
        Route::group(['prefix' => 'product-management'], function () {
            Route::get('/', [ProductController::class, 'create'])->name('admin.product.create');
            Route::post('/store', [ProductController::class, 'store'])->name('admin.product.store');
            Route::get('/index', [ProductController::class, 'index'])->name('admin.product.index');
            Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin.product.edit');
            Route::post('/update/{id}', [ProductController::class, 'update'])->name('admin.product.update');
            Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('admin.product.destroy');
        });

        //order-management
        Route::group(['prefix' => 'order-management'], function () {
            Route::get('/view', [OrderController::class, 'list'])->name('admin.order.view');
            Route::get('/detail/{id}', [OrderController::class, 'detail'])->name('admin.order.detail');
        });

        Route::get('/logout', [AuthenticationController::class, 'logout'])->name('admin.logout');


    });

    // page-content-management

    Route::group(['prefix' => 'page-content-management'], function () {
        // Route::get('/', [PageContentController::class, 'create'])->name('admin.page.create');
        Route::post('/store', [PageContentController::class, 'store'])->name('admin.page_content.store');
        Route::get('/index', [PageContentController::class, 'index'])->name('admin.page_content.index');
        Route::get('/edit/{id}', [PageContentController::class, 'edit'])->name('admin.page_content.edit');
        Route::post('/update/{id}', [PageContentController::class, 'update'])->name('admin.page_content.update');
        Route::delete('/delete/{id}', [PageContentController::class, 'destroy'])->name('admin.page_content.destroy');
    });

        // page-management
    Route::group(['prefix' => 'page-management'], function () {
       // Route::get('/', [PageContentController::class, 'create'])->name('admin.page.create');
        Route::get('/index', [PageController::class, 'index'])->name('admin.page.index');
        Route::post('/store', [PageController::class, 'store'])->name('admin.page.store');
        Route::get('/edit/{id}', [PageController::class, 'edit'])->name('admin.page.edit');
        Route::post('/update/{id}', [PageController::class, 'update'])->name('admin.page.update');
        Route::delete('/delete/{page}', [PageController::class, 'destroy'])->name('admin.page.destroy');



    });

});






