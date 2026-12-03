<?php

return [

    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK', 'local'),
        'rules' => [
            'required',
            'file',
            'max:102400',
            'mimes:jpg,jpeg,png,webp,gif,ico,pdf,mp3,m4a,wav,ogg,oga,mp4,m4v,webm,mov,avi,mkv,csv,txt,xlsx',
        ],
        'directory' => null,
        'middleware' => 'throttle:20,1',
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

];
