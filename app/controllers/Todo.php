<?php

class Todo extends BaseController {

	public function index()
	{

        if (!Auth::check())
        {
          echo "guest";
        }
        else echo Auth::user()->email.Auth::user()->firstname;


		/* * /
		$root = Project::where('user_id', '=', '2')->first();
		$tree = $root->descendantsAndSelf()->get();

		foreach($tree as $item) {
			print_r($item);

		}


		/*$root = Project::create(['name' => 'Some Project I make']);* /

        $node = Project::where('user_id', '=', '1')->first();
		if($node):
        foreach($node->getDescendantsAndSelf() as $descendant) {
            echo "{$descendant->name}";
        }
		endif;

        /* * /
        $tree = Project::where('proj_id', '=', '1')->first()->getDescendantsAndSelf()->toHierarchy();
        print_r($tree);
		/* * /


        $categories = [
            ['id' => 1, 'name' => 'TV & Home Theather'],
            ['id' => 2, 'name' => 'Tablets & E-Readers'],
            ['id' => 3, 'user_id' =>2, 'name' => 'Computers', 'children' => [
                ['id' => 4, 'name' => 'Laptops', 'children' => [
                    ['id' => 5, 'name' => 'PC Laptops'],
                    ['id' => 6, 'name' => 'Macbooks (Air/Pro)']
                ]],
                ['id' => 7, 'name' => 'Desktops'],
                ['id' => 8, 'name' => 'Monitors']
            ]],
            ['id' => 9, 'name' => 'Cell Phones']
        ];

        Project::buildTree($categories);
        /* */



		return View::make('todo');
	}



}