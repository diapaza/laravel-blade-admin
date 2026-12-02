<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::view('/', 'pages.dashboard')->name('dashboard');

// Core Pages
Route::view('/calendar', 'pages.calendar')->name('calendar');
Route::view('/profile', 'pages.profile')->name('profile');
Route::view('/configuration', 'pages.configuration')->name('configuration');

// Forms
Route::view('/form-elements', 'pages.forms.elements')->name('forms.elements');
Route::view('/form-stepper', 'pages.forms.stepper')->name('forms.stepper');

// Tables
Route::view('/basic-tables', 'pages.tables.basic')->name('tables.basic');
Route::view('/data-tables', 'pages.tables.data')->name('tables.data');

// Charts
Route::view('/line-chart', 'pages.charts.line')->name('charts.line');
Route::view('/bar-chart', 'pages.charts.bar')->name('charts.bar');

// UI Elements
Route::view('/alerts', 'pages.ui.alerts')->name('ui.alerts');
Route::view('/avatars', 'pages.ui.avatars')->name('ui.avatars');
Route::view('/badge', 'pages.ui.badges')->name('ui.badges');
Route::view('/buttons', 'pages.ui.buttons')->name('ui.buttons');
Route::view('/images', 'pages.ui.images')->name('ui.images');
Route::view('/videos', 'pages.ui.videos')->name('ui.videos');
Route::view('/modal', 'pages.ui.modal')->name('ui.modal');
Route::view('/dialogs', 'pages.ui.dialogs')->name('ui.dialogs');
Route::view('/toasts', 'pages.ui.toasts')->name('ui.toasts');
Route::view('/progress', 'pages.ui.progress')->name('ui.progress');
Route::view('/meter-group', 'pages.ui.meter-group')->name('ui.meter');
Route::view('/tabs', 'pages.ui.tabs')->name('ui.tabs');
Route::view('/accordion', 'pages.ui.accordion')->name('ui.accordion');
Route::view('/drawer', 'pages.ui.drawer')->name('ui.drawer');
Route::view('/tooltips-popovers', 'pages.ui.overlays')->name('ui.overlays');
Route::view('/context-menu', 'pages.ui.context-menu')->name('ui.contextmenu');
Route::view('/navigation-utilities', 'pages.ui.navigation')->name('ui.navigation');
Route::view('/timeline', 'pages.ui.timeline')->name('ui.timeline');
Route::view('/tree', 'pages.ui.tree')->name('ui.tree');
Route::view('/tree-table', 'pages.ui.tree-table')->name('ui.treetable');
Route::view('/pick-list', 'pages.ui.picklist')->name('ui.picklist');
Route::view('/kanban', 'pages.ui.kanban')->name('ui.kanban');
Route::view('/interactive-map', 'pages.ui.map')->name('ui.map');
Route::view('/pdf-viewer', 'pages.ui.pdf')->name('ui.pdf');

// Pages & Auth
Route::view('/blank', 'pages.blank')->name('pages.blank');
Route::view('/error-404', 'pages.error-404')->name('pages.error404');
Route::view('/signin', 'pages.auth.signin')->name('auth.signin');
Route::view('/signup', 'pages.auth.signup')->name('auth.signup');
