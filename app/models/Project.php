<?php
use Baum\Node;

/**
* Project
*/
class Project extends Eloquent {

  //protected $table = 'projects';

    public function todo()
    {
        return $this->hasMany('Todo'); /* model name */
    }

}


