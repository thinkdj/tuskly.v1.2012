<?php
/**
 * User: dj * Date: 7/20/14 * Time: 1:58 PM
 */

class Todo extends Eloquent {

    protected $table = 'todos';

    public function project()
    {
        return $this->belongsTo('Project'); /* model name */
    }





}