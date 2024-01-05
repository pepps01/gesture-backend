<?php

use App\Models\AdminActivityLog;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

if (!function_exists('pushFileToStorage')) {
    /**
     * this function helps to upload files into aws s3 bucket
     * @param  string $image
     * @param  string $foldername: the desired folder for which the image is to be stored in the storage
     * @return string the image path or url
     */
    function pushFileToStorage($image, $folder_name)
    {
        $name = Str::random(20);
        $filePath = $folder_name . '/' . $name;
        Storage::disk('public')->put($filePath, file_get_contents($image));
        return $filePath;
    }
}

if (!function_exists('pushFileToS3')) {
    /**
     * this function helps to upload files into aws s3 bucket
     * @param  string $image
     * @param  string $foldername: the desired folder for which the image is to be stored in the s3 bucket
     * @return string the image path or url
     */
    function pushFileToS3($image, $folder_name)
    {
        $name = Str::random(20);
        $filePath = $folder_name . '/' . $name;
        $awsBucket = config('services.aws.bucket');
        $awsDefaultRegion = config('services.aws.default_region');
        $imagePath = 'https://' . ($awsBucket) . '.s3.' . ($awsDefaultRegion) . '.amazonaws.com/' . $filePath;
        Storage::disk('s3')->put($filePath, file_get_contents($image), 'public');
        return $imagePath;
    }
}

if (!function_exists('pushFileStringToStorage')) {
    /**
     * this function helps to upload files into aws s3 bucket
     * @param  string $image
     * @param  string $foldername: the desired folder for which the image is to be stored in the storage
     * @return string the image path or url
     */
    function pushFileStringToStorage($file_string, $folder_name)
    {
        $name = Str::random(20);
        $filePath = $folder_name . '/' . $name;
        Storage::disk('public')->put($filePath, $file_string);
        return $filePath;
    }
}

if (!function_exists('uniqueRandomChar')) {
    /**
     * @param  string table
     * @param  string column
     * @param  int length of string
     * @return string a unique set of random characters
     */
    function uniqueRandomChar($table, $column, $length)
    {
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        // Shuffle the $str_result and returns substring of specified length
        $string = substr(str_shuffle($str_result), 0, $length);

        //check if string already exists in the table
        DB::table($table)->where($column, $string)->first() ? uniqueRandomChar($table, $column, $length) :  $string;

        return $string;
    }
}

if (!function_exists('saveAdminActivityLog')) {
    /**
     * Save admin activity logs
     * @param  string $action
     * @param  string $model
     * @param  string $modelId
     * @return \App\Models\AdminActivityLog
     */
    function saveAdminActivityLog($action, $model, $modelId)
    {
        $userId = auth()->user()->id;

        AdminActivityLog::create([
            'admin_user_id' => $userId,
            'model' => $model,
            'model_id' => $modelId,
            'action' => $action
        ]);
    }
}

if (!function_exists('newNotification')) {
    /**
     * Save admin activity logs
     * @param  string $message
     * @param  string $model_id
     * @param  string $trigger
     * @param  string $status
     * @return \App\Models\Notification
     */
    function newNotification($sender_user_id, $receiver_user_id, $model_id, $model, $title, $message)
    {
        Notification::create([
            'sender_user_id' => $sender_user_id,
            'receiver_user_id' => $receiver_user_id,
            'model' => $model,
            'model_id' => $model_id,
            'title' => $title,
            'message' => $message,
        ]);
    }
}
