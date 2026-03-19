<?php
require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__FILE__, 2));
$dotenv->load();

/**
 * Export all data for all scales that the API key has access to
 */

// CONFIGURATION VARIABLES

$apiKey = $_ENV['API_KEY'];
$timeStart = time() - 24 * 60 * 60; // now minus 24 hours
$timeEnd = time();                  // now
$timeResolution = 'hourly';         // possible values: minutely, hourly, daily, weekly, monthly
$format = 'json';                    // possible values: csv, json

// HELPER METHODS

function listScales(): array
{
    global $apiKey;

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, 'https://app.wolf-waagen.de/api/v1/user/scale');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $apiKey,
        'Accept: application/json',
    ));
    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);

    printf("Found " . count($data['scales']) . " scales\n");

    return $data['scales'];
}

function downloadScaleData($scale): void
{
    global $apiKey;
    global $timeStart;
    global $timeEnd;
    global $timeResolution;
    global $format;

    if (!$scale['serial_number']) {
        // this should not happen
        printf("Skipping scale without serial number.\n");
        return;
    }
    printf("Downloading scale " . $scale['serial_number'] . "\n");

    $curl = curl_init();
    $file = fopen(dirname(__DIR__) . '/export/scale_' . $scale['serial_number'] . '.' . $format, 'w');

    curl_setopt($curl, CURLOPT_URL, 'https://app.wolf-waagen.de/api/v1/user/scale/export');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, false);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $apiKey,
        'Accept: ' . $format == 'csv' ? 'text/csv' : 'application/json',
    ));
    curl_setopt($curl, CURLOPT_FILE, $file);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query(array(
            'scale' => $scale['scale_id'],
            'time_start' => $timeStart,
            'time_end' => $timeEnd,
            'time_resolution' => $timeResolution,
            'format' => $format
        )
    ));

    curl_exec($curl);
    curl_close($curl);
    fclose($file);
}

// ACTUAL LOGIC

$scales = listScales();

foreach($scales as $scale) {
    downloadScaleData($scale);
}
