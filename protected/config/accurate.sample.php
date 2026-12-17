<?php

/**
 * Accurate Online API settings.
 *
 * Copy this file to protected/config/accurate.php and fill in your own values.
 * protected/config/accurate.php is git-ignored so your keys never land in the repository.
 *
 * Two ways to sign in to Accurate are supported (pick one with 'authMode'):
 *
 *  1. 'oauth'    (default) - register an app at https://account.accurate.id/developer,
 *                set its OAuth Callback URL to
 *                    https://<your-server>/index.php?r=accurate/default/callback
 *                then open "Accurate > Connect" in this app once to authorise it.
 *                Tokens are stored in tblsp_accurate_token and refreshed automatically.
 *
 *  2. 'apitoken' - an API Token created in Accurate (Pengaturan > API Token) for
 *                internal use. No browser sign-in needed. Fill apiToken + signatureSecret.
 */
return array(
    'authMode' => 'oauth', // 'oauth' or 'apitoken'

    // ---- OAuth mode -------------------------------------------------------
    'clientId' => '',      // "Client ID" / API Key from the Accurate developer area
    'clientSecret' => '',  // "OAuth Secret" / Client Secret
    // Must match the callback URL registered in the developer area exactly.
    // Leave empty to build it from the current request (index.php?r=accurate/default/callback).
    'redirectUri' => '',
    'scope' => 'journal_voucher_view glaccount_view',

    // ---- API Token mode ---------------------------------------------------
    'apiToken' => '',
    'signatureSecret' => '',
    // Leave empty to look it up through account.accurate.id/api/api-token.do.
    'apiTokenHost' => '',
    // Format of the X-Api-Timestamp header (PHP date() format). Check your API Token guide.
    'apiTimestampFormat' => 'd/m/Y H:i:s',

    // ---- Which Accurate database (company) to read --------------------------
    // The numeric database id. Leave empty and pick it on the "Accurate" page
    // (OAuth mode) - the choice is saved in tblsp_accurate_token.
    'databaseId' => '',

    // ---- Import tuning ------------------------------------------------------
    'pageSize' => 100,           // rows per list.do page
    'maxRequestsPerSecond' => 5, // Accurate allows at most 8 calls per second
    'timeout' => 60,             // seconds per HTTP call
    'verifySsl' => true,
);
