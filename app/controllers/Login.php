<?php


class Login extends BaseController {


    public static $rule_regn = array(
        'email'=>'required|email|unique:users',
        'password'=>'required|min:4'
    );
    public static $rule_login = array(
        'email'    => 'required|email',
        'password' => 'required|min:4'
    );


    public function __construct(User $user)
    {
        //$this->user = $user;
    }

    public function showLogin()
    {
        if(Auth::check()) return Redirect::intended('/')->with('message', Lang::get('messages.alreadyLoggedIn'));
        return View::make('login');
    }

    public function showRegister()
    {
        return View::make('register');
    }


    public function doSocialLogin($action="") {

        /* Bypass try catch if auth process */
        if ($action == "auth") { /* || isset($_REQUEST['hauth_start']) || isset($_REQUEST['hauth_done']) */
            echo $action." --- in auth";
            die("die");

            try {
                Hybrid_Endpoint::process();
            }
            catch (Exception $e) {
                return Redirect::route('login.main')->with('message', 'Some exception shit, man!');
            }
        }

        try {
            $action = strtolower($action);
            $socialAuth = new Hybrid_Auth(app_path() . '/config/hybridauth.php');
            $provider = $socialAuth->authenticate($action);
            $userProfile = $provider->getUserProfile();
            /* Custom Additions */
            $userProfile->provider = $provider->id;
            isset($provider->adapter->user->timestamp)?$userProfile->timestamp=$provider->adapter->user->timestamp:$userProfile->timestamp=time();
        }
        catch(Exception $e) {
            $message = $e->getMessage();
            if("No provider ID specified."==$message) $message=Lang::get('messages.invalidLoginAttempt');
            return Redirect::to('/')->with('message', $message);
        }

        /*
         echo "Connected with: <b>{$provider->id}</b>"." As: <b>{$userProfile->displayName}</b><br />";
         echo "<pre>" . print_r( $userProfile, true ) . "</pre><br />";
         */


        if(null==$userProfile->email OR ""==$userProfile->email) {
        /* Providers with no eMail - Twitter etc */

            return  Redirect::route('login.checkpoint')->with(array('userProfile'=>$userProfile));

        }
        else {
        /*  Email ID has been returned by HybridAuth */

            /* Find if user with email ID exists in system */
            $user = User::where('email',$userProfile->email)->first();
            if ($user)
            {
                Auth::login($user);
                return Redirect::intended('/')->with('message', 'Logged in via social!');
            }
            else
            {
                return Redirect::to('login')->with('message', 'email ID not registered');
            }


        }

    }

    public function showCheckpoint() {
        $userProfile = Session::get('userProfile');
        if(!$userProfile) return Redirect::to('/')->with('message',Lang::get('messages.invalidLoginAttempt'));
        return View::make('login_social_checkpoint')->with('userProfile',$userProfile);
    }

    public function postCheckpoint() {
        echo Input::get('email');
    }


    public function afterSocialLogin(stdClass $social) {
        return 1;
    }


    public function doLogin()
    {

        $validator = Validator::make(Input::all(), Login::$rule_login);
        if ($validator->fails())
        {
            return Redirect::to('login')->withErrors($validator)->withInput(Input::except('password'));
        }
        else {

            $userData = array(
                'email' 	=> Input::get('email'),
                'password' 	=> Input::get('password'),
            );

            $rememberMe = Input::get('remember_me')?true:false;

            if (Auth::attempt($userData,$rememberMe))
            {
                return Redirect::intended('/')->with('message', Lang::get('messages.loggedIn'));
            }
            else
            {
                return Redirect::to('login')->withInput(Input::except('password'))->with('message', Lang::get('messages.invalidLoginAttempt') );
            }
        }
    }


    public function doRegister () {

        $validator = Validator::make(Input::all(), Login::$rule_regn);

        if ($validator->passes()) {

            $user = new User;
            $user->email = Input::get('email');
            $user->password = Hash::make(Input::get('password'));
            $user->save();

            /* Send Welcome email */
            Mail::send('emails.auth.welcome', array('firstname'=>'Soman'),
                function($message){
                $message->to('thinkdj@users.noreply.github.com', 'Tamachan')->subject('Welcome to the Laravel 4!!');
            });
            /* */

            Auth::login($user);

            return Redirect::to('/')->with('message', 'Thanks for registering!');
        }
        else
        {
            return Redirect::to('register')->withErrors($validator)->withInput(Input::except('password'));
        }

    }

    public function doLogout() {
        Auth::logout();
        $socialAuth = new Hybrid_Auth(app_path() . '/config/hybridauth.php');
        $socialAuth->logoutAllProviders();
        return Redirect::route('home');
    }

}