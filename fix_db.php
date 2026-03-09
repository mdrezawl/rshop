<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$page = \App\Models\Page::where('slug', 'help-center')->first();
$content = $page->content;

// Fix the search bar
$old_search = '<div class="input-group input-group-lg shadow-lg rounded-pill overflow-hidden flex-nowrap">
        <span class="input-group-text bg-white border-0 ps-4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
        </span>
        <input type="text" class="form-control border-0 py-3" placeholder="Search for answers...">
        <button class="btn btn-dark px-4" style="background-color: #212529; color: white; border-radius: 0 50rem 50rem 0;" type="button">Search</button>
    </div>';
    
// Actually I'll use regex to make sure it matches securely
$content = preg_replace('/<div class="input-group input-group-lg shadow-lg rounded-pill overflow-hidden(.*?)<\/div>/s', 
    '<div class="input-group input-group-lg shadow-lg rounded-pill overflow-hidden flex-nowrap w-100">
        <span class="input-group-text bg-white border-0 ps-3 ps-md-4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
        </span>
        <input type="text" class="form-control border-0 py-3 px-2" placeholder="Search answers...">
        <button class="btn btn-dark px-3 px-md-4" style="background-color: #212529; color: white;" type="button">Search</button>
    </div>', 
    $content);

// Also let's fix the action links wrap issues since they already have flex-sm-row
$page->content = $content;
$page->save();
echo "Fixed DB";
