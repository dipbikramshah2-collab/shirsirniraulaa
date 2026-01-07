<?php
header("Content-Type: application/json");

// Your OMDb API key
$apiKey = "4d01ae27";

// Check if search query exists
if (!isset($_GET['search']) || empty($_GET['search'])) {
    echo json_encode(["Error" => "Search parameter missing"]);
    exit;
}

// Get search term
$search = urlencode($_GET['search']);
$url = "https://www.omdbapi.com/?apikey=$apiKey&s=$search";

// Use cURL (works even if file_get_contents fails)
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode(["Error" => curl_error($ch)]);
    exit;
}

curl_close($ch);

// Return OMDb response
echo $response;
?>
