<?php
$page7 = \App\Models\Page::find(7);
$page15 = \App\Models\Page::where('slug', 'help-center-content')->first();

$html = '
<p class="lead mb-4 opacity-75">Search for articles or browse categories below</p>

<div class="search-container mx-auto text-center" style="max-width: 600px; margin-top: 2rem;">
    <div class="input-group input-group-lg shadow-lg rounded-pill overflow-hidden">
        <span class="input-group-text bg-white border-0 ps-4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
        </span>
        <input type="text" class="form-control border-0 py-3" placeholder="Search for answers...">
        <button class="btn btn-dark px-4" style="background-color: #212529; color: white; border-radius: 0 50rem 50rem 0;" type="button">Search</button>
    </div>
</div>

<!-- Quick action links -->
<div class="mt-4 pt-3 d-flex flex-column flex-sm-row justify-content-center gap-3 align-items-center mb-5 pb-5">
    <a href="/track-order" class="btn btn-light rounded-pill px-4 shadow-sm w-100 w-sm-auto" style="color: #2563eb; font-weight: 600; max-width: 280px; background-color: white; border: none; padding: 10px 20px;">
        <i class="fas fa-box me-2"></i> Track My Order
    </a>
    <a href="/help-center/returns" class="btn btn-light rounded-pill px-4 shadow-sm w-100 w-sm-auto" style="color: #2563eb; font-weight: 600; max-width: 280px; background-color: white; border: none; padding: 10px 20px;">
        <i class="fas fa-undo me-2"></i> Return an Item
    </a>
</div>
</div>
</div>

<div class="container mb-5 text-dark">
' . ($page15 ? $page15->content : '') . '
</div>

<div class="bg-light py-5 border-top mt-5 w-100" style="background-color: #f8f9fa;">
    <div class="container text-center py-4 text-dark">
        <h2 class="font-weight-bold mb-3">Still have questions?</h2>
        <p class="text-muted mb-4">If you couldn\'t find the answer you\'re looking for, our support team is here to help.</p>
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 align-items-center">
            <a href="/contact" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm w-100 w-sm-auto" style="max-width: 280px; background-color: #0d6efd; color: white;">Contact Support</a>
            <a href="#" class="btn btn-outline-dark px-5 py-2 rounded-pill w-100 w-sm-auto" style="max-width: 280px; border: 1px solid #212529; color: #212529;">Chat with Us</a>
        </div>
    </div>
</div>
';

$page7->content = $html;
$page7->save();
echo "Migrated successfully";
