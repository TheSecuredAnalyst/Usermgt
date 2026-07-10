<?php

return [
    'office_emails' => array_filter(array_map('trim', explode(',', env('FOTA_OFFICE_EMAILS', '')))),
];
