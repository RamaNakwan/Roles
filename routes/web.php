<?php

use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\view;
use Mockery\Generator\Method;
use Symfony\Component\Console\Input\Input;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     // return view('welcome');
// // return  '<h1>welcome</h1>';
// });
 // *10
//? int و whereNumber() مشان نعمل شرط انو يكون رقم بسس
// Route::get('edit/{id?}',function( int $id=null){
//     return 'Edit Id =' .$id ;
// });

// Route::get('edit/{id?}',function($id=null){
//     return 'Edit Record Id =' .$id ;
// })->whereNumber('id');

// Route::get('ed/{id}',function($id){
//     return 'welcome id =' .$id ;
// })->where(['id'=>'[1-5]+']);
// ? مشان يكون الاسم حصرا من نوع string ونستخدم whereAlpha

// Route::get('ed/{name}',function($name){
//     return 'welcome id =' .$name ;
// })->where(['name'=>'[a-z]+']);

// Route::get('ed/{name}',function($name){
//     return 'welcome id =' .$name ;
// })->whereAlpha('name');

// Route::get('ed/{name}',function( string $name){
//     return 'welcome id =' .$name ;
// });

// ? ممكن نعرف اكتر من متغير
 // ? اشارة ال + انو فوق اخر شي حاطينه بالشرط بزيادة 1 بسس
// ? اذا شلناها لاشارة ال + بعود بصير لعند المجال يلي حددناه
//  Route::get('edit/{id}/{name}',function($id,$name){
//     return 'Edit Record Id =' .$id .'/Name IS'.$name;
// })->where(['id'=>'[1-10]+','name'=>'[a-zA-Z]+']);

// ? في هذه الطريقة منخلي الشرط في ال Route Service Provider
Route::get('edit/{id}/{name}',function($id,$name){
    return  'WELCOME IN Route Service Provider=='. $id .'=='.$name ;
});
Route::get('dat/{data}', function ($data) {
    return  'welcome in WhereAlphaNumeric=='. $data;
})->whereAlphaNumeric('data');

// Route::get('dat/{data}/{dat}', function ($data,$dat) {
//     return  'welcome in WhereAlphaNumeric=='. $data .'=='.$dat;
// })->whereAlphaNumeric('data','dat');

// ! ما رح تشتغل لازم نجيب مثال من النت
// Route::get('da/{id}',function($id){
//     return 'welcome in whereUlid=='.$id;
// })->whereUlid('id');

//! ننتبه الى انه يجب النرنيب مين رح يكون null منضعه آخر الشيئ
// Route::get('edit/{name}/{id?}',function($name,$id=null){
//     return 'Edit Record Id =' .$id .'Name IS'.$name;
// });

// ? whereIn مجموعة شغلات لازم نطلبها لتتحقق اذا موجودة بترجعها
Route::get('edit/{name}',function($name){
    return 'welcome to whereIn=='. $name;
})->whereIn('name',['star','book','laravel']);

    // *8+9
    // Route::get('/', function () {

//     return '<form action="ma" method="get">
//    <input type="submit" Name="go" value="go"/> go
//     </form> ';

   // !انتباه هام بمكن استخدام ال value'.csrf_token().'
//    <input type="hidden" Name="_token" value="'.csrf_token().'" >
     //!    ويمكن استخدام '.csrf_field().'
    // return '<form action="map" Method="post"  >
    // <input type="submit" Name="po" >
    // '.csrf_field().'
    // </form>';
    // return view('map');

    // return '<form action="mapp" Method="post">
    // <input type="submit" value="put">
    // <input type="hidden" Name="_method" value="put">
    // '.csrf_field().'
    // </form>';

    //     return '<form action="del" method="post">
    // <input type="submit" Name="_method" value="delete">
    //  '.csrf_field().'
    //     </form>';


    // return '<form action="pat" method="post">
    // <input type="submit" Name="_method" value="patch">
    //  '.csrf_field().'
    //     </form>';

//    return '<form action="anyy" Method="post">
//     <input type="submit" value="anyy">
//     <input type="hidden" Name="_method" value="delete">
//     '.csrf_field().'
//     </form>';

// });
Route::get('ma',function(){
    // return 'welcome to laravel' ;
    return '<h1> welcome to laravel</h1>' ;
});
Route::post('map',function(){
    return 'post welcome ';

});
Route::put('mapp',function(){
    return 'put welcome' ;

});
Route::delete('del', function () {
    return  '<h1>delete welcome</h1>';

});Route::patch('pat', function () {
    return 'patch welcome';

});
Route::any('anyy', function () {
    return  '<h1>anyy welcome</h1> ';

});
Route::get('optt',function(){
    return '<form action="opt" method="post">
     <input type="submit" name="po" >
    '.csrf_field().'
    <input type="hidden" name="_method" value="options" >
        </form>'  ;
});
Route::options('opt',function(){
    return '<h1>welcome to options</h1>';
});


Route::get('match',function(){
    return '<form action="mat" method="post">
     <input type="submit" name="po" >
    '.csrf_field().'
     <input type="hidden" name="_method" value="options" >
       <input type="hidden" name="_method" value="put" >
         <input type="hidden" name="_method" value="delete" >
        </form>'  ;
});
Route::match(['get','post','options','put','delete'],'mat',function(){
return '<h1>welcome to Match </h1>' ;

});

// * 11
// Route::prefix('product')->group(function(){
//     Route::get('create',fn()=>'<h1>create prduct</h1>');
//     Route::get('edit',fn()=>'edit product');
// });
// ? طربقة تانية لل  group
Route::group(['prefix'=>'product'],function(){
    Route::get('create',fn()=>'<h1>create prduct</h1>');
    Route::get('edit',fn()=>'edit product');
});
// ?  product/cretae , /edit   بدل ما نكتب كل مرة قبل ال
// Route::get('product/create',fn()=>'<h1>create prduct</h1>');
// Route::get('product/edit',fn()=>'edit product');

// ? مشان اذا تم طلب اي راوت مو موجود رح يتم تحويله الي راوت اخر يرجع صفحةاواي شيء
// Route::fallback(function(){
//     return redirect('/');
// ? return redirect('/'); يعني انه استخدمناها كميثود redirect هي ال
// });
//?  مشان:: يعني صرنا جواته انه استخدمناه ككلاس وليس كميثود redirect اول الشي ضمنا كلاس ال
Route::fallback(fn()=>Redirect::to('/'));
//?  مشان:: يعني صرنا جواته انه استخدمناه ككلاس وليس كميثود view اول الشي ضمنا كلاس ال
// Route::get('/',function(){
//     return view::make('welcome');
// });

// ? return view('welcome'); يعني انه استخدمناها كميثود view هي ال
// Route::get('/', function () {
//     return view('welcome');
// });
// ? شكل مختصر لل view مع ال Route
// Route::view('/','welcome');
// ? الشكل المختصر للكود
Route::get('/',fn()=>view('welcome'));


