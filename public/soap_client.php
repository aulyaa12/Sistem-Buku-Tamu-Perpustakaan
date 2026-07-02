<?php

try {
    $client = new SoapClient(null, [
        'location' => 'http://localhost/buku_tamu/public/soap_server.php',
        'uri'      => 'http://localhost/soap',
        'trace'    => 1,
        'exceptions' => true
    ]);

    $response = $client->tambahTamu(
        "Ririn",
        "Guru BK",
        "Membaca Buku",
        "2026-01-23",
        "10:00"
    );

    echo "<h3>HASIL RESPONSE</h3>";
    echo $response;

} catch (SoapFault $e) {
    echo "SOAP ERROR: " . $e->getMessage();
}