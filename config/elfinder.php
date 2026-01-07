<?php



use League\Flysystem\Adapter\Local;
use League\Flysystem\Filesystem;
use League\Flysystem\Adapter\Ftp;

return array(

    /*
    |--------------------------------------------------------------------------
    | Upload dir
    |--------------------------------------------------------------------------
    |
    | The dir where to store the images (relative from public)
    |
    */
    'dir'   => ['files'],

    /*
    |--------------------------------------------------------------------------
    | Filesystem disks (Flysytem)
    |--------------------------------------------------------------------------
    |
    | Define an array of Filesystem disks, which use Flysystem.
    | You can set extra options, example:
    |
    | 'my-disk' => [
    |        'URL' => url('to/disk'),
    |        'alias' => 'Local storage',
    |    ]
    */
    'disks' => [
        'root' => [

            'alias' => 'Local storage',
            'cache' => 'session',
        ],
        'masod' => [
            'driver' => 'FTP',
            'alias'  => 'FTP Berkon',
            'host'   => '136.243.140.227',
            'user'   => 'mbftp@visapick.com',
            'pass'   => 'X72uyKeMgZ',
            'port'   => 21,
            'path'   => '/',
            'cache' => 'session',
        ]

    ],

    /*
    |--------------------------------------------------------------------------
    | Routes group config
    |--------------------------------------------------------------------------
    |
    | The default group settings for the elFinder routes.
    |
    */

    'route' => [
        'prefix'     => 'elfinder',
        'middleware' => array('web', 'auth'), //Set to null to disable middleware filter
    ],

    /*
    |--------------------------------------------------------------------------
    | Access filter
    |--------------------------------------------------------------------------
    |
    | Filter callback to check the files
    |
    */

    'access' => 'Barryvdh\Elfinder\Elfinder::checkAccess',

    /*
    |--------------------------------------------------------------------------
    | Roots
    |--------------------------------------------------------------------------
    |
    | By default, the roots file is LocalFileSystem, with the above public dir.
    | If you want custom options, you can set your own roots below.
    |
    */

    'roots' => [
//        [
//            'alias'  => 'local',
//            'driver' => 'Flysystem',
//            'path'   => public_path(),
//            'url' => '/',
//            'filesystem' => new Filesystem(new Local('/')),
//            'visibility' => 'public',
//        ],
//        [
//            'driver' => 'FTP',
//            'alias'  => 'FTP Berkon',
//            'url' => '/',
//            'host'   => '136.243.140.227',
//            'user'   => 'mbftp@visapick.com',
//            'pass'   => 'X72uyKeMgZ',
//            'port'   => 21,
//        ]
//                [
//                    'driver' => 'Flysystem',
//                    'path' => 'images',
//                    'URL' => '/images',
//                    'filesystem' => new Filesystem(new Local('/')),
//                    'cache' => 'session', // 'session', 'memory' or false
//                ],
//                [
//                    'driver' => 'Flysystem',
//                    'URL' => '/',
//                    'alias' => 'masod',
//                    'filesystem' => new Filesystem(new Ftp(
//                        [
//                            'host' => '136.243.140.227',
//                            'username' => 'mbftp@visapick.com',
//                            'password' => 'X72uyKeMgZ',
//                            'root' => '/domains/visapick.com/public_html',
//                        ]
//                    )),
//                ],
        //        [
        //            'driver' => 'Flysystem',
        //            'adapter' => new DropboxAdapter(new Dropbox\Client($token, $appName))
        //        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Options
    |--------------------------------------------------------------------------
    |
    | These options are merged, together with 'roots' and passed to the Connector.
    | See https://github.com/Studio-42/elFinder/wiki/Connector-configuration-options-2.1
    |
    */

    'options'      => array(),

    /*
    |--------------------------------------------------------------------------
    | Root Options
    |--------------------------------------------------------------------------
    |
    | These options are merged, together with every root by default.
    | See https://github.com/Studio-42/elFinder/wiki/Connector-configuration-options-2.1#root-options
    |
    */
    'root_options' => array(),

);
