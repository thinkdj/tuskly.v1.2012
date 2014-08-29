<?php

class HomeController extends BaseController {

	/*
	|--------------------------------------------------------------------------
	| Default Home Controller
	|--------------------------------------------------------------------------
	|
	| You may wish to use controllers instead of, or in addition to, Closure
	| based routes. That's great! Here is an example controller method to
	| get you started. To route to this controller, just add the route:
	|
	|	Route::get('/', 'HomeController@showWelcome');
	|
	*/

	public function showWelcome()
	{

        if (!Auth::check())
        {
          echo "guest";
        }
        else echo Auth::user()->email.Auth::user()->firstname;

        //$root = Project::create(['name' => 'Root category']);
        //$tree = Project::where('id', '>', '0')->getDescendantsAndSelf()->toHierarchy();
        /*$node = Project::where('proj_id', '=', '1')->first();

        foreach($node->getDescendantsAndSelf() as $descendant) {
            echo "<br><br>";
            print_r($descendant);
        }
*/




        if(0 && !Schema::hasTable('users')):

        Schema::create('users', function($table)
        {
            $table->increments('id');
            $table->string('username', 20);
            $table->string('email', 100)->unique();
            $table->string('password', 64);
            $table->boolean('verified');
            $table->boolean('active');
            $table->string('token', 32);
            $table->string('salt', 32);
            $table->string('firstname', 20);
            $table->string('lastname', 20);
            $table->timestamps();
            $table->string('timezone',32);
        });

        endif;

		return View::make('hello');
	}

}