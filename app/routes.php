<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the Closure to execute when that URI is requested.
|
*/


/* API Test */
Route::get('/authtest', array('before' => 'auth.basic', function()
{
    return "Ur're logged in, bro";
}));

/* API v1 */
Route::group( array('prefix' => 'api/v1', 'before' => 'auth.basic'), function()
{
    /* Disable cookies for API Calls */
    Config::set('session.driver', 'array');

    Route::resource('url', 'UrlController');

    Route::get('/auth', array('before' => 'auth.basic', function()
    {
        return "Ur're logged in, bro 2";
    }));

});

/* URLS for HTML app */

Route::get('/', array("as" => "home", 'uses' => 'HomeController@showWelcome') );
Route::get('home', array("as" => "home", 'uses' => 'HomeController@showWelcome') );

/* Login, Register and Logout */

Route::get( 'login', array( "as" => "login.main", 'uses' => 'Login@showLogin'));
Route::post('login', array('uses' => 'Login@doLogin'));

Route::get('login/social', array("as" => "login.social.home", 'uses' => 'Login@doSocialLogin'));
Route::get('login/{action}', array("as" => "login.social", 'uses' => 'Login@doSocialLogin'))->where('action', '[A-Za-z]+');

Route::get( 'login/password/remind', array( "as" => 'login.remindPassword', 'uses' => 'RemindersController@getRemind'));
Route::post('login/password/remind', array( 'uses' => 'RemindersController@postRemind'));

Route::get( 'login/password/reset/{token}', array( "as" => 'login.resetPassword', 'uses' => 'RemindersController@getReset'));
Route::post('login/password/reset', array( 'uses' => 'RemindersController@postReset'));

Route::get( 'login/social/checkpoint', array( "as" => 'login.checkpoint', 'uses' => 'Login@showCheckpoint'));
Route::post('login/social/checkpoint', array( 'uses' => 'Login@postCheckpoint'));


Route::get( 'register', array( "as" => "register.main", 'uses' => 'Login@showRegister'));
Route::post('register', array('uses' => 'Login@doRegister'));

Route::get('logout', array( "as" => "logout.main", 'uses' => 'Login@doLogout'));

/* Projects, ToDos */

Route::get('todo', array( "as" => "todo", 'uses' => 'Todo@index'));

Route::get('projects', array( "as" => "projects", 'uses' => 'Projects@index'));


/* Route Model Bindings */
Route::model('todos', 'Todo');
Route::model('projects', 'Project');



/* TESTING */
Route::get('test/orm', function()
{
/*    $projects = Project::all();
    print_r(json_encode($projects));


    echo "<BR>;";*/


    $proj = Project::where('project_id', '=', '1')->first();

    foreach ($proj->todo as $todo)
        echo $todo->item . ' -----<br>';




});
