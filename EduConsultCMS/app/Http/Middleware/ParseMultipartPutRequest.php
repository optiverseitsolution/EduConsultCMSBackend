<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class ParseMultipartPutRequest
{
    public function handle(Request $request, Closure $next)
    {
        // Only run for PUT multipart requests
        if (
            $request->isMethod('PUT') &&
            str_contains($request->header('Content-Type'), 'multipart/form-data')
        ) {

            $raw = file_get_contents('php://input');

            if (!$raw) {
                return $next($request);
            }

            // Detect boundary
            preg_match('/boundary=(.*)$/', $request->header('Content-Type'), $matches);

            if (!isset($matches[1])) {
                return $next($request);
            }

            $boundary = '--' . $matches[1];

            $blocks = explode($boundary, $raw);

            $data = [];
            $files = [];

            foreach ($blocks as $block) {

                if (empty(trim($block)) || $block == "--\r\n") {
                    continue;
                }

                // Separate headers and body
                $parts = explode("\r\n\r\n", $block, 2);

                if (count($parts) < 2) {
                    continue;
                }

                $rawHeaders = $parts[0];
                $body = rtrim($parts[1], "\r\n");

                // FIELD NAME
                if (!preg_match('/name="([^"]+)"/', $rawHeaders, $nameMatch)) {
                    continue;
                }

                $name = $nameMatch[1];

                // FILE UPLOAD
                if (preg_match('/filename="([^"]*)"/', $rawHeaders, $fileMatch)) {

                    $filename = $fileMatch[1];

                    if ($filename === '') {
                        continue;
                    }

                    preg_match('/Content-Type:\s([^\s]+)/', $rawHeaders, $typeMatch);
                    $mime = $typeMatch[1] ?? 'application/octet-stream';

                    $tmpPath = tempnam(sys_get_temp_dir(), 'putfile');

                    file_put_contents($tmpPath, $body);

                    $files[$name] = new UploadedFile(
                        $tmpPath,
                        $filename,
                        $mime,
                        null,
                        true
                    );

                } else {
                    // NORMAL INPUT FIELD
                    $data[$name] = $body;
                }
            }

            // Inject into Laravel request
            $request->merge($data);
            $request->files->add($files);
        }

        return $next($request);
    }
}
