<?php

namespace App\Providers;

use Schema;
use Exception;
use League\Flysystem\Filesystem;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config; 
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Spatie\Dropbox\Client as DropboxClient;
use Spatie\FlysystemDropbox\DropboxAdapter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Contracts\Foundation\Application;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    { 
        Paginator::useBootstrap();
       
        try {
            if (Schema::hasTable('settings')) {
                Config::set('mail.mailers.smtp.host', get_setting('mail_host'));
    
                Config::set('mail.mailers.smtp.port', get_setting('mail_port'));
    
                Config::set('mail.mailers.smtp.username', get_setting('mail_username'));
    
                Config::set('mail.mailers.smtp.password', get_setting('mail_pass'));
    
                Config::set('mail.mailers.smtp.encryption', get_setting('mail_encrypt'));
    
                Config::set('mail.mailers.smtp.transport', 'smtp');
    
                Config::set('mail.from.address', get_setting('mail_from'));
    
                Config::set('services.google.client_id', get_setting('google_client_id'));
                Config::set('services.google.client_secret', get_setting('google_client_secret'));
                Config::set('services.google.redirect', get_setting('google_redirect_url'));
            }
        } catch (\Throwable $th) {
           
        }
        
        schema::defaultStringLength(191);

       
    //    Storage::extend('dropbox', function (Application $app, array $config) {
    //         $adapter = new DropboxAdapter(new DropboxClient(
    //             $config['authorization_token']
    //         ));
   
    //         return new FilesystemAdapter(
    //             new Filesystem($adapter, $config),
    //             $adapter,
    //             $config
    //         );
    //     });
       

    }
}
 