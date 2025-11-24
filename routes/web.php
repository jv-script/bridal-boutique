<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('layout_light');
});
Route::view('layout-light', 'starter_kit.color_version.layout_light')->name('layout_light');
Route::view('layout-dark', 'starter_kit.color_version.layout_dark')->name('layout_dark');

// starter kit->page layout
Route::view('box-layout', 'starter_kit.page_layout.box_layout')->name('box_layout');
Route::view('rtl-layout', 'starter_kit.page_layout.rtl_layout')->name('rtl_layout');

// starter kit->hide-menu-on-scroll
Route::view('hide-on-scroll', 'starter_kit.hide_on_scroll')->name('hide_on_scroll');

// starter kit->footer
Route::view('footer-light', 'starter_kit.footers.footer_light')->name('footer_light');
Route::view('footer-dark', 'starter_kit.footers.footer_dark')->name('footer_dark');
Route::view('footer-fixed', 'starter_kit.footers.footer_fixed')->name('footer_fixed');
