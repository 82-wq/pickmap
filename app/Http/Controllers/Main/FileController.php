<?php

namespace App\Http\Controllers\Main;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class FileController extends Controller
{
	public function FileUrl(Request $request)
	{
		return 1;
		$query  = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
		$url    = $_SERVER['REQUEST_URI'];
		$path   = str_replace($query, '', $url);
		$exists = Storage::exists($path);
		if ($exists) {
			$attachment = Storage::get($path);
			$type       = Storage::mimeType($path);
			if (in_array($type, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
				$image = Image::make($attachment);
				$logo  = Image::make(Storage::get('/uploads/Logo.png'));
				if (!empty($request->width) && !empty($request->height)) {
					$height = $request->height;
					$width = $request->width;
					$image->fit($request->width, $request->height);
				}else{
					$height = Image::make($image)->height();
					$width = Image::make($image)->width();
				}
				if (!empty($request->watermark)) {
					$logo = Image::make($logo)->resize(($width / 10), ($height / 10));
					$image->insert($logo, 'right-bottom', 5, 5);
				}
				$response = Response::make($image->encode($type, 75));
			}
			else {
				$response = Response::make($attachment, 200);
			}
			$response->header("Content-Type", $type);
			$response->header('Cache-Control', 'public, max-age=43200');
			$response->header('Expires', date('D, d M Y H:i:s ', time() + 43200) . 'GMT');
			return $response;
		}
		else {
			abort(404);
		}
	}
}
