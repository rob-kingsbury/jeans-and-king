<?php
// Copy to config.php and fill in. config.php is gitignored.

return [
    // Path to the Google service account JSON key file.
    // Download from Google Cloud Console → IAM & Admin → Service Accounts → Keys.
    'service_account_path' => __DIR__ . '/lib/service-account.json',

    // The ID of the private Google Sheet (the long string in the sheet URL).
    // Share the sheet with the service account email (Viewer is enough).
    'sheet_id' => 'YOUR_SHEET_ID_HERE',

    // Sheet tab + range. First row must be the header row.
    // Expected columns (case-insensitive, any order):
    //   date (YYYY-MM-DD), venue, loc, doors, age, cover, note, tickets_url, map_url
    'sheet_range' => 'Tour!A1:I',

    // Where to write the cached JSON the front-end reads.
    'output_path' => __DIR__ . '/data/tour-dates.json',

    // Whether to include past shows in the output (default: drop them).
    'include_past' => false,
];
