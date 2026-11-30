<?php

/*
|--------------------------------------------------------------------------
| LEGAL – Angaben für Impressum und Datenschutzerklärung
|--------------------------------------------------------------------------
| Alle Werte kommen aus der .env (LEGAL_*). Vor dem Go-Live befüllen und
| die Texte rechtlich prüfen lassen.
*/

return [
    'owner_name' => env('LEGAL_OWNER_NAME', '[Name / Firma]'),
    'street' => env('LEGAL_STREET', '[Straße Hausnummer]'),
    'zip_city' => env('LEGAL_ZIP_CITY', '[PLZ Ort]'),
    'country' => env('LEGAL_COUNTRY', 'Deutschland'),
    'email' => env('LEGAL_EMAIL', '[kontakt@example.de]'),
    'phone' => env('LEGAL_PHONE', '[Telefonnummer]'),
    'vat_id' => env('LEGAL_VAT_ID'),
    'responsible_content' => env('LEGAL_RESPONSIBLE_CONTENT', '[Verantwortlich i. S. d. § 18 Abs. 2 MStV]'),
    'hoster' => env('LEGAL_HOSTER', '[Hosting-Anbieter, Anschrift]'),
    'dpo' => env('LEGAL_DPO'),
];
