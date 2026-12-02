<?php

$inputFile = 'products.csv';
$outputFile = 'products_modified.csv';

if (($handle = fopen($inputFile, 'r')) !== false) {
    $header = fgetcsv($handle);
    
    $newHeader = [
        'Name',
        'SKU',
        'category',
        'description',
        'price',
        'stock',
        'status',
        'product_type',
        'attribute:Sub-Category',
        'attribute:MOQ',
        'attribute:Unit',
        'attribute:Dosage Form',
        'attribute:Serving Size',
        'attribute:Servings Per Container',
        'attribute:Key Ingredients',
        'attribute:Applicable People',
        'attribute:Certifications',
        'attribute:Supplier',
        'attribute:Supplier Location',
        'attribute:Lead Time',
        'attribute:Customization',
        'attribute:Shelf Life',
        'attribute:Storage',
        'attribute:Tags',
        'attribute:Source URL',
        'image'
    ];

    $outputHandle = fopen($outputFile, 'w');
    fputcsv($outputHandle, $newHeader);

    while (($row = fgetcsv($handle)) !== false) {
        if (count($row) < 23) continue;

        // Extracting values from the original CSV (1-indexed based on my previous view_file)
        // Col 1: ID (Index 0)
        // Col 2: Name (Index 1)
        // Col 3: SKU (Index 2)
        // Col 4: Category (Index 3)
        // Col 5: Sub-Category (Index 4)
        // Col 6: Description (Index 5)
        // Col 7: Price (Index 6)
        // Col 8: MOQ (Index 7)
        // ...
        
        $newRow = [
            $row[1], // Name
            $row[2], // SKU
            $row[3], // category
            $row[5], // description
            $row[6], // price
            100,     // stock (defaulting to 100)
            'active',// status
            'simple',// product_type
            $row[4], // attribute:Sub-Category
            $row[7], // attribute:MOQ
            $row[8], // attribute:Unit
            $row[9], // attribute:Dosage Form
            $row[10],// attribute:Serving Size
            $row[11],// attribute:Servings Per Container
            $row[12],// attribute:Key Ingredients
            $row[13],// attribute:Applicable People
            $row[14],// attribute:Certifications
            $row[15],// attribute:Supplier
            $row[16],// attribute:Supplier Location
            $row[17],// attribute:Lead Time
            $row[18],// attribute:Customization
            $row[19],// attribute:Shelf Life
            $row[20],// attribute:Storage
            $row[21],// attribute:Tags
            $row[22],// attribute:Source URL
            ''       // image
        ];
        fputcsv($outputHandle, $newRow);
    }

    fclose($handle);
    fclose($outputHandle);
    echo "Modified CSV created: $outputFile\n";
} else {
    echo "Could not open $inputFile\n";
}
