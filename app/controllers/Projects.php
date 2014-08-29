<?php

class Projects extends BaseController {

	public function index()
	{

        if (!Auth::check())
        {
          Redirect::to('/')->with('message',"you need to be logged in");
        }
        else echo Auth::user()->email.Auth::user()->firstname;


		$myProjects = Project::whereUser_id(Auth::user()->id)->get();
		foreach($myProjects as $project) {
			echo $project->abbr."<br>";
		}

		return View::make('projects');
	}



}