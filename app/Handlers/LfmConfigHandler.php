<?php

namespace App\Handlers;

use Illuminate\Support\Facades\Storage;

class LfmConfigHandler extends \UniSharp\LaravelFilemanager\Handlers\ConfigHandler
{
    public function userField()
    {
        if (request()->has('apply_id') && !empty(request()->get('apply_id'))) {
            $basePath = '/filemanager/apply/' . request()->get('apply_id');
            if(!Storage::disk('FileManager')->exists($basePath.'/Application&EOI')) {
                Storage::disk('FileManager')->makeDirectory($basePath.'/Application&EOI');
            }
            if(!Storage::disk('FileManager')->exists($basePath.'/Correspondence')) {
                Storage::disk('FileManager')->makeDirectory($basePath.'/Correspondence');
            }
            if(!Storage::disk('FileManager')->exists($basePath.'/Forms')) {
                Storage::disk('FileManager')->makeDirectory($basePath.'/Forms');
            }
            if(!Storage::disk('FileManager')->exists($basePath.'/Business-Plan')) {
                Storage::disk('FileManager')->makeDirectory($basePath.'/Business-Plan');
            }
            return 'apply/' . request()->get('apply_id');
        }
        else {
            return '';
        }
    }
}
