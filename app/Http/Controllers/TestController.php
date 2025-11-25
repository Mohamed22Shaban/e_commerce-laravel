<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product ;
use App\Models\Categery ;
use App\Models\Customer_openin ;
use App\Models\Orderdetail;
use App\Models\Productimage;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{

    public function index(){
        $categeries = Categery::paginate(3);

        if (Auth::check()){                //code Authentication

            $tesimonies = Customer_openin::all();
        }else{
            
            $tesimonies = Customer_openin::take(2)->get();
        }

        return view('pages.index' , data:[
            'categeries'=>$categeries,
            'tesimonies'=>$tesimonies,
        ]);
    }

    public function categery($catid){
        if($catid){
            $one_cat = Product::where('cat_id' , $catid)->get();  // If Need Add Pagination Here => remove get And Replace It ->paginate(3)
            // $resualt = Product::find($catid);
            return view('pages.single-product' , data:['cat_products'=>$one_cat]);
        }else{
            $resualt = Product::all();
            return view('pages.single-product' , data:['cat_products'=>$resualt]);

        }
    }

    public function productTable(){
        $products = Product::all(); 
        return view('pages.productTable' ,data:['products'=>$products, ]);       
    }

    public function shop(){
        
        $categeries = Categery::all();
        $procucts = Product::all();
        return view('pages.shop' , data:['categeries' => $categeries , 'procucts' => $procucts]);
    }


    public function add_product(){
        $categeries = Categery::all();
        $products = Product::paginate(3);       //Pagination
        return view('pages.add_product' , data:[
            'categeries'=>$categeries,
            'products'=>$products,
        ]);
    }    


    public function post_store(){

        // validate
        request()->validate([
            'name'=> ['required'  , 'max:8'],
            'price'=>['required'],
            'imagepath' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // path of image
        $photoPath = request()->imagepath ->move(
            'uploads' , Str::uuid()->toString(). '-' . request()->imagepath->getClientOriginalName());
            
            // this way include update and add in the same method
            // تعديل المنتج
            // first => update method its pivat on "id"
        if (request()-> id){            
            $product = Product :: find(request()->id);
            $product->name =request()->name;
            $product->price = request()->price;
            $product->quantity = request()->quantity;
            $product->description = request()->description;
            $product->imagepath = $photoPath;
            $product->cat_id = request()->cat_id;
            $product->save();
            return to_route('index')->with('success' , 'product updated successfully');

        }

        // اضافه المنتج
        else{
    
            // this way need to $fillable
        //     $name = request()->name;
        //     $price = request()->price;
        //     $quantity = request()->quantity;
        //     $description = request()->description;
        //     $imagepath = request()->imagepath;
        //     $cat_id = request()->cat_id;
    
        //     Product::create(
        //         [
        //             'name' => $name,
        //             'price' => $price,
        //             'quantity' => $quantity,
        //             'description' => $description,
        //             'imagepath' => $imagepath,
        //             'cat_id' => $cat_id,
        //         ]
        //         );
        //         return to_route('index');


        // }
            // another way 

        
        $product = new Product;
        $product->name =request()->name;
        $product->price = request()->price;
        $product->quantity = request()->quantity;
        $product->description = request()->description;
        $product->imagepath = $photoPath;
        $product->cat_id = request()->cat_id;
        $product->save();
        return to_route('index');

    }  
    }  
    
    public function destroy_product($cat_id){
        $prod = Product::find($cat_id);
        $prod->delete();
        return to_route('index');
    }


    public function edit_product($id){
        $categeries = Categery::all();
        $one_product = Product::find($id) ;

        return view('pages.edit' , data:[
            'categeries'=> $categeries,
            'one_product'=> $one_product,
        ]);
    }

    // public function update_product($id){
    //     $name = request()->name;
    //     $price = request()->price;
    //     $quantity = request()->quantity;
    //     $description = request()->description;
    //     $imagepath = request()->imagepath;
    //     $cat_id = request()->cat_id;

        
    //     $singleProduct = Product::find($id);  // => Notice  $id should the same name Never change $id
    //     $singleProduct ->update([
    //         'name' => $name,
    //         'price' => $price,
    //         'quantity' => $quantity,
    //         'description' => $description,
    //         'imagepath' => $imagepath,
    //         'cat_id' => $cat_id,
    //     ]);
    //     return to_route('index')->with('seccess','product has been updated seccessfully');
    // }

    public function about(){
        return view('pages.about');
    }    
    public function contact(){
        return view('pages.contact');
    } 
    
    
    public function review(){

        $tesimonies = Customer_openin::all();
        return view('pages.review',data:[
            'tesimonies'=> $tesimonies,
        ]);
    }
    
    public function add_review(){
        
        $review = new Customer_openin;
        $review ->name =request()->name;
        $review ->testmony =request()->testmony;
        $review ->imagepath = 'dddddd';
        $review ->job =request()->job;
        $review->save();
        
        
        return to_route('index')->with('success' , 'Your Review Has Been Created');
    }
    
    
    
    
    public function cart()
    {
        // الحصول على المستخدم الحالي
        $user_id = auth()->user()->id;        // => get from Authentication 
        $cartproducts = Cart::where('user_id', $user_id)->with('product')->get();  // product => belongs to function product exist in Cart Model

        return view('pages.cart', [
            'cartproducts' => $cartproducts,
        ]);
    }

    public function addToCart($id){
    // الحصول على المستخدم الحالي
    $user_id = auth()->user()->id;

    // التحقق إذا كان المنتج موجود بالفعل في السلة لنفس المستخدم
    $cartItem = Cart::where('user_id', $user_id)
        ->where('product_id', $id)
        ->first();

    if ($cartItem) {
        // زيادة الكمية لو المنتج موجود بالفعل
        $cartItem->quantity += 1;
        $cartItem->save();
    } else {
        // إضافة منتج جديد إلى السلة
        $newcart = new Cart();
        $newcart->product_id = $id;
        $newcart->quantity = 1;
        $newcart->user_id = $user_id;   // ✅ هنا كان الخطأ
        $newcart->save();
    }

    return to_route('cart')->with('success', 'Product added to cart successfully.');
    }





    public function deleteCart($id){

        $cart = Cart::find($id);
        $cart->delete();
        return to_route('cart')->with('success','cart deleted');
    }

// -------------------------------------------------------
public function addProductImage($id){
    
    $addImage = Productimage::where('product_id',operator: $id)->get();
    $product = Product::find(id: $id);
    
    // get related products
    $related_product = Product::where('cat_id' , $product->cat_id)->where('id' , '!=' , $id)
    ->inRandomOrder()->limit(3)->get();
    
        return view('pages.addimage',[

            'product'=>$product,
            'addImage'=>$addImage,
            'related_product'=> $related_product,
        ]);
    }

    public function image_store($id){
        $image_store = new Productimage();
        $image_store ->product_id = $id;         // to bond image with product
        $path = request()->imagepath ->move(
                'uploads' , Str::uuid()->toString(). '-' . request()->imagepath->getClientOriginalName());
                
        $image_store->imagepath =$path;
        $image_store->save();
        return back()->with('success' , 'image added');
    }

    public function deleteimage($id){
        $findimage = Productimage::find($id);
        $findimage->delete();
        return back()->with('success' , 'image deleted');

    }

    
    // -------------------------------------------------------

    public function checkout(){

        return view('pages.checkout',data:[]);
    }


    public function order(){
        // bring user_id
        $user_id = auth()->user()->id;

        // bring Form details
        $orderObj = new Order();
        $orderObj->name = request()->name;
        $orderObj->email = request()->email;
        $orderObj->note = request()->note;
        $orderObj->phone = request()->phone;
        $orderObj->address = request()->address;
        $orderObj->user_id = $user_id;
        $orderObj->save();

        // bring cart details
        $cartProducts = Cart::with('product')->where('user_id' , $user_id)->get();

        // insert to Orderdetail  Cart data
        foreach ($cartProducts as $item) {
            $newOrderDetail = new Orderdetail();
            $newOrderDetail->product_id = $item->product_id;
            $newOrderDetail ->price = $item->product->price;
            $newOrderDetail ->quantity = $item->quantity;
            $newOrderDetail ->order_id = $orderObj->id;
            $newOrderDetail->save();
        }

        // delete cart
        Cart::where('user_id' , $user_id)->delete();


        return to_route('cart')->with('success' , 'COMPLETED');
    }







}





?>