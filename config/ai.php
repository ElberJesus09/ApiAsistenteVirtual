<?php

return [
    'openai' => [
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'api_key' => env('OPENAI_API_KEY'),
        'embedding_large_model' => env('OPENAI_EMBEDDING_LARGE_MODEL', 'text-embedding-3-large'),
        'embedding_small_model' => env('OPENAI_EMBEDDING_SMALL_MODEL', 'text-embedding-3-small'),
        'response_model' => env('OPENAI_RESPONSE_MODEL', 'gpt-5.4-mini'),
    ],

    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
        'documents_table' => env('SUPABASE_DOCUMENTS_TABLE', 'document_chunks'),
        'match_function' => env('SUPABASE_MATCH_FUNCTION', 'match_documents'),
        'ca_bundle' => env('SUPABASE_CA_BUNDLE'),
        'ssl_verify' => env('SUPABASE_SSL_VERIFY', true),
    ],

    'api_token' => env('ADMIN_API_TOKEN'),
];
