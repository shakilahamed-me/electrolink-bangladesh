<?php

namespace App\Traits;

use Exception;
use App\Models\SystemLog;
use App\Models\Description;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use App\Models\SystemErrorLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
// use Image;
use Stevebauman\Location\Facades\Location;
use App\Repositories\DescriptionRepository;
use hisorange\BrowserDetect\Parser as Browser;;


trait SystemTrait
{

    /**
     * @param Request $request
     * @return $this|false|string
     */


    public function successResponse($message, $url, $data)
    {

        return [
            'message' => $message,
            'redirectUrl' => $url,
            'data' => $data,
            'status' => true,
        ];
    }
    public function warningResponse($message, $url, $data)
    {

        return [
            'warningMessage' => $message,
            'redirectUrl' => $url,
            'data' => $data,
            'status' => false,
        ];
    }
    public function errorResponse($message, $url, $data)
    {

        return [
            'errorMessage' => $message,
            'redirectUrl' => $url,
            'data' => $data,
            'status' => false,
        ];
    }

    public function storeAdminWorkLog($dataId, $referenceTable, $note)
    {

        $data = [
            'data_id' => $dataId,
            'user_id' => auth('admin')->user()->id,
            'user_type' => 'Admin',
            'reference_table' => $referenceTable,
            'note' => $note,
            'created_at' => currentTimeStamp(),
        ];

        SystemLog::create($data);
    }
    public function storeSystemError($namespace, $controller, $function, $log)
    {

        $data = [
            'namespace' => $namespace,
            'controller' => $controller,
            'function' => $function,
            'log' => $log,
            'created_at' => currentTimeStamp(),
        ];

        SystemErrorLog::create($data);
    }

    public function pdfUpload($pdf, $folder)
    {
        $extension = strtolower($pdf->extension() ?: $pdf->getClientOriginalExtension());
        $baseName = Str::slug(pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $fileName = $baseName . '-' . uniqid() . '.' . $extension;

        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }
        $pdf->storeAs($folder, $fileName, 'public');

        return $folder . '/' . $fileName;
    }


    private function convertToWebp($image, $folder)
    {
        $imageName = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.webp';
        
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $destinationPath = Storage::disk('public')->path($folder . '/' . $imageName);
        $extension = strtolower($image->getClientOriginalExtension());
        $sourcePath = $image->getRealPath();
        
        $img = null;
        if (in_array($extension, ['jpg', 'jpeg'])) {
            $img = @imagecreatefromjpeg($sourcePath);
        } elseif ($extension == 'png') {
            $img = @imagecreatefrompng($sourcePath);
            if ($img) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
            }
        } elseif ($extension == 'gif') {
            $img = @imagecreatefromgif($sourcePath);
            if ($img) {
                imagepalettetotruecolor($img);
            }
        }

        if ($img) {
            imagewebp($img, $destinationPath, 80);
            imagedestroy($img);
            return $folder . '/' . $imageName;
        }

