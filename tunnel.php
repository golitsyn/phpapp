<?php
@file_put_contents('server.txt', print_r($_SERVER,1).file_get_contents('php://input'));

$to = $_SERVER['QUERY_STRING'];
if (isset($to)) {
	$timestamp = $_SERVER['HTTP_X_SIGNATURE_TIMESTAMP'];
	$signature = $_SERVER['HTTP_X_SIGNATURE_ED25519'];
	if (isset($timestamp) && isset($signature)) {
		$method = $_SERVER['REQUEST_METHOD'];
		$content = @file_get_contents('php://input');
		$headers = [
			sprintf('X-Signature-Timestamp: %s', $timestamp),
			sprintf('X-Signature-Ed25519: %s', $signature),
		];
		
		$type = $_SERVER['CONTENT_TYPE'];
		if (isset($type)) {
			$headers[] = sprintf('Content_Type: %s', $type);
		}
		$length = $_SERVER['CONTENT_LENGTH'];
		if (isset($length)) {
			$headers[] = sprintf('Content-Length: %s', $length);
		}
		
		$options = [
			'http' => [
				'user_agent' => 'Mozilla/5.0',
				'header' => $headers,
				'method' => $method,
				'content' => $content,
			],
		];
		$context = stream_context_create($options);
		$response = @file_get_contents($to, false, $context);
		file_put_contents('recv.txt', print_r($http_response_header,1)."[".print_r($response,1)."]");
		
		if ($response !== false) {
			if (count($http_response_header) > 0) {
				foreach ($http_response_header as $header) {
					header($header, true);
				}
				echo($response);
				/*
				$status = array_shift($http_response_header);
				preg_match('~^HTTP.* ([0-9]+) ~i', $status, $matches);
				if (count($matches) > 0) {
					http_response_code(intval($matches[1]));
					if (count($http_response_header) > 0) {
						foreach ($http_response_header as $header) {
							header($header, true);
						}
					}
					echo($response);
				}*/
			}
		}
	}
}
?>
