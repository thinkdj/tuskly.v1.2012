<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Lrv </title>
<link rel="stylesheet" href="/packages/bootstrap/css/bootstrap.min.css"/>
<link rel="stylesheet" href="/css/style.css"/>
    <script type="text/javascript" src='/js/angular.min.js'></script>
    <script type="text/javascript" src='/js/app.js'></script>
</head>

<body ng-app='tusklyApp' ng-controller='MainController'>

<div class="container">

    @{{understand}}

    <div class="message">
    @if(Session::has('message'))
    <p class="alert">{{ Session::get('message') }}</p>
    @endif
    </div>

    <input type='text' ng-model='inputValue' />
    @{{inputValue}}


    <select ng-model='selectedPerson' ng-options='obj.name for obj in people'></select>
    <select ng-model='selectedGenre'>
        <option ng-repeat='label in people[selectedPerson.id].music'>@{{label}}</option>
    </select>