        // Fallback to original if conversion fails
        $fallbackName = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $extension;
        $image->storeAs($folder, $fallbackName, 'public');
        return $folder . '/' . $fallbackName;
    }

    public function imageUpload($image, $folder)
    {
        return $this->convertToWebp($image, $folder);
    }
    public function deleteImage($folder, $image)
    {
        $image_path = public_path($folder . '/' . $image);
        if (File::exists($image_path)) {
            File::delete($image_path);
        }
    }

    public function __multiImageCreate($images, $folder, $id)
    {
        foreach ($images as $key => $image) {
            $imagePath = $this->convertToWebp($image, $folder);
            ProductImage::create([
                'product_id' => $id,
                'image' => $imagePath
            ]);
        }
        return true;
    }

    public function __multiImageUpload($images, $folder, $id)
    {
        foreach ($images as $key => $image) {
            $imagePath = $this->convertToWebp($image, $folder);
            ProductImage::create([
                'product_id' => $id,
                'image' => $imagePath
            ]);
        }
        return true;
    }

    // Trait File Code Update
    public function fileDelete($filePath)
    {
        if (empty($filePath)) {
            return false;
        }
        if (filter_var($filePath, FILTER_VALIDATE_URL)) {
            $urlPath = parse_url($filePath, PHP_URL_PATH);

            $filePath = ltrim($urlPath, '/');
        }

        if (strpos($filePath, 'public/') === 0) {
            $filePath = substr($filePath, 7);
        }

        $filePath = ltrim(str_replace('\\', '/', $filePath), '/');
        if (str_contains($filePath, '..')) {
            return false;
        }

        $candidatePaths = [
            public_path($filePath),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $filePath)),
        ];

        $allowedBases = array_filter([
            realpath(public_path()),
            realpath(storage_path('app/public')),
        ]);

        foreach ($candidatePaths as $candidate) {
            $realPath = realpath($candidate);
            if ($realPath === false || !is_file($realPath)) {
                continue;
            }
            $isInsideAllowed = false;
            foreach ($allowedBases as $base) {
                if (str_starts_with($realPath, $base . DIRECTORY_SEPARATOR)) {
                    $isInsideAllowed = true;
                    break;
                }
            }
            if (!$isInsideAllowed) {
                continue;
            }
            try {
                File::delete($realPath);
                return true;
            } catch (\Exception $e) {
                \Log::error('Delete Error: ' . $e->getMessage());
                return false;
            }
        }

        return false;
    }

    public function storeDescription($dataId, $referenceTable, $description, $type)
    {
        $index = 0;
        $breakPoint = 0;
        $segment = '';
        $flag = true;

        while ($index < strlen($description)) {
            $segment = $segment . $description[$index];
            $index++;
            $breakPoint++;

            if ($index == strlen($description)) {

                $flag = $this->storeDescriptionSegment($dataId, $referenceTable, $segment, $type);
                break;
            }

            if ($breakPoint == 8000) {
                $flag = $this->storeDescriptionSegment($dataId, $referenceTable, $segment, $type);

                if (!$flag) {
                    break;
                }

                $breakPoint = 0;
                $segment = "";
            }
        }

        return $flag;
    }

    public function storeDescriptionSegment($dataId, $referenceTable, $segment, $type)
    {
        $description = new Description();
        $description->data_id = $dataId;
        $description->reference_table = $referenceTable;
        $description->details_segment = $segment;
        $description->type = $type;
        return $description->save();
    }

    public function deleteDescription($dataId, $referenceTable, $type)
    {
        return Description::where('data_id', $dataId)
            ->where('reference_table', $referenceTable)
            ->where('type', $type)
            ->delete();
    }


    public function mailSend($mailData)
    {
        try {
            Mail::send($mailData['view'], $mailData['data'], function ($message) use ($mailData) {
                $message->to($mailData['mail']);
                $message->subject($mailData['subject']);
            });
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getVisitorInfo($request)
    {

        // Get the user's IP from the request
        $ip = '144.48.110.238';
        // $ip = $request->ip();

        // Get geolocation information based on IP
        $currentUserInfo = Location::get($ip);

        // Create and save a new visitor record
        $data = [
            'user_ip' => $ip,
            'user_agent' => substr(Browser::userAgent(), 0, 255),
            'browser_name' => Browser::browserName(),
            'device_type' => Browser::deviceType(),
            'platform_name' => Browser::platformName(),
            'platform_version' => Browser::platformVersion(),
            'country_name' => $currentUserInfo->countryName,
            'country_code' => $currentUserInfo->countryCode,
            'region_name' => $currentUserInfo->regionName,
            'region_code' => $currentUserInfo->regionCode,
            'zip_code' => $currentUserInfo->zipCode,
            'iso_code' => $currentUserInfo->isoCode,
            'postal_code' => $currentUserInfo->postalCode,
            'latitude' => $currentUserInfo->latitude,
            'longitude' => $currentUserInfo->longitude,
            'metro_code' => $currentUserInfo->metroCode,
            'is_bot' => Browser::isBot(),
            'visited_url' => substr($request->visited_url, 0, 255),
            'status' => 1,
            'created_at' => now(),
        ];

        return $data;
    }
}
