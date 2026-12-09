<?php

return [
    'title' => 'Visitor Analytics',
    'range_label' => 'Range',
    'days' => 'days',
    'public_only' => 'Public pages only',
    'preset_days' => ':count days',
    'from' => 'From',
    'to' => 'To',
    'apply' => 'Apply',

    // Readout
    'measured' => 'The period, measured',
    'measured_hint' => 'Compared with the :count days immediately before it.',
    'visitors' => 'Visitors',
    'views' => 'Page views',
    'views_word' => 'views',
    'sessions' => 'Sessions',
    'bounce' => 'Left on the first page',
    'bounce_note' => ':bounces of :sessions sessions',
    'no_change' => 'no change',
    'new' => 'new',
    'views_per_day' => 'Page views per day',
    'busiest' => 'Busiest',
    'quiet_days' => 'days with nothing',
    'a_day' => 'a day',
    'peak_views' => ':count views',

    // Empty
    'empty_title' => 'No page views in this range',
    'empty_body' => 'The beacon records a view when a public page loads, and the nightly rollup turns those into days. Widen the range, or check that analytics is switched on.',
    'empty_but_work' => 'Requests and bookings are still counted below, because they are read from their own tables rather than from the beacon.',

    // Outcome
    'outcome' => 'What it turned into',
    'outcome_hint' => 'Quote requests and bookings created in this range. Both are read from the tables that own them, so they cannot drift from the pipeline.',
    'quotes' => 'Quote requests',
    'bookings' => 'Bookings',
    'per_hundred' => 'Per 100 views',
    'per_hundred_note' => 'quotes and bookings',
    'outcome_days' => 'Days that produced one',
    'date' => 'Date',
    'no_outcome' => 'No quote request or booking was created in this range.',

    // Pages
    'pages' => 'What they read',
    'pages_hint' => 'Views, the share of the period they account for, and how often the page was the only one a session saw.',
    'no_pages' => 'No page was recorded in this range.',
    'left_here' => 'left here',
    'visitors_word' => 'visitors',

    // Channels
    'sources' => 'Where they came from',
    'sources_hint' => 'Classified from the referrer and campaign tags when the view was recorded.',
    'no_sources' => 'No channel was recorded in this range.',

    // Devices
    'devices' => 'What they read it on',
    'devices_hint' => 'Device category, as reported by the browser.',
    'no_devices' => 'No device was recorded in this range.',

    // Colophon
    'measured_at' => 'Read at',
    'sources_line' => 'Counted from :sources.',
    'source_daily' => 'daily analytics rollups',
    'source_quotes' => 'quote requests',
    'source_bookings' => 'bookings',
    'not_cached' => 'Nothing on this page is cached. Every figure was counted for this visit.',
];
