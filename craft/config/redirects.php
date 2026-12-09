<?php
/**
 * Redirection Rules
 *
 * Rules returned in this array are evaluated only after Craft would ordinarily
 * throw a 404 exception. They can be key-value pairs representing “from”
 * and “to” URIs…
 *
 * ```php
 * return [
 *     'old/path' => 'new/path',
 * ];
 * ```
 *
 * …or a nested array with `from`, `to`, `caseSensitive`, and `statusCode` keys:
 *
 * ```php
 * return [
 *     [
 *         'from' => 'Helpdesk.aspx',
 *         'to' => 'account/tickets',
 *         'caseSensitive' => true,
 *         'statusCode' => 301,
 *     ],
 * ];
 * ```
 *
 * Read all about Craft’s redirection behavior and capabilities, here:
 * @link https://craftcms.com/docs/5.x/system/routing.html#redirection
 */

return [
    // Addresses from before the hospital / outpatient split
    'specialitati-medicale' => 'spital',
    'internare-si-externare' => 'tipuri-de-prezentare',
    'echipa-de-management' => 'conducere',
    'ambulatoriu/psihologie' => 'service/psihologie',
    'service/stomatologie' => 'ambulatoriu/stomatologie',
    'service/orl' => 'ambulatoriu/orl',
    // Outpatient cabinets that are not operational (Dec 2026)
    'ambulatoriu/boli-infectioase' => 'ambulatoriu',
    'ambulatoriu/dermatovenerologie' => 'ambulatoriu',
    'ambulatoriu/nefrologie' => 'ambulatoriu',
    'ambulatoriu/neurologie-psihiatrie' => 'ambulatoriu',
    'ambulatoriu/oncologie' => 'ambulatoriu',
    'ambulatoriu/pneumologie' => 'ambulatoriu',
    'ambulatoriu/urologie' => 'ambulatoriu',
    // Doctors no longer on the sections' lists (hospital forms, Dec 2026)
    'team/lungana-mihai-florin' => 'team',
    'team/runcanu-nicolae' => 'team',
    'team/popescu-cristian' => 'team',
    'team/popescu-maria' => 'team',
    'team/munteanu-andreea' => 'team',
    'team/sava-isabella-laurentia' => 'team',
    // Merged: Dr. Dincă Ruxandra and Dr. Dincă Cornelia are one doctor
    'team/dinca-cornelia' => 'team/dinca-ruxandra-cornelia',
    'team/dinca-ruxandra' => 'team/dinca-ruxandra-cornelia',
];
